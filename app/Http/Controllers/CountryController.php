<?php

namespace App\Http\Controllers;

use App\Http\Resources\CountryResource;
use App\Http\Resources\CountryStateResource;
use App\Models\Country;
use App\Models\CountryState;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * GET /v1/countries
     *
     * Global country list. Optional filters: region, subregion, q, limit.
     */
    public function countries(Request $request): JsonResponse
    {
        $request->validate([
            'region'    => 'nullable|string|max:100',
            'subregion' => 'nullable|string|max:100',
            'q'         => 'nullable|string|min:2|max:100',
            'limit'     => 'nullable|integer|min:1|max:250',
        ]);

        $query = Country::query();

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        if ($request->filled('subregion')) {
            $query->where('subregion', $request->subregion);
        }

        if ($request->filled('q')) {
            $term = '%' . $request->q . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'LIKE', $term)
                    ->orWhere('iso2', 'LIKE', $term)
                    ->orWhere('iso3', 'LIKE', $term)
                    ->orWhere('capital', 'LIKE', $term)
                    ->orWhere('currency', 'LIKE', $term)
                    ->orWhere('phone_code', 'LIKE', $term);
            });
        }

        $countries = $query->orderBy('name')
            ->limit((int) ($request->limit ?? 250))
            ->get();

        return $this->success(
            CountryResource::collection($countries),
            ['total' => $countries->count()]
        );
    }

    /**
     * GET /v1/countries/{code}
     *
     * Accepts ISO2, ISO3, numeric code, or country name.
     */
    public function country(string $code): JsonResponse
    {
        $country = $this->resolveCountry($code);

        if (!$country) {
            return $this->notFound('Country not found');
        }

        return $this->success(new CountryResource($country));
    }

    /**
     * GET /v1/countries/{code}/states
     *
     * Global states/provinces for a country. Optional filters: q, state_code, limit.
     * This is distinct from /v1/states, which is Nigeria-specific and includes LGAs.
     */
    public function states(Request $request, string $code): JsonResponse
    {
        $country = $this->resolveCountry($code);

        if (!$country) {
            return $this->notFound('Country not found');
        }

        $request->validate([
            'q'          => 'nullable|string|min:2|max:100',
            'state_code' => 'nullable|string|max:20',
            'limit'      => 'nullable|integer|min:1|max:5000',
        ]);

        $query = CountryState::where('country_code', $country->iso2);

        if ($request->filled('state_code')) {
            $query->where('state_code', strtoupper($request->state_code));
        }

        if ($request->filled('q')) {
            $term = '%' . $request->q . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'LIKE', $term)
                    ->orWhere('state_code', 'LIKE', $term);
            });
        }

        $states = $query->orderBy('name')
            ->limit((int) ($request->limit ?? 5000))
            ->get();

        return $this->success(
            CountryStateResource::collection($states),
            [
                'country' => $country->name,
                'country_code' => $country->iso2,
                'total' => $states->count(),
            ]
        );
    }

    /**
     * GET /v1/countries/{code}/states/{state}
     *
     * Resolve one state/province by code or name.
     */
    public function state(string $code, string $state): JsonResponse
    {
        $country = $this->resolveCountry($code);

        if (!$country) {
            return $this->notFound('Country not found');
        }

        $record = CountryState::where('country_code', $country->iso2)
            ->where(function ($q) use ($state) {
                $q->where('state_code', strtoupper($state))
                    ->orWhereRaw('LOWER(name) = ?', [strtolower($state)]);
            })
            ->first();

        if (!$record) {
            return $this->notFound('State not found in this country');
        }

        return $this->success(new CountryStateResource($record));
    }

    private function resolveCountry(string $identifier): ?Country
    {
        $key = strtolower(trim($identifier));

        return Country::where('iso2', strtoupper($key))
            ->orWhere('iso3', strtoupper($key))
            ->orWhere('numeric_code', $key)
            ->orWhereRaw('LOWER(name) = ?', [$key])
            ->first();
    }

    private function success(mixed $data, array $meta = []): JsonResponse
    {
        $payload = ['status' => 'success', 'data' => $data];

        if (!empty($meta)) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload);
    }

    private function notFound(string $message): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], 404);
    }
}
