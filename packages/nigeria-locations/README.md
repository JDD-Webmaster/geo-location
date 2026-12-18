# @uselodger/nigeria-locations

Nigeria location data and geo utilities for JavaScript/TypeScript.

This package bundles the official Nigeria Locations dataset used by the [Nigeria Locations API](https://nigeria.jamiuadewaleyusuf.com): **37 states + FCT**, **764 LGAs**, coordinates, postal codes, geopolitical zones, and practical geo helpers.

It is designed for apps that need Nigerian location data **in-process** (no HTTP call, no API key, no rate limit) — for dropdowns, validation, address forms, KYC flows, logistics matching, analytics, and geo lookups.

## Highlights

- **Complete local dataset** — 36 states + FCT and 764 LGAs.
- **Zero dependencies** — plain JavaScript + JSON data.
- **Works in Node.js** — ESM and CommonJS builds included.
- **TypeScript-ready** — bundled `.d.ts` types.
- **Offline/fast** — data ships with the package; lookups are simple in-memory filters.
- **Geo utilities included** — Haversine distance, nearby search, coordinate validation, postal-code lookup.
- **Same source of truth as the API** — data is generated from this repo's Laravel seeders.

> **When to use the package vs the hosted API**
> - Use **this package** for local/offline data: states, LGAs, zones, postal codes, nearby/distance calculations, coordinate validation.
> - Use the **hosted API** when you need server-side HTTP access, geocoding (`/geocode/*`), road routing (`/route`), or a single central service shared by non-JS clients. API docs: https://nigeria.jamiuadewaleyusuf.com

---

## Installation

```bash
npm install @uselodger/nigeria-locations
```

```bash
pnpm add @uselodger/nigeria-locations
```

```bash
yarn add @uselodger/nigeria-locations
```

**Requirements:** Node.js `>=18` (as declared in `package.json`). The package uses standard ESM/CJS and has no runtime dependencies.

---

## Quick start

### ESM

```js
import {
  getStates,
  getState,
  getLgas,
  searchLgas,
  lookupPostalCode,
  nearby,
  distanceBetween,
} from '@uselodger/nigeria-locations';

const lagos = getState('lagos');
console.log(lagos);
// { name: 'Lagos', slug: 'lagos', capital: 'Ikeja', geo_zone: 'SW', ... }

const lgas = getLgas({ state: 'Lagos' });
console.log(lgas.length); // 20

const results = searchLgas('ikeja');
console.log(results[0].name); // 'Ikeja'

const closest = nearby({ lat: 6.45, lng: 3.39, radiusKm: 25, limit: 5 });
console.log(closest.map((x) => `${x.name} (${x.distance_km} km)`));
```

### CommonJS

```js
const {
  getState,
  getLgasByState,
  distanceBetween,
} = require('@uselodger/nigeria-locations');

const state = getState('NG-FC'); // FCT by ISO code
const lgas = getLgasByState('fct');
const dist = distanceBetween('ikeja', 'abama'); // LGA slug/name or {lat,lng}
```

### TypeScript

Types are bundled and exported automatically.

```ts
import {
  getState,
  nearby,
  type State,
  type Lga,
  type NearbyResult,
} from '@uselodger/nigeria-locations';

const state: State | null = getState('Lagos');
const close: NearbyResult<Lga>[] = nearby({ lat: 6.45, lng: 3.39, radiusKm: 10 });
```

---

## Data coverage

| Data | Coverage | Notes |
|---|---:|---|
| States | 37 | 36 states + FCT |
| LGAs | 764 | Across all states |
| Coordinates | States + LGAs | Centroid lat/lng |
| Postal codes | LGAs | NIPOST 6-digit format |
| Geopolitical zones | 6 | NC, NE, NW, SE, SS, SW |
| ISO codes | 37 | ISO 3166-2:NG (e.g. `NG-LA`) |
| Capitals | 37 | State capitals / FCT seat |

Data sources (as documented by the project): Nigerian Federal Government state/LGA classification, GeoNames/OpenStreetMap centroids, NIPOST postal-code format, ISO 3166-2:NG, and standard geopolitical-zone classification.

---

## Data model

### State

```ts
interface State {
  name: string;         // "Lagos"
  slug: string;         // "lagos"
  capital: string;      // "Ikeja"
  geo_zone: 'NC' | 'NE' | 'NW' | 'SE' | 'SS' | 'SW';
  geo_zone_full: string; // "South West"
  lat: number;
  lng: number;
  postal_prefix: string; // "100"
  iso_code: string;      // "NG-LA"
  country_code: 'NG';
}
```

### LGA

```ts
interface Lga {
  name: string;         // "Ikeja"
  slug: string;         // "ikeja"
  state: string;        // "Lagos"
  state_slug: string;   // "lagos"
  lat: number;
  lng: number;
  postal_code: string;  // "100281"
  country_code: 'NG';
}
```

### Geopolitical zones

| Code | Name |
|---|---|
| `NC` | North Central |
| `NE` | North East |
| `NW` | North West |
| `SE` | South East |
| `SS` | South South |
| `SW` | South West |

---

## API reference

All functions are pure/local (no network I/O). They return new arrays where applicable; the bundled `states`/`lgas` data objects themselves should be treated as read-only.

### States

#### `getStates(options?)`

Returns all states.

```js
getStates();
// => State[] (37 items)

getStates({ geo_zone: 'SW' });
// => State[] (6 states in South West)

getStates({ geo_zone: 'South West' });
// => same result (accepts code or full name)
```

**Options**
- `geo_zone?: string` — filter by zone code (`NC`, `NE`, `NW`, `SE`, `SS`, `SW`) or zone name (`North Central`, `south-west`, etc.). Returns `[]` for an unknown zone.

#### `getState(identifier)`

Resolves a single state.

```js
getState('lagos');   // by slug
getState('Lagos');   // by name (case-insensitive)
getState('NG-LA');   // by ISO code
getState('unknown'); // null
```

**Parameters**
- `identifier: string` — slug, name, or ISO 3166-2:NG code.

**Returns:** `State | null`

#### `resolveState(identifier)`

Alias of `getState(identifier)`.

---

### LGAs

#### `getLgas(options?)`

Returns LGAs, optionally filtered by state.

```js
getLgas();                      // all 764 LGAs
getLgas({ state: 'Lagos' });    // LGAs in Lagos
getLgas({ state: 'lagos' });    // same
getLgas({ state: 'NG-LA' });    // same
getLgas({ state: 'Nope' });     // [] (unknown state)
```

**Options**
- `state?: string` — state slug, name, or ISO code.

**Returns:** `Lga[]`

#### `getLgasByState(stateIdentifier)`

```js
getLgasByState('rivers'); // Lga[]
getLgasByState('bad');    // null (state not found)
```

**Returns:** `Lga[] | null` (`null` means the state identifier did not resolve; an empty array would mean a valid state with no LGAs — not expected in this dataset).

#### `getLga(identifier, stateIdentifier?)`

Resolves an LGA by slug/name.

```js
getLga('ikeja');                 // LGA object (if unique)
getLga('ikeja', 'lagos');        // scoped to a state (recommended when ambiguous)
getLga('non-existent');          // null
```

**Parameters**
- `identifier: string` — LGA slug or name (case-insensitive).
- `stateIdentifier?: string` — optional state slug/name/ISO code to disambiguate.

**Returns:** `Lga | Lga[] | null`
- `Lga` when exactly one match is found.
- `Lga[]` when the name matches multiple LGAs across different states and no state filter was provided (so you can handle ambiguity explicitly).
- `null` when no match is found (or the provided state doesn't resolve).

> **Tip:** when accepting user input, prefer `getLga(name, state)` or `searchLgas(name, { state })` to avoid ambiguous matches.

#### `searchLgas(query, options?)`

Case-insensitive name search.

```js
searchLgas('port');                    // matches "Port Harcourt", etc.
searchLgas('aba', { state: 'abia' });  // scoped to Abia
searchLgas('a');                       // [] (query must be at least 2 chars)
searchLgas('ike', { limit: 5 });      // max 5 results
```

**Options**
- `state?: string` — scope to a state.
- `limit?: number` — max results (default `50`).

**Returns:** `Lga[]`

---

### Geopolitical zones

#### `getGeoZones()`

Returns all 6 zones with their states.

```js
const zones = getGeoZones();
// [
//   { zone: 'NC', zone_full: 'North Central', state_count: 7, states: [...] },
//   ...
// ]
```

#### `getStatesByZone(zone)`

```js
getStatesByZone('SW');          // State[]
getStatesByZone('South West');  // State[]
getStatesByZone('south-west');  // State[]
getStatesByZone('XX');          // null
```

**Returns:** `State[] | null`

#### `listZoneCodes()`

```js
listZoneCodes();
// { NC: 'North Central', NE: 'North East', NW: 'North West', SE: 'South East', SS: 'South South', SW: 'South West' }
```

---

### Postal codes

#### `lookupPostalCode(code)`

Resolves a postal code using local data.

```js
lookupPostalCode('100281');
// {
//   postal_code: '100281',
//   match: 'lga',          // exact LGA postal-code match
//   lga: { ... },
//   state: { ... }
// }

lookupPostalCode('100999');
// may fall back to state prefix match when no exact LGA code matches:
// { postal_code: '100999', match: 'state_prefix', lga: null, state: { ... } }

lookupPostalCode('000000');
// null (no match)
```

**Behavior**
1. Tries exact LGA `postal_code` match.
2. Falls back to state `postal_prefix` match (first 3 digits).
3. Returns `null` when nothing matches.

**Returns:** `PostalLookupResult | null`

```ts
interface PostalLookupResult {
  postal_code: string;
  match: 'lga' | 'state_prefix';
  lga: Lga | null;
  state: State | null;
}
```

---

### Geo utilities

These utilities use the bundled coordinates and the Haversine formula. They do not call any external service.

#### `nearby(options)`

Finds states or LGAs near a coordinate.

```js
nearby({ lat: 6.45, lng: 3.39, radiusKm: 30, limit: 5 });
// => [{ name: 'Lagos Island', state: 'Lagos', distance_km: 1.84, ... }, ...]

nearby({ lat: 9.07, lng: 7.39, radiusKm: 200, type: 'state', limit: 3 });
// => nearby states
```

**Options**
- `lat: number` (required)
- `lng: number` (required)
- `radiusKm?: number` — radius in km (default `100`)
- `radius?: number` — alias for `radiusKm`
- `limit?: number` — max results (default `10`)
- `type?: 'lga' | 'state'` — search target (default `'lga'`)

**Returns:** `Array<(Lga | State) & { distance_km: number }>` sorted by ascending distance.

**Throws:** `TypeError` if `lat`/`lng` are not valid numbers.

#### `nearbyLgas(identifier, options?)`

Finds LGAs near a known LGA.

```js
nearbyLgas('ikeja', { radiusKm: 30, limit: 5 });
nearbyLgas('ikeja', { state: 'lagos', radiusKm: 30 }); // disambiguate source LGA
```

**Options**
- `state?: string` — disambiguate source LGA.
- `radiusKm?: number` (default `50`)
- `radius?: number` — alias for `radiusKm`
- `limit?: number` (default `10`)

**Returns:** `NearbyResult<Lga>[] | null` (`null` when source LGA cannot be resolved).

#### `distanceBetween(from, to)`

Straight-line (Haversine) distance between two points.

```js
distanceBetween({ lat: 6.45, lng: 3.39 }, { lat: 9.07, lng: 7.39 });
// {
//   distance_km: 535.21,
//   duration_minutes: 803,
//   duration_text: '13 hr 23 mins',
//   from: { lat: 6.45, lng: 3.39, ... },
//   to: { lat: 9.07, lng: 7.39, ... },
//   source: 'haversine'
// }

// You can also pass a state/LGA slug or name:
distanceBetween('ikeja', 'wuse'); // resolves names/slugs to coordinates
```

**Point input**
- `{ lat: number, lng: number, name?: string }`, or
- a state/LGA slug or name string (state is tried first, then LGA).

**Notes**
- This is straight-line distance, not road distance. For road routing/polyline/steps, use the hosted API `/route`.
- `duration_*` is a rough estimate based on `40 km/h` average speed (same assumption as the API's Haversine fallback).

#### `isWithinNigeria(lat, lng)`

```js
isWithinNigeria(6.45, 3.39);  // true
isWithinNigeria(51.5, -0.1);  // false
```

Bounding-box check (Nigeria approx: lat `4.27..13.89`, lng `2.67..14.68`).

#### `validateCoordinates(lat, lng)`

```js
validateCoordinates(6.45, 3.39);
// {
//   lat: 6.45,
//   lng: 3.39,
//   valid: true,
//   in_nigeria: true,
//   nearest_lga: { name: 'Ikeja', state: 'Lagos', slug: 'ikeja', distance_km: 2.3 }
// }
```

**Returns**

```ts
interface CoordinateValidation {
  lat: number;
  lng: number;
  valid: boolean;       // lat/lng are numeric and within global bounds
  in_nigeria: boolean;  // inside Nigeria bounding box
  nearest_lga: { name: string; state: string; slug: string; distance_km: number } | null;
}
```

`nearest_lga` is populated only when `in_nigeria` is `true`.

#### `haversineKm(lat1, lng1, lat2, lng2)`

Low-level distance helper.

```js
haversineKm(6.5244, 3.3792, 9.0765, 7.3986); // ~534 km
```

#### `slugify(str)`

Normalizes a string to the same slug style used by the dataset.

```js
slugify('Akwa Ibom'); // 'akwa-ibom'
```

---

### Raw data exports

```js
import { states, lgas, geoZones, all } from '@uselodger/nigeria-locations';

states;   // State[] (37)
lgas;     // Lga[] (764)
geoZones; // { NC: 'North Central', ... }
all();    // { states, lgas, geoZones }
```

You can use the raw arrays for custom indexing/filtering. Treat them as read-only.

---

## Common recipes

### Populate dependent State → LGA dropdowns

```js
import { getStates, getLgas } from '@uselodger/nigeria-locations';

const states = getStates().map((s) => ({ value: s.slug, label: s.name }));

function lgaOptionsForState(stateSlug) {
  return getLgas({ state: stateSlug }).map((l) => ({
    value: l.slug,
    label: l.name,
    postalCode: l.postal_code,
  }));
}
```

### Validate a user's selected LGA belongs to a state

```js
import { getLga, getState } from '@uselodger/nigeria-locations';

function isValidSelection(stateInput, lgaInput) {
  const state = getState(stateInput);
  if (!state) return false;
  const lga = getLga(lgaInput, state.slug);
  return Boolean(lga && !Array.isArray(lga));
}
```

### Resolve a postal code during checkout/KYC

```js
import { lookupPostalCode } from '@uselodger/nigeria-locations';

const result = lookupPostalCode(userInput);
if (result?.match === 'lga') {
  // exact LGA match
} else if (result?.match === 'state_prefix') {
  // state-level fallback only
}
```

### Find nearest delivery hub/location

```js
import { nearby } from '@uselodger/nigeria-locations';

const nearest = nearby({ lat: 6.45, lng: 3.39, radiusKm: 50, limit: 3, type: 'lga' });
```

---

## Relationship to the hosted API

This monorepo contains both:

- **Laravel API** (root app) — hosted HTTP API with geocoding, routing, bounds, distance matrix, etc.
- **NPM package** (`packages/nigeria-locations`) — local/offline JS dataset + utilities.

| Need | Use |
|---|---|
| States/LGAs/zones/postal/coordinates in JS app | NPM package |
| Nearby/distance (Haversine) in JS app | NPM package |
| Reverse/forward geocoding (Nominatim) | Hosted API |
| Road routing / polyline / turn-by-turn (OSRM) | Hosted API |
| Non-JS clients or central HTTP service | Hosted API |
| Bulk server-side coordinate validation with no external deps | Either (API `/geocode/validate` or package `validateCoordinates`) |

Hosted API base URL: `https://nigeria.jamiuadewaleyusuf.com/api/v1`

---

## Data updates / regeneration

The dataset is generated from the Laravel seeders in this repository:

- `database/seeders/StateSeeder.php`
- `database/seeders/LgaSeeder.php`

To regenerate the package data after seeder changes:

```bash
# from the repo root
node packages/nigeria-locations/scripts/build-data.mjs

# or from the package directory
cd packages/nigeria-locations
npm run build:data
```

This rewrites:
- `packages/nigeria-locations/src/data/states.json`
- `packages/nigeria-locations/src/data/lgas.json`

---

## Development (monorepo)

```bash
git clone https://github.com/JDD-Webmaster/geo-location.git
cd geo-location/packages/nigeria-locations

node --test            # run tests
npm run build:data     # rebuild data from Laravel seeders
```

Package layout:

```text
packages/nigeria-locations/
  src/
    data/
      states.json
      lgas.json
    index.js        # ESM entry
    index.cjs       # CommonJS entry
    index.d.ts      # TypeScript declarations
  scripts/
    build-data.mjs  # regenerate data from seeders
  test/
    index.test.js
  README.md
  package.json
  LICENSE
```

---

## Publishing notes

The package is scoped to the `uselodger` npm organization and configured for public access:

```json
{
  "name": "@uselodger/nigeria-locations",
  "publishConfig": { "access": "public" }
}
```

Publish from the package directory (after version bump):

```bash
cd packages/nigeria-locations
npm publish --access public
```

---

## License

MIT © Jamiu Adewale Yusuf
