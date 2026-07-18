<?php

namespace App\Services;

use App\Models\Lga;
use App\Models\State;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

/**
 * GeoService
 *
 * Wraps Nominatim (OpenStreetMap) for geocoding and reverse geocoding,
 * then enriches results with structured data from the local DB.
 *
 * Nominatim fair-use policy:
 *  - Max 1 request/second
 *  - Must set a descriptive User-Agent
 *  - Must cache aggressively (we cache 24h)
 *  - For high traffic: self-host Nominatim or use a paid provider
 *
 * OSRM (Open Source Routing Machine):
 *  - Public demo server: router.project-osrm.org
 *  - Free, no key required
 *  - For production: self-host on same Contabo VPS
 */
class GeoService
{
    private string $nominatimBase = 'https://nominatim.openstreetmap.org';
    private string $osrmBase      = 'https://router.project-osrm.org';
    private string $userAgent;

    public function __construct()
    {
        $this->userAgent = config('app.name') . ' (nigeria-location.jamiuadewaleyusuf.com)';
    }

    // -----------------------------------------------------------------------
    // REVERSE GEOCODING
    // lat/lng → full address + matched LGA + state from local DB
    // -----------------------------------------------------------------------

    public function reverseGeocode(float $lat, float $lng): array
    {
        $cacheKey = "reverse:{$lat}:{$lng}";

        return Cache::remember($cacheKey, 86400, function () use ($lat, $lng) {
            $response = Http::withHeaders(['User-Agent' => $this->userAgent])
                ->get("{$this->nominatimBase}/reverse", [
                    'lat'            => $lat,
                    'lon'            => $lng,
                    'format'         => 'jsonv2',
                    'addressdetails' => 1,
                    'zoom'           => 16,
                    'countrycodes'   => 'ng',
                ]);

            if ($response->failed()) {
                return $this->fallbackReverse($lat, $lng);
            }

            $data    = $response->json();
            $address = $data['address'] ?? [];

            // Build clean full address
            $fullAddress = $this->buildFullAddress($address);

            // Match to our local DB using Haversine
            $localLga   = $this->nearestLga($lat, $lng);
            $localState = $localLga ? State::where('name', $localLga->state_name)->first() : null;

            return [
                'full_address'   => $fullAddress,
                'display_name'   => $data['display_name'] ?? null,
                'place_type'     => $data['type'] ?? null,
                'coordinates'    => ['lat' => $lat, 'lng' => $lng],
                'address_parts'  => [
                    'house_number' => $address['house_number'] ?? null,
                    'road'         => $address['road'] ?? $address['pedestrian'] ?? null,
                    'suburb'       => $address['suburb'] ?? $address['neighbourhood'] ?? null,
                    'city'         => $address['city'] ?? $address['town'] ?? $address['village'] ?? null,
                    'county'       => $address['county'] ?? null,
                    'state'        => $address['state'] ?? null,
                    'postcode'     => $address['postcode'] ?? null,
                    'country'      => $address['country'] ?? 'Nigeria',
                    'country_code' => strtoupper($address['country_code'] ?? 'NG'),
                ],
                'lga'   => $localLga  ? $this->formatLga($localLga)   : null,
                'state' => $localState ? $this->formatState($localState) : null,
                'source' => 'nominatim+local',
            ];
        });
    }

    // -----------------------------------------------------------------------
    // FORWARD GEOCODING / AUTOCOMPLETE
    // query string → list of matching Nigerian addresses
    // -----------------------------------------------------------------------

    public function search(string $query, int $limit = 8): array
    {
        $cacheKey = 'geocode:search:' . md5($query . $limit);

        return Cache::remember($cacheKey, 3600, function () use ($query, $limit) {
            $response = Http::withHeaders(['User-Agent' => $this->userAgent])
                ->get("{$this->nominatimBase}/search", [
                    'q'              => $query . ', Nigeria',
                    'format'         => 'jsonv2',
                    'addressdetails' => 1,
                    'limit'          => $limit,
                    'countrycodes'   => 'ng',
                    'dedupe'         => 1,
                ]);

            if ($response->failed()) {
                return [];
            }

            return collect($response->json())->map(function ($item) {
                $address = $item['address'] ?? [];
                return [
                    'place_id'      => $item['place_id'],
                    'display_name'  => $item['display_name'],
                    'short_name'    => $this->buildShortName($address),
                    'type'          => $item['type'] ?? null,
                    'coordinates'   => [
                        'lat' => (float) $item['lat'],
                        'lng' => (float) $item['lon'],
                    ],
                    'bounding_box'  => [
                        'south' => (float) ($item['boundingbox'][0] ?? null),
                        'north' => (float) ($item['boundingbox'][1] ?? null),
                        'west'  => (float) ($item['boundingbox'][2] ?? null),
                        'east'  => (float) ($item['boundingbox'][3] ?? null),
                    ],
                    'address_parts' => [
                        'road'    => $address['road'] ?? null,
                        'suburb'  => $address['suburb'] ?? $address['neighbourhood'] ?? null,
                        'city'    => $address['city'] ?? $address['town'] ?? $address['village'] ?? null,
                        'state'   => $address['state'] ?? null,
                        'postcode'=> $address['postcode'] ?? null,
                    ],
                ];
            })->values()->all();
        });
    }

    // -----------------------------------------------------------------------
    // ROUTING — OSRM
    // Returns distance (km), duration (minutes), encoded polyline, turn-by-turn
    // -----------------------------------------------------------------------

    public function route(
        float $fromLat, float $fromLng,
        float $toLat,   float $toLng,
        string $profile = 'driving'  // driving | walking | cycling
    ): array {
        $cacheKey = "route:{$profile}:{$fromLat},{$fromLng}:{$toLat},{$toLng}";

        return Cache::remember($cacheKey, 1800, function () use ($fromLat, $fromLng, $toLat, $toLng, $profile) {
            $coords = "{$fromLng},{$fromLat};{$toLng},{$toLat}";

            $response = Http::withHeaders(['User-Agent' => $this->userAgent])
                ->get("{$this->osrmBase}/route/v1/{$profile}/{$coords}", [
                    'overview'     => 'full',
                    'geometries'   => 'geojson',
                    'steps'        => 'true',
                    'annotations'  => 'false',
                ]);

            if ($response->failed() || ($response->json('code') !== 'Ok')) {
                // Fall back to straight-line distance
                return $this->straightLineRoute($fromLat, $fromLng, $toLat, $toLng);
            }

            $data  = $response->json();
            $route = $data['routes'][0];
            $leg   = $route['legs'][0];

            $distanceKm  = round($route['distance'] / 1000, 2);
            $durationMin = round($route['duration'] / 60);

            // Extract turn-by-turn steps
            $steps = collect($leg['steps'] ?? [])->map(fn($step) => [
                'instruction' => $step['maneuver']['type'] . ' ' . ($step['maneuver']['modifier'] ?? ''),
                'name'        => $step['name'] ?? '',
                'distance_km' => round($step['distance'] / 1000, 2),
                'duration_min'=> round($step['duration'] / 60),
            ])->filter(fn($s) => $s['distance_km'] > 0)->values()->all();

            // GeoJSON coordinates for polyline
            $polyline = $route['geometry']['coordinates'] ?? [];
            // Swap [lng, lat] → [lat, lng] for Leaflet
            $leafletPolyline = array_map(fn($c) => [$c[1], $c[0]], $polyline);

            return [
                'distance_km'      => $distanceKm,
                'duration_minutes' => $durationMin,
                'duration_text'    => $this->formatDuration($durationMin),
                'distance_text'    => $distanceKm . ' km',
                'profile'          => $profile,
                'polyline'         => $leafletPolyline,
                'steps'            => $steps,
                'source'           => 'osrm',
            ];
        });
    }

    // -----------------------------------------------------------------------
    // STRAIGHT-LINE DISTANCE (Haversine) — no external API
    // -----------------------------------------------------------------------

    public function straightLine(float $lat1, float $lng1, float $lat2, float $lng2): array
    {
        $km = $this->haversine($lat1, $lng1, $lat2, $lng2);

        // Rough estimate: average speed 40km/h in Nigerian traffic
        $durationMin = round(($km / 40) * 60);

        return [
            'distance_km'      => round($km, 2),
            'duration_minutes' => $durationMin,
            'duration_text'    => $this->formatDuration($durationMin),
            'distance_text'    => round($km, 2) . ' km',
            'note'             => 'Straight-line estimate. Actual road distance will be longer.',
            'source'           => 'haversine',
        ];
    }

    // -----------------------------------------------------------------------
    // LGA → LGA ROUTE
    // Convenience: accepts LGA slugs instead of raw coords
    // -----------------------------------------------------------------------

    public function lgaToLgaRoute(string $fromSlug, string $toSlug, string $profile = 'driving'): array
    {
        $from = Lga::where('slug', $fromSlug)->first();
        $to   = Lga::where('slug', $toSlug)->first();

        if (!$from || !$to) {
            return ['error' => 'One or both LGAs not found'];
        }

        if (!$from->lat || !$to->lat) {
            return array_merge(
                $this->straightLine($from->lat, $from->lng, $to->lat, $to->lng),
                ['from' => $this->formatLga($from), 'to' => $this->formatLga($to)]
            );
        }

        return array_merge(
            $this->route($from->lat, $from->lng, $to->lat, $to->lng, $profile),
            ['from' => $this->formatLga($from), 'to' => $this->formatLga($to)]
        );
    }

    // -----------------------------------------------------------------------
    // MAP BOUNDS — bounding box for a state or LGA
    // Useful for flying a map camera to fit a state
    // -----------------------------------------------------------------------

    public function stateBounds(string $stateName): array
    {
        $cacheKey = 'bounds:state:' . $stateName;

        return Cache::remember($cacheKey, 86400, function () use ($stateName) {
            $response = Http::withHeaders(['User-Agent' => $this->userAgent])
                ->get("{$this->nominatimBase}/search", [
                    'q'              => $stateName . ' State, Nigeria',
                    'format'         => 'jsonv2',
                    'limit'          => 1,
                    'countrycodes'   => 'ng',
                    'featuretype'    => 'state',
                ]);

            if ($response->failed() || empty($response->json())) {
                // Fall back to calculating bounds from LGA coordinates
                return $this->boundsFromLgas($stateName);
            }

            $item = $response->json()[0];
            $bb   = $item['boundingbox'];

            return [
                'south'   => (float) $bb[0],
                'north'   => (float) $bb[1],
                'west'    => (float) $bb[2],
                'east'    => (float) $bb[3],
                'center'  => [
                    'lat' => ((float)$bb[0] + (float)$bb[1]) / 2,
                    'lng' => ((float)$bb[2] + (float)$bb[3]) / 2,
                ],
                'source'  => 'nominatim',
            ];
        });
    }

    // -----------------------------------------------------------------------
    // INTERNAL HELPERS
    // -----------------------------------------------------------------------

    private function nearestLga(float $lat, float $lng): ?Lga
    {
        $haversine = "(6371 * ACOS(
            COS(RADIANS(?)) * COS(RADIANS(lat)) *
            COS(RADIANS(lng) - RADIANS(?)) +
            SIN(RADIANS(?)) * SIN(RADIANS(lat))
        ))";

        return Lga::whereNotNull('lat')
            ->selectRaw("*, {$haversine} AS distance_km", [$lat, $lng, $lat])
            ->orderBy('distance_km')
            ->first();
    }

    private function boundsFromLgas(string $stateName): array
    {
        $lgas = Lga::where('state_name', $stateName)->whereNotNull('lat')->get();

        if ($lgas->isEmpty()) {
            return [];
        }

        return [
            'south'  => $lgas->min('lat'),
            'north'  => $lgas->max('lat'),
            'west'   => $lgas->min('lng'),
            'east'   => $lgas->max('lng'),
            'center' => [
                'lat' => ($lgas->min('lat') + $lgas->max('lat')) / 2,
                'lng' => ($lgas->min('lng') + $lgas->max('lng')) / 2,
            ],
            'source' => 'lga-bounds',
        ];
    }

    private function fallbackReverse(float $lat, float $lng): array
    {
        $lga   = $this->nearestLga($lat, $lng);
        $state = $lga ? State::where('name', $lga->state_name)->first() : null;

        return [
            'full_address' => $lga ? "{$lga->name}, {$lga->state_name}, Nigeria" : 'Nigeria',
            'coordinates'  => ['lat' => $lat, 'lng' => $lng],
            'lga'          => $lga   ? $this->formatLga($lga)     : null,
            'state'        => $state ? $this->formatState($state) : null,
            'source'       => 'local-fallback',
            'note'         => 'Nominatim unavailable. Matched nearest LGA from local database.',
        ];
    }

    private function straightLineRoute(float $lat1, float $lng1, float $lat2, float $lng2): array
    {
        $result = $this->straightLine($lat1, $lng1, $lat2, $lng2);
        $result['note'] = 'OSRM unavailable. Returned straight-line estimate.';
        return $result;
    }

    public function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R    = 6371; // Earth radius km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) ** 2
              + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function buildFullAddress(array $address): string
    {
        $parts = array_filter([
            $address['house_number'] ?? null,
            $address['road'] ?? $address['pedestrian'] ?? null,
            $address['suburb'] ?? $address['neighbourhood'] ?? null,
            $address['city'] ?? $address['town'] ?? $address['village'] ?? null,
            $address['state'] ?? null,
            'Nigeria',
        ]);
        return implode(', ', $parts);
    }

    private function buildShortName(array $address): string
    {
        $parts = array_filter([
            $address['road'] ?? $address['suburb'] ?? null,
            $address['city'] ?? $address['town'] ?? $address['village'] ?? null,
            $address['state'] ?? null,
        ]);
        return implode(', ', $parts) ?: 'Nigeria';
    }

    private function formatDuration(int $minutes): string
    {
        if ($minutes < 60) return "{$minutes} mins";
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        return $m > 0 ? "{$h} hr {$m} mins" : "{$h} hr";
    }

    private function formatLga(Lga $lga): array
    {
        return [
            'id'          => $lga->id,
            'name'        => $lga->name,
            'slug'        => $lga->slug,
            'state'       => $lga->state_name,
            'state_slug'  => $lga->state_slug,
            'postal_code' => $lga->postal_code,
            'coordinates' => ['lat' => $lga->lat, 'lng' => $lga->lng],
        ];
    }

    private function formatState(State $state): array
    {
        return [
            'id'          => $state->id,
            'name'        => $state->name,
            'slug'        => $state->slug,
            'capital'     => $state->capital,
            'geo_zone'    => $state->geo_zone,
            'iso_code'    => $state->iso_code,
            'coordinates' => ['lat' => $state->lat, 'lng' => $state->lng],
        ];
    }
}
