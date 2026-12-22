<?php

namespace App\Support;

use App\Http\Resources\CountryResource;
use App\Http\Resources\CountryStateResource;
use App\Http\Resources\LgaResource;
use App\Http\Resources\StateResource;
use App\Models\Country;
use App\Models\CountryState;
use App\Models\Lga;
use App\Models\State;

/**
 * Alias-aware, ranked fuzzy search across every location dataset.
 * Shared by the JSON API and the server-rendered HTML search page.
 */
final class LocationSearch
{
    public static function run(string $query, string $type = 'all', int $limit = 20): array
    {
        $term = LocationNormalizer::normalize($query);
        $canonical = LocationNormalizer::canonicalStateKey($query);
        $terms = array_values(array_unique([$term, $canonical]));
        $like = '%' . $term . '%';
        $results = [];

        if ($type === 'all' || $type === 'state') {
            foreach (State::orderBy('name')->get() as $state) {
                $score = self::scoreMatch($terms, $state->name, $state->slug, $state->iso_code);
                if ($score > 0) {
                    $results[] = self::result('state', $state->name, $state->slug, $state->iso_code, 'Nigeria', [
                        'lat' => $state->lat, 'lng' => $state->lng,
                    ], null, $score, new StateResource($state));
                }
            }
        }

        if ($type === 'all' || $type === 'lga') {
            foreach (Lga::where('name', 'LIKE', $like)->orderBy('name')->limit(100)->get() as $lga) {
                $score = self::scoreMatch($terms, $lga->name, $lga->slug, $lga->postal_code);
                if ($score > 0) {
                    $results[] = self::result('lga', $lga->name, $lga->slug, $lga->postal_code, $lga->state_name, [
                        'lat' => $lga->lat, 'lng' => $lga->lng,
                    ], $lga->postal_code, $score, new LgaResource($lga));
                }
            }
        }

        if ($type === 'all' || $type === 'country') {
            foreach (Country::where('name', 'LIKE', $like)
                ->orWhere('iso2', 'LIKE', $like)
                ->orWhere('iso3', 'LIKE', $like)
                ->orWhere('capital', 'LIKE', $like)
                ->orWhere('currency', 'LIKE', $like)
                ->orWhere('phone_code', 'LIKE', $like)
                ->limit(100)->get() as $country) {
                $score = max(
                    self::scoreMatch($terms, $country->name, $country->iso2, $country->iso3),
                    self::scoreMatch($terms, $country->capital)
                );
                if ($score > 0) {
                    $results[] = self::result('country', $country->name, null, $country->iso2, $country->region, [
                        'lat' => $country->latitude, 'lng' => $country->longitude,
                    ], null, $score, new CountryResource($country));
                }
            }
        }

        if ($type === 'all' || $type === 'country_state') {
            foreach (CountryState::where('name', 'LIKE', $like)
                ->orWhere('state_code', 'LIKE', $like)
                ->limit(100)->get() as $cs) {
                $score = self::scoreMatch($terms, $cs->name, $cs->state_code);
                if ($score > 0) {
                    $results[] = self::result('country_state', $cs->name, null, $cs->state_code, $cs->country_name, [
                        'lat' => $cs->latitude, 'lng' => $cs->longitude,
                    ], null, $score, new CountryStateResource($cs));
                }
            }
        }

        $priority = ['state' => 4, 'lga' => 3, 'country' => 2, 'country_state' => 1];

        usort($results, fn (array $a, array $b) =>
            ($b['score'] <=> $a['score'])
            ?: ($priority[$b['type']] <=> $priority[$a['type']])
            ?: strcmp($a['name'], $b['name'])
        );

        return array_slice($results, 0, $limit);
    }

    private static function scoreMatch(array $terms, ?string ...$fields): int
    {
        $best = 0;

        foreach ($fields as $field) {
            if ($field === null) {
                continue;
            }
            $value = LocationNormalizer::normalize($field);

            foreach ($terms as $term) {
                if ($value === $term) {
                    $best = max($best, 100);
                } elseif (str_starts_with($value, $term)) {
                    $best = max($best, 80);
                } elseif (str_contains($value, $term)) {
                    $best = max($best, 60);
                }
            }
        }

        return $best;
    }

    private static function result(
        string $type,
        string $name,
        ?string $slug,
        ?string $code,
        ?string $parent,
        mixed $coordinates,
        ?string $postalCode,
        int $score,
        mixed $item
    ): array {
        return [
            'type' => $type,
            'name' => $name,
            'slug' => $slug,
            'code' => $code,
            'parent' => $parent,
            'coordinates' => $coordinates,
            'postal_code' => $postalCode,
            'score' => $score,
            'item' => $item,
        ];
    }
}
