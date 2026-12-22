<?php

namespace App\Http\Controllers;

use App\Http\Resources\CountryResource;
use App\Http\Resources\CountryStateResource;
use App\Http\Resources\LgaResource;
use App\Http\Resources\StateResource;
use App\Models\Country;
use App\Models\CountryState;
use App\Models\Lga;
use App\Models\State;
use App\Support\LocationNormalizer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Bulk, cacheable dataset downloads for developers, RAG pipelines, and agents.
 */
class DatasetController extends Controller
{
    private const DATASETS = ['nigeria', 'states', 'lgas', 'countries', 'country-states'];
    private const FORMATS = ['json', 'ndjson', 'csv'];

    public function __invoke(Request $request, string $dataset, string $format): Response
    {
        if (!in_array($dataset, self::DATASETS, true) || !in_array($format, self::FORMATS, true)) {
            abort(404, 'Unknown dataset or format');
        }

        if ($dataset === 'nigeria' && $format !== 'json') {
            return response(
                ['status' => 'error', 'message' => 'The combined nigeria dataset is available as JSON only'],
                422
            )->header('Content-Type', 'application/json');
        }

        $states = function () use ($request) {
            $query = State::orderBy('name');

            if ($request->filled('geo_zone')) {
                $zone = $request->geo_zone;
                $query->where(fn ($q) => $q->where('geo_zone', strtoupper($zone))
                    ->orWhere('geo_zone_full', 'LIKE', '%' . $zone . '%'));
            }

            return StateResource::collection($query->get())->resolve();
        };

        $lgas = function () use ($request) {
            $query = Lga::orderBy('state_name')->orderBy('name');

            if ($request->filled('state')) {
                $key = LocationNormalizer::canonicalStateKey($request->state);
                $state = State::where('slug', $key)
                    ->orWhereRaw('LOWER(name) = ?', [$key])
                    ->orWhere('iso_code', strtoupper($request->state))
                    ->first();

                if (!$state) {
                    return [];
                }
                $query->where('state_name', $state->name);
            }

            return LgaResource::collection($query->get())->resolve();
        };
        $countries = fn () => CountryResource::collection(Country::orderBy('name')->get())->resolve();
        $countryStates = fn () => CountryStateResource::collection(CountryState::orderBy('name')->get())->resolve();

        $payload = match ($dataset) {
            'nigeria' => ['states' => $states(), 'lgas' => $lgas()],
            'states' => $states(),
            'lgas' => $lgas(),
            'countries' => $countries(),
            'country-states' => $countryStates(),
        };

        $contentType = match ($format) {
            'json' => 'application/json; charset=utf-8',
            'ndjson' => 'application/x-ndjson; charset=utf-8',
            'csv' => 'text/csv; charset=utf-8',
        };

        $body = match ($format) {
            'json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'ndjson' => implode("\n", array_map(
                fn ($row) => json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                is_array($payload) && isset($payload['states']) ? array_merge($payload['states'], $payload['lgas']) : $payload
            )) . "\n",
            'csv' => $this->toCsv(is_array($payload) && isset($payload['states']) ? array_merge($payload['states'], $payload['lgas']) : $payload),
        };

        return response($body, 200, [
            'Content-Type' => $contentType,
            'Access-Control-Allow-Origin' => '*',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function toCsv(array $rows): string
    {
        if (empty($rows)) {
            return '';
        }

        $flat = array_map(function (array $row): array {
            $coords = $row['coordinates'] ?? [];
            unset($row['coordinates'], $row['timezones'], $row['translations'], $row['state_detail']);
            $row['lat'] = $coords['lat'] ?? null;
            $row['lng'] = $coords['lng'] ?? null;

            return $row;
        }, $rows);

        $headers = array_keys($flat[0]);
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);

        foreach ($flat as $row) {
            fputcsv($handle, array_map(
                fn ($key) => is_scalar($row[$key] ?? null) ? $row[$key] : '',
                $headers
            ));
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }
}
