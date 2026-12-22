<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CountryState;
use App\Models\Lga;
use App\Models\State;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

/**
 * Machine-readable capability manifest for agents, LLMs, and integrations.
 */
class MetaController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $base = url('/api/v1');

        return response()->json([
            'status' => 'success',
            'data' => [
                'name' => 'Nigeria Locations API',
                'version' => '1.1.0',
                'base_url' => $base,
                'authentication' => 'none',
                'cors' => 'open (*)',
                'rate_limit' => 'none',
                'response_envelope' => '{"status":"success|error","data":...,"meta":...}',
                'coverage' => [
                    'nigeria_states' => State::count(),
                    'nigeria_lgas' => Lga::count(),
                    'geo_zones' => 6,
                    'global_countries' => Country::count(),
                    'global_states_provinces' => CountryState::count(),
                    'coordinates' => 'centroid lat/lng for all states and LGAs',
                    'postal_codes' => '6-digit NIPOST code per LGA',
                ],
                'endpoints' => collect(Route::getRoutes())
                    ->filter(fn ($route) => str_starts_with($route->uri(), 'api/v1/'))
                    ->map(fn ($route) => implode('|', $route->methods()) . ' /' . $route->uri())
                    ->values()
                    ->all(),
                'machine_readable' => [
                    'openapi' => url('/openapi.json'),
                    'llms_txt' => url('/llms.txt'),
                    'llms_full_txt' => url('/llms-full.txt'),
                    'mcp_manifest' => url('/mcp.json'),
                    'sitemap' => url('/sitemap.xml'),
                    'documentation' => 'https://jdd-webmaster.github.io/geo-location/',
                    'source' => 'https://github.com/JDD-Webmaster/geo-location',
                ],
                'datasets' => [
                    'base' => url('/datasets'),
                    'formats' => ['json', 'ndjson', 'csv'],
                    'files' => [
                        'nigeria.json' => url('/datasets/nigeria.json'),
                        'states' => url('/datasets/states.json'),
                        'lgas' => url('/datasets/lgas.json'),
                        'countries' => url('/datasets/countries.json'),
                        'country-states' => url('/datasets/country-states.json'),
                    ],
                ],
                'sdks' => [
                    'javascript_typescript' => [
                        'package' => '@uselodger/nigeria-locations',
                        'install' => 'npm install @uselodger/nigeria-locations',
                        'offline' => true,
                    ],
                    'mcp_server' => [
                        'package' => '@uselodger/nigeria-mcp',
                        'install' => 'npx -y @uselodger/nigeria-mcp',
                        'transport' => 'stdio',
                    ],
                ],
                'data_sources' => [
                    'state_lga_names' => 'Nigerian Federal Government official classification',
                    'coordinates' => 'GeoNames and OpenStreetMap centroids',
                    'postal_codes' => 'NIPOST 6-digit format',
                    'iso_codes' => 'ISO 3166-2:NG',
                    'geo_zones' => 'Federal Government standard 6-zone classification',
                    'global_countries_states' => 'Countries States Cities Database (ODbL v1.0)',
                ],
                'limitations' => [
                    'Coordinates are centroids of major town/headquarters, not polygon boundaries.',
                    'No wards, polling units, villages, streets, POIs, real-time traffic, or Street View.',
                    'Street-level geocoding depends on Nominatim/OpenStreetMap coverage.',
                    'Community-hosted with no formal uptime SLA; static datasets can be cached or self-hosted.',
                ],
                'license' => [
                    'code' => 'MIT',
                    'data' => 'primarily ODbL-1.0 with attribution',
                    'attribution' => 'https://jdd-webmaster.github.io/geo-location/data/',
                ],
            ],
        ]);
    }
}
