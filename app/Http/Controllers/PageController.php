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
use App\Support\LocationSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Server-rendered, data-rich landing pages for search engines and answer engines.
 */
class PageController extends Controller
{
    public function statesIndex(): View
    {
        $states = collect(StateResource::collection(State::orderBy('name')->get())->resolve());
        $zones = $states->groupBy('geo_zone_full')->sortKeys();

        return view('states', [
            'states' => $states,
            'zones' => $zones,
            'lgaTotal' => Lga::count(),
        ]);
    }

    public function stateDetail(string $identifier): View|Response
    {
        $key = LocationNormalizer::canonicalStateKey($identifier);
        $state = State::where('slug', $key)
            ->orWhereRaw('LOWER(name) = ?', [$key])
            ->orWhere('iso_code', strtoupper($identifier))
            ->first();

        if (!$state) {
            return response('State not found', 404);
        }

        $lgas = collect(LgaResource::collection(
            Lga::where('state_name', $state->name)->orderBy('name')->get()
        )->resolve());

        $allStates = collect(StateResource::collection(State::orderBy('name')->get())->resolve());

        $bounds = [
            'south' => round((float) $lgas->min('coordinates.lat'), 4),
            'north' => round((float) $lgas->max('coordinates.lat'), 4),
            'west' => round((float) $lgas->min('coordinates.lng'), 4),
            'east' => round((float) $lgas->max('coordinates.lng'), 4),
        ];

        return view('state', [
            'state' => (new StateResource($state))->resolve(),
            'lgas' => $lgas,
            'allStates' => $allStates,
            'bounds' => $bounds,
        ]);
    }

    public function search(Request $request): View
    {
        $validated = $request->validate([
            'q' => 'nullable|string|min:2|max:100',
            'type' => 'nullable|in:all,state,lga,country,country_state',
        ]);

        $query = trim($validated['q'] ?? '');
        $type = $validated['type'] ?? 'all';
        $results = $query !== '' ? LocationSearch::run($query, $type, 50) : [];

        return view('search', [
            'query' => $query,
            'type' => $type,
            'results' => $results,
        ]);
    }

    public function datasets(): View
    {
        return view('datasets', [
            'counts' => [
                'nigeria' => State::count() + Lga::count(),
                'states' => State::count(),
                'lgas' => Lga::count(),
                'countries' => Country::count(),
                'country-states' => CountryState::count(),
            ],
            'sampleCountry' => (new CountryResource(Country::where('iso2', 'NG')->firstOrFail()))->resolve(),
            'sampleCountryState' => (new CountryStateResource(
                CountryState::where('country_code', 'NG')->where('state_code', 'LA')->firstOrFail()
            ))->resolve(),
        ]);
    }
}
