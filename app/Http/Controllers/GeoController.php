<?php

namespace App\Http\Controllers;

use App\Models\Lga;
use App\Models\State;
use App\Services\GeoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    public function __construct(private GeoService $geo) {}

    // -----------------------------------------------------------------------
    // REVERSE GEOCODE
    // GET /api/v1/geocode/reverse?lat=6.45&lng=3.39
    // lat/lng → full address + matched LGA + state
    // -----------------------------------------------------------------------

    public function reverse(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
        ]);

        $result = $this->geo->reverseGeocode(
            (float) $request->lat,
            (float) $request->lng
        );

        return $this->success($result);
    }

    // -----------------------------------------------------------------------
    // FORWARD GEOCODE / AUTOCOMPLETE
    // GET /api/v1/geocode/search?q=Victoria+Island+Lagos&limit=5
    // text → list of matching Nigerian addresses with coordinates
    // -----------------------------------------------------------------------

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q'     => 'required|string|min:3|max:200',
            'limit' => 'nullable|integer|min:1|max:10',
        ]);

        $results = $this->geo->search(
            $request->q,
            (int) ($request->limit ?? 8)
        );

        return $this->success($results, ['total' => count($results), 'query' => $request->q]);
    }

    // -----------------------------------------------------------------------
    // ROUTING — coordinates
    // GET /api/v1/route?from_lat=6.45&from_lng=3.39&to_lat=6.60&to_lng=3.35
    //    &profile=driving
    // Returns distance, duration, polyline, turn-by-turn steps
    // -----------------------------------------------------------------------

    public function route(Request $request): JsonResponse
    {
        $request->validate([
            'from_lat' => 'required|numeric|between:-90,90',
            'from_lng' => 'required|numeric|between:-180,180',
            'to_lat'   => 'required|numeric|between:-90,90',
            'to_lng'   => 'required|numeric|between:-180,180',
            'profile'  => 'nullable|in:driving,walking,cycling',
        ]);

        $result = $this->geo->route(
            (float) $request->from_lat,
            (float) $request->from_lng,
            (float) $request->to_lat,
            (float) $request->to_lng,
            $request->profile ?? 'driving'
        );

        return $this->success($result);
    }

    // -----------------------------------------------------------------------
    // ROUTING — LGA to LGA (by slug)
    // GET /api/v1/route/lgas?from=ikeja&to=lekki&profile=driving
    // -----------------------------------------------------------------------

    public function routeLgas(Request $request): JsonResponse
    {
        $request->validate([
            'from'    => 'required|string',
            'to'      => 'required|string',
            'profile' => 'nullable|in:driving,walking,cycling',
        ]);

        $result = $this->geo->lgaToLgaRoute(
            $request->from,
            $request->to,
            $request->profile ?? 'driving'
        );

        if (isset($result['error'])) {
            return response()->json(['status' => 'error', 'message' => $result['error']], 404);
        }

        return $this->success($result);
    }

    // -----------------------------------------------------------------------
    // STRAIGHT-LINE DISTANCE (no external API)
    // GET /api/v1/distance?from_lat=6.45&from_lng=3.39&to_lat=6.60&to_lng=3.35
    // -----------------------------------------------------------------------

    public function distance(Request $request): JsonResponse
    {
        $request->validate([
            'from_lat' => 'required|numeric|between:-90,90',
            'from_lng' => 'required|numeric|between:-180,180',
            'to_lat'   => 'required|numeric|between:-90,90',
            'to_lng'   => 'required|numeric|between:-180,180',
        ]);

        $result = $this->geo->straightLine(
            (float) $request->from_lat,
            (float) $request->from_lng,
            (float) $request->to_lat,
            (float) $request->to_lng,
        );

        return $this->success($result);
    }

    // -----------------------------------------------------------------------
    // STATE BOUNDS
    // GET /api/v1/states/{slug}/bounds
    // Returns bounding box + center for flying a map camera to a state
    // -----------------------------------------------------------------------

    public function stateBounds(string $identifier): JsonResponse
    {
        $state = State::where('slug', $identifier)
            ->orWhere('name', $identifier)
            ->orWhere('iso_code', strtoupper($identifier))
            ->first();

        if (!$state) {
            return response()->json(['status' => 'error', 'message' => 'State not found'], 404);
        }

        $bounds = $this->geo->stateBounds($state->name);

        return $this->success(array_merge(['state' => $state->name], $bounds));
    }

    // -----------------------------------------------------------------------
    // LGA BOUNDS (from LGA coordinates + neighbours)
    // GET /api/v1/lgas/{slug}/bounds
    // -----------------------------------------------------------------------

    public function lgaBounds(string $slug): JsonResponse
    {
        $lga = Lga::where('slug', $slug)->first();

        if (!$lga) {
            return response()->json(['status' => 'error', 'message' => 'LGA not found'], 404);
        }

        if (!$lga->lat) {
            return response()->json(['status' => 'error', 'message' => 'No coordinates for this LGA'], 422);
        }

        // Build an approximate bounding box: ±0.3 degrees around LGA centroid
        $delta = 0.3;
        return $this->success([
            'lga'    => $lga->name,
            'state'  => $lga->state_name,
            'south'  => $lga->lat - $delta,
            'north'  => $lga->lat + $delta,
            'west'   => $lga->lng - $delta,
            'east'   => $lga->lng + $delta,
            'center' => ['lat' => $lga->lat, 'lng' => $lga->lng],
        ]);
    }

    // -----------------------------------------------------------------------
    // NEARBY LGAS (scoped to a single LGA)
    // GET /api/v1/lgas/{slug}/nearby?radius=30&limit=10
    // -----------------------------------------------------------------------

    public function nearbyLgas(Request $request, string $slug): JsonResponse
    {
        $request->validate([
            'radius' => 'nullable|numeric|min:1|max:500',
            'limit'  => 'nullable|integer|min:1|max:50',
        ]);

        $lga = Lga::where('slug', $slug)->first();

        if (!$lga || !$lga->lat) {
            return response()->json(['status' => 'error', 'message' => 'LGA not found or has no coordinates'], 404);
        }

        $radius = (float) ($request->radius ?? 50);
        $limit  = (int)   ($request->limit  ?? 10);

        $haversine = "(6371 * ACOS(
            COS(RADIANS(?)) * COS(RADIANS(lat)) *
            COS(RADIANS(lng) - RADIANS(?)) +
            SIN(RADIANS(?)) * SIN(RADIANS(lat))
        ))";

        $nearby = Lga::whereNotNull('lat')
            ->where('id', '!=', $lga->id)
            ->selectRaw("*, {$haversine} AS distance_km", [$lga->lat, $lga->lng, $lga->lat])
            ->having('distance_km', '<=', $radius)
            ->orderBy('distance_km')
            ->limit($limit)
            ->get();

        return $this->success($nearby->map(fn($l) => [
            'id'          => $l->id,
            'name'        => $l->name,
            'slug'        => $l->slug,
            'state'       => $l->state_name,
            'postal_code' => $l->postal_code,
            'coordinates' => ['lat' => $l->lat, 'lng' => $l->lng],
            'distance_km' => round($l->distance_km, 2),
        ]), [
            'origin'    => ['name' => $lga->name, 'state' => $lga->state_name],
            'radius_km' => $radius,
            'total'     => $nearby->count(),
        ]);
    }

    // -----------------------------------------------------------------------
    // BATCH REVERSE GEOCODE
    // POST /api/v1/geocode/batch
    // Body: { "points": [{"lat":6.45,"lng":3.39}, ...] }  (max 20)
    // -----------------------------------------------------------------------

    public function batchReverse(Request $request): JsonResponse
    {
        $request->validate([
            'points'          => 'required|array|min:1|max:20',
            'points.*.lat'    => 'required|numeric|between:-90,90',
            'points.*.lng'    => 'required|numeric|between:-180,180',
        ]);

        $results = collect($request->points)->map(function ($point) {
            // Use local DB only for batch (avoid hammering Nominatim)
            $haversine = "(6371 * ACOS(
                COS(RADIANS(?)) * COS(RADIANS(lat)) *
                COS(RADIANS(lng) - RADIANS(?)) +
                SIN(RADIANS(?)) * SIN(RADIANS(lat))
            ))";

            $lga = Lga::whereNotNull('lat')
                ->selectRaw("*, {$haversine} AS distance_km", [$point['lat'], $point['lng'], $point['lat']])
                ->orderBy('distance_km')
                ->first();

            $state = $lga ? State::where('name', $lga->state_name)->first() : null;

            return [
                'input'       => $point,
                'lga'         => $lga   ? ['name' => $lga->name, 'slug' => $lga->slug, 'postal_code' => $lga->postal_code] : null,
                'state'       => $state ? ['name' => $state->name, 'slug' => $state->slug, 'geo_zone' => $state->geo_zone] : null,
                'distance_to_lga_center_km' => $lga ? round($lga->distance_km, 2) : null,
                'source'      => 'local',
            ];
        });

        return $this->success($results, ['total' => $results->count()]);
    }

    // -----------------------------------------------------------------------
    // COORDINATE VALIDATOR
    // GET /api/v1/geocode/validate?lat=6.45&lng=3.39
    // Checks if coordinates are within Nigeria's bounding box
    // -----------------------------------------------------------------------

    public function validateCoordinates(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $lat = (float) $request->lat;
        $lng = (float) $request->lng;

        // Nigeria bounding box (approximate)
        $inNigeria = $lat >= 4.27 && $lat <= 13.89 && $lng >= 2.67 && $lng <= 14.68;

        $result = [
            'lat'        => $lat,
            'lng'        => $lng,
            'in_nigeria' => $inNigeria,
            'valid'      => $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180,
        ];

        if ($inNigeria) {
            $haversine = "(6371 * ACOS(
                COS(RADIANS(?)) * COS(RADIANS(lat)) *
                COS(RADIANS(lng) - RADIANS(?)) +
                SIN(RADIANS(?)) * SIN(RADIANS(lat))
            ))";

            $lga = Lga::whereNotNull('lat')
                ->selectRaw("*, {$haversine} AS distance_km", [$lat, $lng, $lat])
                ->orderBy('distance_km')
                ->first();

            $result['nearest_lga'] = $lga ? [
                'name'        => $lga->name,
                'state'       => $lga->state_name,
                'distance_km' => round($lga->distance_km, 2),
            ] : null;
        }

        return $this->success($result);
    }

    // -----------------------------------------------------------------------
    // MULTI-STOP DISTANCE MATRIX
    // POST /api/v1/distance/matrix
    // Body: { "origins": [...], "destinations": [...] }
    // Returns km between every origin and every destination
    // -----------------------------------------------------------------------

    public function distanceMatrix(Request $request): JsonResponse
    {
        $request->validate([
            'origins'              => 'required|array|min:1|max:10',
            'origins.*.lat'        => 'required|numeric',
            'origins.*.lng'        => 'required|numeric',
            'origins.*.label'      => 'nullable|string',
            'destinations'         => 'required|array|min:1|max:10',
            'destinations.*.lat'   => 'required|numeric',
            'destinations.*.lng'   => 'required|numeric',
            'destinations.*.label' => 'nullable|string',
        ]);

        $matrix = [];

        foreach ($request->origins as $oi => $origin) {
            foreach ($request->destinations as $di => $dest) {
                $km      = $this->geo->haversine($origin['lat'], $origin['lng'], $dest['lat'], $dest['lng']);
                $durMin  = round(($km / 40) * 60); // 40km/h estimate

                $matrix[] = [
                    'from'         => $origin['label'] ?? "Origin {$oi}",
                    'to'           => $dest['label']   ?? "Destination {$di}",
                    'distance_km'  => round($km, 2),
                    'duration_min' => $durMin,
                    'duration_text'=> $durMin < 60
                        ? "{$durMin} mins"
                        : intdiv($durMin, 60) . ' hr ' . ($durMin % 60) . ' mins',
                ];
            }
        }

        // Sort by distance
        usort($matrix, fn($a, $b) => $a['distance_km'] <=> $b['distance_km']);

        return $this->success($matrix, [
            'total_pairs' => count($matrix),
            'note'        => 'Straight-line (Haversine) distances. Actual road distances will be longer.',
        ]);
    }

    // -----------------------------------------------------------------------
    // HELPER
    // -----------------------------------------------------------------------

    private function success(mixed $data, array $meta = []): JsonResponse
    {
        $payload = ['status' => 'success', 'data' => $data];
        if (!empty($meta)) $payload['meta'] = $meta;
        return response()->json($payload);
    }
}
