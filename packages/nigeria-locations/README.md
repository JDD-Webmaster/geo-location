# @uselodger/nigeria-locations

Nigeria location data, global countries/states, and geo utilities for JavaScript and TypeScript.

[![npm version](https://img.shields.io/npm/v/@uselodger/nigeria-locations.svg)](https://www.npmjs.com/package/@uselodger/nigeria-locations)
[![license](https://img.shields.io/npm/l/@uselodger/nigeria-locations.svg)](./LICENSE)

This package bundles the data used by the [Nigeria Locations API](https://nigeria.jamiuadewaleyusuf.com): **37 Nigerian states + FCT**, **764 LGAs**, coordinates, NIPOST postal codes, geopolitical zones, **250 global countries**, and **5,084 global states/provinces**.

Use it for fast in-process lookups — no HTTP request, no API key, no rate limit, and no runtime dependencies.

**This README is the complete package reference.** Everything you need to install, import, and use the package is on this page.

| Resource | Link |
|---|---|
| npm package | <https://www.npmjs.com/package/@uselodger/nigeria-locations> |
| Hosted API + project site | <https://nigeria.jamiuadewaleyusuf.com> |
| API endpoint reference | <https://nigeria.jamiuadewaleyusuf.com/#endpoints> |
| Extended docs | <https://jdd-webmaster.github.io/geo-location/> |
| AI agents & LLM guide | <https://jdd-webmaster.github.io/geo-location/ai-agents/> |
| MCP server for AI agents | [`@uselodger/nigeria-mcp`](https://www.npmjs.com/package/@uselodger/nigeria-mcp) — `npx -y @uselodger/nigeria-mcp` |
| Machine-readable docs | [`/llms.txt`](https://nigeria.jamiuadewaleyusuf.com/llms.txt) · [`/openapi.json`](https://nigeria.jamiuadewaleyusuf.com/openapi.json) |
| Source | <https://github.com/JDD-Webmaster/geo-location/tree/main/packages/nigeria-locations> |
| Issues | <https://github.com/JDD-Webmaster/geo-location/issues> |

> Use this package for local/offline data and Haversine geo helpers. Use [`@uselodger/nigeria-mcp`](https://www.npmjs.com/package/@uselodger/nigeria-mcp) to expose the same dataset as 13 offline MCP tools to Claude/Cursor/other AI agents. Use the hosted API for geocoding (Nominatim), road routing (OSRM), or non-JS clients.

---

## Contents

- [Highlights](#highlights)
- [Choose the right tool](#choose-the-right-tool)
- [Installation](#installation)
- [Quick start](#quick-start)
  - [ESM](#esm)
  - [CommonJS](#commonjs)
  - [TypeScript](#typescript)
  - [Subpath imports](#subpath-imports)
- [Data coverage](#data-coverage)
- [Data shapes](#data-shapes)
- [API reference](#api-reference)
  - [Nigerian states](#nigerian-states)
  - [Nigerian LGAs](#nigerian-lgas)
  - [Geopolitical zones](#geopolitical-zones)
  - [Global countries](#global-countries)
  - [Global states/provinces](#global-statesprovinces)
  - [Postal codes](#postal-codes)
  - [Geo utilities](#geo-utilities)
  - [Raw data exports](#raw-data-exports)
- [Recipes](#recipes)
- [Relationship to the hosted API](#relationship-to-the-hosted-api)
- [Troubleshooting](#troubleshooting)
- [Development](#development)
- [Publishing and releases](#publishing-and-releases)
- [Data attribution](#data-attribution)
- [License](#license)

---

## Highlights

- 37 Nigerian states/FCT, 764 LGAs, 6 geopolitical zones, NIPOST postal codes.
- 250 countries with ISO2/ISO3, numeric codes, phone codes, currency, capital, timezone, translations, and emoji.
- 5,084 global states/provinces with codes and coordinates.
- Zero runtime dependencies.
- ESM, CommonJS, and bundled TypeScript declarations.
- Subpath entry points: `/states`, `/lgas`, `/countries`, `/country-states`.
- Data generated from the same canonical sources as the hosted API, so both stay in sync.

## Choose the right tool

| Need | Use this package | Use the hosted API |
|---|---|---|
| Nigerian states, LGAs, zones, postal codes in JS/TS | Yes | Also available |
| Global countries and states/provinces in JS/TS | Yes | Also available |
| Nearby, Haversine distance, coordinate validation | Yes | Also available |
| Offline/no-network lookups | Yes | No |
| Reverse/forward geocoding | No | Yes (`/geocode/*`) |
| Road routing, polyline, turn-by-turn steps | No | Yes (`/route`, `/route/lgas`) |
| Non-JS clients / shared HTTP service | No | Yes |

Hosted API base URL: `https://nigeria.jamiuadewaleyusuf.com/api/v1`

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

Requires Node.js `>=18`.

## Quick start

### ESM

```js
import {
  getStates, getState, getLgas, searchLgas,
  getCountries, getCountry, getCountryStates,
  lookupPostalCode, nearby, distanceBetween, validateCoordinates,
} from '@uselodger/nigeria-locations';

getState('lagos');                      // by slug, name, or ISO code (NG-LA)
getLgas({ state: 'Lagos' });
searchLgas('ikeja');

getCountry('NG');                       // ISO2, ISO3, numeric code, or name
getCountry('NGA');
getCountryStates('NG').length;          // 37

lookupPostalCode('100281');
nearby({ lat: 6.45, lng: 3.39, radiusKm: 30, limit: 5 });
distanceBetween('ikeja', 'lekki');
validateCoordinates(6.45, 3.39);
```

### CommonJS

```js
const {
  getState, getLgasByState, getCountry, getCountryStates, distanceBetween,
} = require('@uselodger/nigeria-locations');

const lagos = getState('NG-LA');
const lgas = getLgasByState('lagos');
const nigeria = getCountry('Nigeria');
const states = getCountryStates('NG');
const distance = distanceBetween('ikeja', 'lekki');
```

### TypeScript

Bundled declarations cover all exports.

```ts
import {
  getCountry, getCountryStates, getState,
  type Country, type CountryState, type State, type Lga,
} from '@uselodger/nigeria-locations';

const nigeria: Country | null = getCountry('NG');
const states: CountryState[] = getCountryStates('NG') ?? [];
const lagos: State | null = getState('lagos');
```

### Subpath imports

Use a subpath when you only need one area of the API.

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

> Subpaths are convenience entry points, not smaller downloads. The global country-state dataset is about 1.4 MB of JSON.

## Data coverage

| Dataset | Count | Entry point |
|---|---:|---|
| Nigerian states + FCT | 37 | `states`, `getStates()`, `getState()` |
| Nigerian LGAs | 764 | `lgas`, `getLgas()`, `getLga()` |
| Geopolitical zones | 6 | `getGeoZones()` |
| Global countries | 250 | `countries`, `getCountries()` |
| Global states/provinces | 5,084 | `countryStates`, `getCountryStates()` |

The bundled LGA count is the current coverage of this dataset. See [Data & attribution](https://github.com/JDD-Webmaster/geo-location/blob/main/docs/data.md) for sources and notices.

## Data shapes

### State (Nigeria-specific)

```ts
interface State {
  name: string;
  slug: string;
  capital: string;
  geo_zone: 'NC' | 'NE' | 'NW' | 'SE' | 'SS' | 'SW';
  geo_zone_full: string;
  lat: number;
  lng: number;
  postal_prefix: string;
  iso_code: string;
  country_code: 'NG';
}
```

### LGA (Nigeria-specific)

```ts
interface Lga {
  name: string;
  slug: string;
  state: string;
  state_slug: string;
  lat: number;
  lng: number;
  postal_code: string;
  country_code: 'NG';
}
```

### Country (global)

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

### CountryState (global)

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

## API reference

### Nigerian states

#### `getStates(options?)`

```js
getStates();                             // State[] (37)
getStates({ geo_zone: 'SW' });           // 6 states
getStates({ geo_zone: 'South West' });   // same
getStates({ geo_zone: 'XX' });           // []
```

#### `getState(identifier)` / `resolveState(identifier)`

Accepts a slug, name (case-insensitive), or ISO 3166-2:NG code.

```js
getState('lagos');   // by slug
getState('Lagos');   // by name
getState('NG-LA');   // by ISO code
getState('nope');    // null
```

### Nigerian LGAs

#### `getLgas(options?)`

```js
getLgas();                    // all 764
getLgas({ state: 'Lagos' });  // filter by state slug/name/ISO
getLgas({ state: 'Nope' });   // []
```

#### `getLgasByState(stateIdentifier)`

```js
getLgasByState('rivers'); // Lga[]
getLgasByState('bad');    // null
```

#### `getLga(identifier, stateIdentifier?)`

```js
getLga('ikeja');                // Lga | Lga[] | null
getLga('ikeja', 'lagos');       // Lga | null (recommended)
```

An array is returned when a name is ambiguous across states and no state filter is supplied.

#### `searchLgas(query, options?)`

```js
searchLgas('port');
searchLgas('aba', { state: 'abia' });
searchLgas('ike', { limit: 5 });
searchLgas('a'); // [] (minimum 2 characters)
```

### Geopolitical zones

```js
getGeoZones();                    // 6 zones with states
getStatesByZone('SW');            // State[]
getStatesByZone('south-west');    // State[]
getStatesByZone('XX');            // null
listZoneCodes();                  // { NC: 'North Central', ... }
```

### Global countries

#### `getCountries(options?)`

```js
getCountries();                                // all 250
getCountries({ region: 'Africa' });
getCountries({ subregion: 'Western Africa' });
getCountries({ q: 'Nig' });                    // name/ISO/capital/currency/phone
getCountries({ limit: 10 });
```

Options:

- `region?: string`
- `subregion?: string`
- `q?: string` — matches name, ISO2, ISO3, numeric code, capital, currency, and phone code. At least 2 characters recommended.
- `limit?: number` — default `250`.

#### `getCountry(identifier)` / `resolveCountry(identifier)`

Accepts ISO2, ISO3, numeric code, source ID, or name.

```js
getCountry('NG');       // ISO2
getCountry('NGA');      // ISO3
getCountry('566');      // numeric code
getCountry('Nigeria');  // name
getCountry(161);        // source id
getCountry('XX');       // null
```

#### `searchCountries(query, options?)`

Alias for `getCountries({ ...options, q: query })`.

```js
searchCountries('Nigeria');
searchCountries('naira', { region: 'Africa' });
```

#### `getCountriesByRegion(region)` / `getCountriesByPhoneCode(phoneCode)`

```js
getCountriesByRegion('Africa');
getCountriesByPhoneCode('+234'); // [{ name: 'Nigeria', iso2: 'NG', ... }]
getCountriesByPhoneCode('234');  // same; leading + is optional
```

### Global states/provinces

> `getCountryStates()` uses the global dataset with `state_code` and source IDs. `getStates()` uses the Nigeria-specific dataset with LGAs and geopolitical zones.

```js
getCountryStates('NG');                       // 37
getCountryStates('NGA');                      // same
getCountryStates('Nigeria', { q: 'Lagos' });  // filter by name/code
getCountryStates('US', { state_code: 'CA' }); // California
getCountryStates('XX');                       // null

getCountryState('NG', 'AB');      // by state_code
getCountryState('NG', 'abia');    // by name
getCountryState('NG', 303);       // by source id
getCountryState('XX', 'AB');      // null
```

### Postal codes

```js
lookupPostalCode('100281');
// { postal_code: '100281', match: 'lga', lga: {...}, state: {...} }

lookupPostalCode('100999');
// { postal_code: '100999', match: 'state_prefix', lga: null, state: {...} }

lookupPostalCode('000000'); // null
```

A `state_prefix` match means only the state is known; ask the user to confirm the LGA.

### Geo utilities

```js
nearby({ lat: 6.45, lng: 3.39, radiusKm: 30, limit: 5 });
nearby({ lat: 9.07, lng: 7.39, type: 'state', radiusKm: 200 });
nearbyLgas('ikeja', { radiusKm: 30, limit: 5 });

distanceBetween({ lat: 6.45, lng: 3.39 }, { lat: 9.07, lng: 7.39 });
distanceBetween('ikeja', 'lekki');

isWithinNigeria(6.45, 3.39);       // true
validateCoordinates(6.45, 3.39);   // { lat, lng, valid, in_nigeria, nearest_lga }
haversineKm(6.5244, 3.3792, 9.0765, 7.3986);
slugify('Akwa Ibom');              // 'akwa-ibom'
```

`distanceBetween()` accepts `{lat, lng}`, Nigerian state/LGA slugs or names, or a global country-state name fallback. It returns straight-line Haversine distance. Use the hosted API `/route` for road routing.

### Raw data exports

```js
import {
  states, lgas, countries, countryStates, geoZones, all,
} from '@uselodger/nigeria-locations';

all();
// { states, lgas, countries, countryStates, geoZones }
```

Treat raw arrays as read-only. Copy/filter them instead of mutating them.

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

### Validate a Nigerian state/LGA selection

```js
import { getState, getLga, lookupPostalCode } from '@uselodger/nigeria-locations';

function isValidSelection(stateInput, lgaInput) {
  const state = getState(stateInput);
  if (!state) return false;

  const lga = getLga(lgaInput, state.slug);
  return Boolean(lga && !Array.isArray(lga));
}

const postal = lookupPostalCode('100281');
if (postal?.match === 'state_prefix') {
  // Ask the user to confirm the LGA.
}
```

### Phone prefix, currency, and flag

```js
import { getCountriesByPhoneCode } from '@uselodger/nigeria-locations';

const ng = getCountriesByPhoneCode('234')[0];
// ng.emoji === '🇳🇬'
// ng.currency === 'NGN'
// ng.timezones[0].zoneName === 'Africa/Lagos'
```

## Relationship to the hosted API

| Need | Use |
|---|---|
| Local/offline Nigeria or global data in JS/TS | This package |
| Nearby/distance/coordinate validation in JS/TS | This package |
| Reverse/forward geocoding | Hosted API `/geocode/*` |
| Road routing, polyline, steps | Hosted API `/route` |
| Non-JS clients / central HTTP service | Hosted API |

- Hosted API and endpoint reference: <https://nigeria.jamiuadewaleyusuf.com/>
- API base URL: `https://nigeria.jamiuadewaleyusuf.com/api/v1`

## Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| `Cannot find module '@uselodger/nigeria-locations'` | Package not installed or different Node environments | Re-run `npm install`; check `package.json`. |
| `getLga()` returns an array | Ambiguous name across states | Pass a state: `getLga(name, stateSlug)`. |
| `getCountryStates('Nigeria')` differs from `getStates()` | Different datasets | Use `getStates()` for Nigeria + LGAs/zones; `getCountryStates()` for global state codes/IDs. |
| `nearby()` throws `TypeError` | Invalid lat/lng | Pass numbers, not strings with extra text. |
| Large memory/bundle size | Full global dataset imported | Use subpath `/states` or `/lgas` if you do not need countries. |
| `lookupPostalCode()` returns `state_prefix` | No LGA-level postal match | Ask the user to confirm the LGA. |

## Development

```bash
git clone https://github.com/JDD-Webmaster/geo-location.git
cd geo-location/packages/nigeria-locations

npm test
npm run build:data
npm pack --dry-run
```

Package data is generated from these canonical monorepo sources:

- Nigeria: `database/seeders/StateSeeder.php`, `database/seeders/LgaSeeder.php`
- Global: `database/data/countries.json`, `database/data/country-states.json`

The API seeders read the same sources, so API and npm stay in sync.

## Publishing and releases

The package is scoped to the `uselodger` npm organization and configured for public access:

```json
{
  "name": "@uselodger/nigeria-locations",
  "publishConfig": { "access": "public" }
}
```

First publish, after `npm login`:

```bash
cd packages/nigeria-locations
npm publish --access public
```

If npm staged publishing is enabled for a new package, npm may create a public `0.0.0-stage` placeholder while the real version awaits review. Approve it from npmjs.com → **Staged Packages**, or with:

```bash
npm stage list @uselodger/nigeria-locations
npm stage view <stage-id>
npm stage approve <stage-id>
```

Future releases are tag-based. From the package directory, use the release script to rebuild, test, bump the version, create the `v*` tag, and push it:

```bash
npm run release            # patch
npm run release -- minor   # or major / explicit version
npm run release -- first   # tag the current version without bumping
```

The pushed tag triggers `.github/workflows/publish-npm.yml`, which publishes to `@uselodger` with provenance when npm trusted publishing is configured. The workflow skips versions that are already on npm, so tagging a manually published first release is safe.

Full deployment instructions: <https://jdd-webmaster.github.io/geo-location/deployment/>

## Data attribution

Nigeria dataset sources are documented in the [project README](https://github.com/JDD-Webmaster/geo-location#data-sources). Global country/state data is from [Countries States Cities Database](https://github.com/dr5hn/countries-states-cities-database), ODbL v1.0, with attribution required.

Notices shipped with the package:

- [`THIRD_PARTY_NOTICES.md`](https://github.com/JDD-Webmaster/geo-location/blob/main/packages/nigeria-locations/THIRD_PARTY_NOTICES.md)
- [`data-attribution/ODbL-1.0.txt`](https://github.com/JDD-Webmaster/geo-location/blob/main/packages/nigeria-locations/data-attribution/ODbL-1.0.txt)
- [`data-attribution/SOURCES.txt`](https://github.com/JDD-Webmaster/geo-location/blob/main/packages/nigeria-locations/data-attribution/SOURCES.txt)
- [`data-attribution/Unicode-3.0.txt`](https://github.com/JDD-Webmaster/geo-location/blob/main/packages/nigeria-locations/data-attribution/Unicode-3.0.txt)

## License

Code: MIT. Data: ODbL v1.0 and the source notices above. See [`THIRD_PARTY_NOTICES.md`](https://github.com/JDD-Webmaster/geo-location/blob/main/packages/nigeria-locations/THIRD_PARTY_NOTICES.md).
