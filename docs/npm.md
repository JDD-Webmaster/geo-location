---
title: NPM usage guide
description: How to install and use @uselodger/nigeria-locations, the offline JavaScript/TypeScript companion to the Nigeria Locations API.
nav_order: 2
permalink: /npm/
---

# NPM usage guide

`@uselodger/nigeria-locations` is the local/offline JavaScript companion to the Nigeria Locations API. It ships the dataset and helper functions in the package, so lookups are fast and work without network access.

The [npm package README](https://www.npmjs.com/package/@uselodger/nigeria-locations) is the canonical package reference and is self-contained. This page mirrors it for the docs site.

- Package: `@uselodger/nigeria-locations`
- npm: <https://www.npmjs.com/package/@uselodger/nigeria-locations>
- Hosted API + project site: <https://nigeria.jamiuadewaleyusuf.com>
- Source: <https://github.com/JDD-Webmaster/geo-location/tree/main/packages/nigeria-locations>

## Install

```bash
npm install @uselodger/nigeria-locations
```

```bash
pnpm add @uselodger/nigeria-locations
```

```bash
yarn add @uselodger/nigeria-locations
```

Requires Node.js `>=18`. No runtime dependencies.

## Import styles

### ESM (main entry)

```js
import {
  // Nigeria
  getStates,
  getState,
  getLgas,
  getLgasByState,
  searchLgas,
  getGeoZones,
  lookupPostalCode,
  // Global
  getCountries,
  getCountry,
  getCountryStates,
  getCountryState,
  // Geo helpers
  nearby,
  distanceBetween,
  validateCoordinates,
} from '@uselodger/nigeria-locations';

getState('lagos');                 // { name: 'Lagos', ... }
getCountry('NG');                  // { name: 'Nigeria', iso3: 'NGA', ... }
getCountryStates('NG').length;     // 37
```

### CommonJS

```js
const {
  getState,
  getCountry,
  getCountryStates,
  distanceBetween,
} = require('@uselodger/nigeria-locations');

const lagos = getState('NG-LA');
const nigeria = getCountry('Nigeria');
```

### TypeScript

Bundled declarations cover all exports.

```ts
import {
  getCountry,
  getCountryStates,
  type Country,
  type CountryState,
  type State,
  type Lga,
} from '@uselodger/nigeria-locations';

const nigeria: Country | null = getCountry('NG');
const states: CountryState[] = getCountryStates('NG') ?? [];
const lagos: State | null = getState('lagos');
```

### Subpath imports (smaller mental model)

Subpaths are available if you only want one area of the API.

```js
import { getStates, getState } from '@uselodger/nigeria-locations/states';
import { getLgas, searchLgas } from '@uselodger/nigeria-locations/lgas';
import { getCountries, getCountry } from '@uselodger/nigeria-locations/countries';
import { getCountryStates, getCountryState } from '@uselodger/nigeria-locations/country-states';
```

CommonJS subpaths work too:

```js
const { getCountry } = require('@uselodger/nigeria-locations/countries');
```

> The code is bundled as a single package; subpaths are convenience entry points, not separate downloads. The full country-state dataset is ~1.4 MB JSON.

## Data at a glance

| Dataset | Count | Entry point |
|---|---:|---|
| Nigerian states + FCT | 37 | `states`, `getStates()`, `getState()` |
| Nigerian LGAs | 764 | `lgas`, `getLgas()`, `getLga()` |
| Geopolitical zones | 6 | `getGeoZones()` |
| Global countries | 250 | `countries`, `getCountries()` |
| Global states/provinces | 5,000+ | `countryStates`, `getCountryStates()` |

Data source and license details: [Data & attribution](/geo-location/data/). The bundled Nigeria dataset currently contains 764 LGAs.

## Nigerian states

### `getStates(options?)`

```js
getStates();                          // State[] (37)
getStates({ geo_zone: 'SW' });        // 6 South West states
getStates({ geo_zone: 'South West' });// same
getStates({ geo_zone: 'XX' });        // []
```

`geo_zone` accepts `NC`, `NE`, `NW`, `SE`, `SS`, `SW` or the full zone name.

### `getState(identifier)`

Resolves by slug, name, or ISO code.

```js
getState('lagos');   // slug
getState('Lagos');   // name, case-insensitive
getState('NG-LA');   // ISO 3166-2:NG
getState('nope');    // null
```

### `resolveState(identifier)`

Alias of `getState`.

### `getGeoZones()` / `getStatesByZone(zone)` / `listZoneCodes()`

```js
getGeoZones();
// [{ zone: 'NC', zone_full: 'North Central', state_count: 7, states: [...] }, ...]

getStatesByZone('south-west'); // State[]
getStatesByZone('SW');         // State[]
getStatesByZone('XX');         // null

listZoneCodes();
// { NC: 'North Central', NE: 'North East', NW: 'North West', SE: 'South East', SS: 'South South', SW: 'South West' }
```

## Nigerian LGAs

### `getLgas(options?)`

```js
getLgas();                       // all 764
getLgas({ state: 'Lagos' });     // LGAs in Lagos
getLgas({ state: 'NG-LA' });     // same, by ISO
getLgas({ state: 'Unknown' });   // []
```

### `getLgasByState(stateIdentifier)`

```js
getLgasByState('rivers'); // Lga[]
getLgasByState('bad');    // null
```

### `getLga(identifier, stateIdentifier?)`

```js
getLga('ikeja');                 // Lga | Lga[] | null
getLga('ikeja', 'lagos');        // Lga | null (recommended)
```

Returns an array when an LGA name is ambiguous across states and no state filter is supplied.

### `searchLgas(query, options?)`

```js
searchLgas('port');                          // matches "Port Harcourt", etc.
searchLgas('aba', { state: 'abia' });        // scoped
searchLgas('aba', { limit: 10 });            // max results
searchLgas('a');                             // [] (minimum 2 characters)
```

## Global countries

### `getCountries(options?)`

```js
getCountries();                              // all 250
getCountries({ region: 'Africa' });
getCountries({ subregion: 'Western Africa' });
getCountries({ q: 'Nig' });                  // name/ISO/capital/currency/phone code
getCountries({ limit: 10 });
```

Options:

- `region?: string`
- `subregion?: string`
- `q?: string` — at least 2 characters recommended; matches name, ISO2, ISO3, numeric code, capital, currency, phone code.
- `limit?: number` — default `250`.

### `getCountry(identifier)` / `resolveCountry(identifier)`

```js
getCountry('NG');       // ISO2
getCountry('NGA');      // ISO3
getCountry('566');      // numeric code
getCountry('Nigeria');  // name, case-insensitive
getCountry(161);        // source id
getCountry('XX');       // null
```

Returns:

```ts
interface Country {
  id: number;
  name: string;
  iso2: string;
  iso3: string;
  numeric_code: string;
  phone_code: string;
  capital: string;
  currency: string;
  currency_name: string;
  currency_symbol: string;
  tld: string;
  native: string;
  region: string;
  subregion: string;
  nationality: string;
  timezones: CountryTimezone[];
  translations: Record<string, string>;
  latitude: number;
  longitude: number;
  emoji: string;
  emojiU: string;
}
```

### `searchCountries(query, options?)`

Alias for `getCountries({ ...options, q: query })`.

```js
searchCountries('Nigeria');
searchCountries('naira', { region: 'Africa' });
```

### `getCountriesByRegion(region)`

```js
getCountriesByRegion('Africa');
```

### `getCountriesByPhoneCode(phoneCode)`

```js
getCountriesByPhoneCode('+234'); // [{ name: 'Nigeria', iso2: 'NG', ... }]
getCountriesByPhoneCode('234');  // same
```

Leading `+` is stripped before matching.

## Global states/provinces

> This dataset is separate from the Nigerian `getStates()` function. Use `getCountryStates('NG')` for the global-dataset view of Nigerian states (with `state_code` and external IDs). Use `getStates()`/`getLgas()` for the Nigeria-specific dataset that includes LGAs and geopolitical zones.

### `getCountryStates(countryIdentifier, options?)`

```js
getCountryStates('NG');                       // 37 global states for Nigeria
getCountryStates('NGA');                      // same
getCountryStates('Nigeria');                  // same
getCountryStates('US', { state_code: 'CA' }); // California
getCountryStates('NG', { q: 'Lagos' });       // by name/code
getCountryStates('XX');                       // null
```

Options:

- `state_code?: string` — exact, case-insensitive code match.
- `q?: string` — name/code substring.
- `limit?: number` — default `5000`.

Returns:

```ts
interface CountryState {
  id: number;
  name: string;
  country_id: number;
  country_code: string;
  country_name: string;
  state_code: string;
  type: string | null;
  latitude: number;
  longitude: number;
}
```

### `getCountryState(countryIdentifier, stateIdentifier)`

```js
getCountryState('NG', 'AB');      // by state_code
getCountryState('NG', 'abia');    // by name
getCountryState('NG', 303);       // by source id
getCountryState('XX', 'AB');      // null
```

## Postal codes

### `lookupPostalCode(code)`

```js
lookupPostalCode('100281');
// { postal_code: '100281', match: 'lga', lga: {...}, state: {...} }

lookupPostalCode('100999');
// may fall back to state prefix:
// { postal_code: '100999', match: 'state_prefix', lga: null, state: {...} }

lookupPostalCode('000000'); // null
```

## Geo helpers

### `nearby(options)`

```js
nearby({ lat: 6.45, lng: 3.39, radiusKm: 30, limit: 5 });
nearby({ lat: 6.45, lng: 3.39, radius: 30, limit: 5 }); // alias
nearby({ lat: 9.07, lng: 7.39, type: 'state', radiusKm: 200 });
```

Options:

- `lat`, `lng` (required)
- `radiusKm` / `radius` — default `100`
- `limit` — default `10`
- `type` — `'lga'` (default) or `'state'` (Nigeria state)

### `nearbyLgas(identifier, options?)`

```js
nearbyLgas('ikeja', { radiusKm: 30, limit: 5 });
nearbyLgas('ikeja', { state: 'lagos' }); // disambiguate
```

### `distanceBetween(from, to)`

```js
distanceBetween({ lat: 6.45, lng: 3.39 }, { lat: 9.07, lng: 7.39 });
distanceBetween('ikeja', 'lekki');
distanceBetween('Ikeja', 'California'); // global country-state name fallback
```

Points can be `{lat, lng}`, a Nigerian state/LGA slug/name, or (as a fallback) a global country-state name. Straight-line Haversine only; use the hosted API `/route` for road routing.

### `isWithinNigeria(lat, lng)` / `validateCoordinates(lat, lng)`

```js
isWithinNigeria(6.45, 3.39); // true
isWithinNigeria(51.5, -0.1); // false

validateCoordinates(6.45, 3.39);
// { lat, lng, valid: true, in_nigeria: true, nearest_lga: {...} }
```

### `haversineKm(lat1, lng1, lat2, lng2)` / `slugify(str)`

```js
haversineKm(6.5244, 3.3792, 9.0765, 7.3986); // ~534
slugify('Akwa Ibom'); // 'akwa-ibom'
```

## Raw data exports

```js
import {
  states, lgas, countries, countryStates, geoZones, all,
} from '@uselodger/nigeria-locations';

all();
// {
//   states, lgas, countries, countryStates, geoZones
// }
```

Treat raw arrays as read-only. Copy/filter them rather than mutating.

## Recipes

### Country → state dependent dropdown

```js
import { getCountries, getCountryStates } from '@uselodger/nigeria-locations';

const countries = getCountries().map((c) => ({ value: c.iso2, label: c.name }));

function statesFor(countryIso2) {
  return (getCountryStates(countryIso2) ?? []).map((s) => ({
    value: s.state_code,
    label: s.name,
  }));
}
```

### Prefix input with phone codes

```js
import { getCountriesByPhoneCode } from '@uselodger/nigeria-locations';

const country = getCountriesByPhoneCode('234')[0];
// country.emoji === '🇳🇬', country.currency === 'NGN'
```

### Checkout/KYC form validation

```js
import { getState, getLga, lookupPostalCode } from '@uselodger/nigeria-locations';

function isValidNigeriaSelection(stateInput, lgaInput) {
  const state = getState(stateInput);
  if (!state) return false;
  const lga = getLga(lgaInput, state.slug);
  return Boolean(lga && !Array.isArray(lga));
}

const postal = lookupPostalCode('100281');
if (postal?.match === 'state_prefix') {
  // only state-level confidence; ask user to confirm LGA
}
```

## Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| `Cannot find module '@uselodger/nigeria-locations'` | Package not installed or different Node environments | Re-run `npm install`; check `package.json`. |
| `getLga()` returns an array | Ambiguous name across states | Pass state: `getLga(name, stateSlug)`. |
| `getCountryStates('Nigeria')` differs from `getStates()` | Different datasets | Use `getStates()` for Nigeria+LGAs/zones; `getCountryStates()` for global state codes/IDs. |
| `nearby()` throws `TypeError` | Invalid lat/lng | Ensure numbers, not strings with extra text. |
| Large memory/bundle size | Full global dataset imported | Use subpath `@uselodger/nigeria-locations/states` or `/lgas` if you do not need countries. |

## Updating data

The npm data is generated from this monorepo:

```bash
cd packages/nigeria-locations
npm run build:data
node --test
```

See [Data & attribution](/geo-location/data/) for sources and [NPM deployment](/geo-location/deployment/) for publishing.

## License

Code: MIT. Data: ODbL v1.0 and source notices. See [Data & attribution](/geo-location/data/).
