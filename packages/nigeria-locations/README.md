# @uselodger/nigeria-locations

Nigeria location data, global countries/states, and geo utilities for JavaScript/TypeScript.

This package bundles the data used by the [Nigeria Locations API](https://nigeria.jamiuadewaleyusuf.com): **37 Nigerian states + FCT**, **764 LGAs**, coordinates, postal codes, geopolitical zones, **250 global countries**, and **5,000+ global states/provinces**.

Use it for in-process lookups — no HTTP request, no API key, no rate limit.

- **Full usage guide:** <https://jdd-webmaster.github.io/geo-location/npm/>
- **API reference:** <https://jdd-webmaster.github.io/geo-location/api/>
- **NPM deployment instructions:** <https://jdd-webmaster.github.io/geo-location/deployment/>
- **Source:** <https://github.com/JDD-Webmaster/geo-location/tree/main/packages/nigeria-locations>
- **npm:** <https://www.npmjs.com/package/@uselodger/nigeria-locations> (after first publish)

> Use this package for local/offline data and Haversine geo helpers. Use the hosted API for geocoding (Nominatim), road routing (OSRM), or non-JS clients.

## Highlights

- 37 Nigerian states/FCT, 764 LGAs, 6 geopolitical zones, NIPOST postal codes.
- 250 countries with ISO2/ISO3, phone codes, currency, capital, timezone, translations, emoji.
- 5,000+ global states/provinces with codes and coordinates.
- Zero runtime dependencies; ESM + CommonJS + TypeScript types.
- Subpath entry points: `/states`, `/lgas`, `/countries`, `/country-states`.
- Data generated from this monorepo's canonical seeders/data files.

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

getState('lagos');                      // slug, name, or ISO code (NG-LA)
getLgas({ state: 'Lagos' });
searchLgas('ikeja');

getCountry('NG');                       // ISO2, ISO3, numeric code, or name
getCountry('NGA');
getCountryStates('NG').length;          // 37
getCountryStates('NG', { state_code: 'AB' });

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

## Data coverage

| Dataset | Count | Entry point |
|---|---:|---|
| Nigerian states + FCT | 37 | `states`, `getStates()`, `getState()` |
| Nigerian LGAs | 764 | `lgas`, `getLgas()`, `getLga()` |
| Geopolitical zones | 6 | `getGeoZones()` |
| Global countries | 250 | `countries`, `getCountries()` |
| Global states/provinces | 5,000+ | `countryStates`, `getCountryStates()` |

Full coverage and license details: <https://jdd-webmaster.github.io/geo-location/data/>.

## Data shapes

### State (Nigeria-specific)

```ts
interface State {
  name: string; slug: string; capital: string;
  geo_zone: 'NC' | 'NE' | 'NW' | 'SE' | 'SS' | 'SW';
  geo_zone_full: string;
  lat: number; lng: number;
  postal_prefix: string; iso_code: string; country_code: 'NG';
}
```

### LGA (Nigeria-specific)

```ts
interface Lga {
  name: string; slug: string; state: string; state_slug: string;
  lat: number; lng: number; postal_code: string; country_code: 'NG';
}
```

### Country (global)

```ts
interface Country {
  id: number; name: string; iso2: string; iso3: string;
  numeric_code: string; phone_code: string;
  capital: string; currency: string; currency_name: string; currency_symbol: string;
  tld: string; native: string; region: string; subregion: string;
  nationality: string; timezones: CountryTimezone[];
  translations: Record<string, string>;
  latitude: number; longitude: number; emoji: string; emojiU: string;
}
```

### CountryState (global)

```ts
interface CountryState {
  id: number; name: string; country_id: number;
  country_code: string; country_name: string;
  state_code: string; type: string | null;
  latitude: number; longitude: number;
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

```js
getState('lagos');   // by slug
getState('Lagos');   // by name (case-insensitive)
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
searchLgas('a'); // [] (min 2 chars)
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

#### `getCountry(identifier)` / `resolveCountry(identifier)`

```js
getCountry('NG');       // ISO2
getCountry('NGA');      // ISO3
getCountry('566');      // numeric code
getCountry('Nigeria');  // name
getCountry(161);        // source id
getCountry('XX');       // null
```

#### `searchCountries(query, options?)`

```js
searchCountries('Nigeria');
searchCountries('naira', { region: 'Africa' });
```

#### `getCountriesByRegion(region)` / `getCountriesByPhoneCode(phoneCode)`

```js
getCountriesByRegion('Africa');
getCountriesByPhoneCode('+234'); // [{ name: 'Nigeria', iso2: 'NG', ... }]
getCountriesByPhoneCode('234');  // same
```

### Global states/provinces

> `getCountryStates()` uses the global dataset (with `state_code` and source IDs). `getStates()` uses the Nigeria-specific dataset (with LGAs and geopolitical zones).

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
// { postal_code, match: 'lga', lga, state }

lookupPostalCode('100999');
// { postal_code, match: 'state_prefix', lga: null, state }

lookupPostalCode('000000'); // null
```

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

`distanceBetween()` accepts `{lat, lng}`, Nigerian state/LGA slugs/names, or a global country-state name fallback. It is straight-line Haversine distance; use the hosted API `/route` for road routing.

### Raw data exports

```js
import {
  states, lgas, countries, countryStates, geoZones, all,
} from '@uselodger/nigeria-locations';

all();
// { states, lgas, countries, countryStates, geoZones }
```

Treat raw arrays as read-only.

## Recipes

### Country → state dropdown

```js
import { getCountries, getCountryStates } from '@uselodger/nigeria-locations';

const countries = getCountries().map((c) => ({ value: c.iso2, label: c.name }));
const statesFor = (iso2) => (getCountryStates(iso2) ?? []).map((s) => ({
  value: s.state_code,
  label: s.name,
}));
```

### Validate a Nigerian state/LGA selection

```js
import { getState, getLga } from '@uselodger/nigeria-locations';

function isValidSelection(stateInput, lgaInput) {
  const state = getState(stateInput);
  if (!state) return false;
  const lga = getLga(lgaInput, state.slug);
  return Boolean(lga && !Array.isArray(lga));
}
```

### Prefix with phone codes and flag

```js
import { getCountriesByPhoneCode } from '@uselodger/nigeria-locations';

const ng = getCountriesByPhoneCode('234')[0];
// ng.emoji === '🇳🇬', ng.currency === 'NGN', ng.timezones[0].zoneName === 'Africa/Lagos'
```

## Relationship to the hosted API

| Need | Use |
|---|---|
| Local/offline Nigeria or global data in JS/TS | This package |
| Nearby/distance/coordinate validation in JS/TS | This package |
| Reverse/forward geocoding | Hosted API `/geocode/*` |
| Road routing, polyline, steps | Hosted API `/route` |
| Non-JS clients / central HTTP service | Hosted API |

API docs: <https://jdd-webmaster.github.io/geo-location/api/>
Base URL: `https://nigeria.jamiuadewaleyusuf.com/api/v1`

## Data updates / regeneration

The package data is generated from this monorepo:

- Nigeria: `database/seeders/StateSeeder.php`, `database/seeders/LgaSeeder.php`
- Global: `database/data/countries.json`, `database/data/country-states.json`

```bash
# from the repo root
node packages/nigeria-locations/scripts/build-data.mjs

# or from the package directory
cd packages/nigeria-locations
npm run build:data
node --test
```

The API seeders read the same sources, so API and npm stay in sync.

## Development (monorepo)

```bash
git clone https://github.com/JDD-Webmaster/geo-location.git
cd geo-location/packages/nigeria-locations

node --test
npm run build:data
npm pack --dry-run
```

## Publishing

The package is scoped to the `uselodger` npm organization and configured for public access:

```json
{
  "name": "@uselodger/nigeria-locations",
  "publishConfig": { "access": "public" }
}
```

First publish (after `npm login`):

```bash
cd packages/nigeria-locations
npm publish --access public
```

Future releases are tag-based. Use the release script to rebuild, test, bump the version, create the `v*` tag, and push it:

```bash
npm run release            # patch
npm run release -- minor   # or major / explicit version
npm run release -- first   # tag the current version without bumping
```

The pushed tag triggers `.github/workflows/publish-npm.yml`, which publishes to `@uselodger` with provenance when npm trusted publishing is configured.

Full instructions: <https://jdd-webmaster.github.io/geo-location/deployment/>.

## Data attribution

Nigeria dataset sources are documented in the project README. Global country/state data is from [Countries States Cities Database](https://github.com/dr5hn/countries-states-cities-database), ODbL v1.0, with attribution required.

Full notices ship with the package:

- `THIRD_PARTY_NOTICES.md`
- `data-attribution/ODbL-1.0.txt`
- `data-attribution/SOURCES.txt`
- `data-attribution/Unicode-3.0.txt`

## License

Code: MIT. Data: ODbL v1.0 and the source notices above. See `THIRD_PARTY_NOTICES.md`.
