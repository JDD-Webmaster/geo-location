# Nigeria Locations API

A free, open Laravel API providing structured Nigerian geo-data for developers —
states, LGAs, coordinates, postal codes, geopolitical zones, geocoding, routing,
and proximity search. No API key. No cost. No nonsense.

**Live API + project site:** [https://nigeria.jamiuadewaleyusuf.com](https://nigeria.jamiuadewaleyusuf.com)
**Base URL:** `https://nigeria.jamiuadewaleyusuf.com/api/v1`
**Extended docs:** [https://jdd-webmaster.github.io/geo-location/](https://jdd-webmaster.github.io/geo-location/)
**npm package:** [https://www.npmjs.com/package/@uselodger/nigeria-locations](https://www.npmjs.com/package/@uselodger/nigeria-locations)

> Also available as a zero-dependency npm package for local/offline use: [`@uselodger/nigeria-locations`](./packages/nigeria-locations) and an offline MCP server for AI agents: [`@uselodger/nigeria-mcp`](./packages/nigeria-mcp).

## Built for AI agents, LLMs & search engines

Everything is machine-readable and keyless (open CORS, no rate limits):

| Resource | URL |
|---|---|
| Typed OpenAPI 3.0.3 | [`/openapi.json`](https://nigeria.jamiuadewaleyusuf.com/openapi.json) |
| LLM quick index | [`/llms.txt`](https://nigeria.jamiuadewaleyusuf.com/llms.txt) |
| Full LLM reference | [`/llms-full.txt`](https://nigeria.jamiuadewaleyusuf.com/llms-full.txt) |
| Runtime capability manifest | [`/api/v1/meta`](https://nigeria.jamiuadewaleyusuf.com/api/v1/meta) |
| MCP tool manifest | [`/mcp.json`](https://nigeria.jamiuadewaleyusuf.com/mcp.json) |
| Unified fuzzy search | [`/api/v1/search?q=agege`](https://nigeria.jamiuadewaleyusuf.com/api/v1/search?q=agege) |
| Bulk datasets (JSON / NDJSON / CSV) | [`/datasets`](https://nigeria.jamiuadewaleyusuf.com/datasets) |
| State-by-state HTML + JSON-LD | [`/states`](https://nigeria.jamiuadewaleyusuf.com/states) |
| AI & search integration guide | [`docs/ai-agents/`](https://jdd-webmaster.github.io/geo-location/ai-agents/) |

```bash
# Offline MCP server for Claude / Cursor / ChatGPT / any MCP client
npx -y @uselodger/nigeria-mcp

# Bulk data for RAG, analytics, or offline apps
curl -O https://nigeria.jamiuadewaleyusuf.com/datasets/nigeria.json
curl -O https://nigeria.jamiuadewaleyusuf.com/datasets/lgas.csv
```

---

## What this solves

Every Nigerian developer building a product eventually hits the same set of problems:

- Hardcoded state/LGA arrays copied between projects with inconsistent spelling
- No coordinates when map features land on the roadmap
- No NIPOST postal codes for KYC and courier integrations
- Google Maps bills draining the budget before the product reaches scale
- No structured geopolitical zone grouping for analytics and reporting

This API solves all of them once, correctly, and shares the solution.

---

## Stack

- **Laravel 12**
- **MySQL** (or SQLite for local dev)
- **Nominatim** (OpenStreetMap) — geocoding and address search, cached 24h
- **OSRM** (Open Source Routing Machine) — road routing and polylines, cached 30min
- All external calls have local DB fallbacks — the API never returns a 500 if they go down

---

## Data Coverage

| Data | Coverage |
|------|----------|
| States | All 36 + FCT (37 total) |
| LGAs | 764 across all states |
| Coordinates (States) | ✅ All — centroid lat/lng |
| Coordinates (LGAs) | ✅ All — centroid of headquarters town |
| Postal Codes | ✅ All LGAs — NIPOST 6-digit format |
| Geopolitical Zones | ✅ All 6 — NC, NE, NW, SE, SS, SW |
| ISO Codes | ✅ ISO 3166-2:NG for all states |
| State Capitals | ✅ All |
| Global Countries | ✅ 250 with ISO2/ISO3, phone codes, currency, capital, timezone, translations, emoji |
| Global States/Provinces | ✅ 5,000+ across all countries |

**Data sources:**
- State/LGA names: Nigerian Federal Government official classification
- Coordinates: GeoNames + OpenStreetMap centroids
- Postal codes: NIPOST official 6-digit format
- ISO codes: ISO 3166-2:NG
- Geopolitical zones: Federal Government standard classification
- Global countries/states: [Countries States Cities Database](https://github.com/dr5hn/countries-states-cities-database) — ODbL v1.0, attribution required ([details](./docs/data.md))

---

## NPM package (local/offline)

If you just need the dataset + lookups inside a JS/TS app (no HTTP, no API key), use the npm package in this repo:

```bash
npm install @uselodger/nigeria-locations
```

```js
import {
  getStates, getState, getLgas, searchLgas, nearby,
  getCountries, getCountry, getCountryStates, getCountryState,
} from '@uselodger/nigeria-locations';

getState('lagos');                         // slug, name, or ISO code
getLgas({ state: 'Lagos' });
searchLgas('ikeja');
nearby({ lat: 6.45, lng: 3.39, radiusKm: 30 });

getCountry('NG');                          // ISO2, ISO3, numeric code, or name
getCountryStates('NG');                    // global states/provinces for Nigeria
getCountryState('NG', 'abia');
```

**Complete package reference:** [npm package page](https://www.npmjs.com/package/@uselodger/nigeria-locations) ·
[README in repo](./packages/nigeria-locations/README.md)

**Additional guides:** [usage guide](https://jdd-webmaster.github.io/geo-location/npm/) ·
[NPM publishing instructions](https://jdd-webmaster.github.io/geo-location/deployment/)

Subpath imports are available: `@uselodger/nigeria-locations/states`, `/lgas`, `/countries`, `/country-states`.

For the hosted API reference, use [the live endpoint list](https://nigeria.jamiuadewaleyusuf.com/#endpoints). For extended docs, data licensing, and deployment notes, see [the documentation site](https://jdd-webmaster.github.io/geo-location/).

## Setup (API)

```bash
# 1. Clone
git clone https://github.com/JDD-Webmaster/geo-location.git
cd geo-location

# 2. Install dependencies
composer install --no-dev --optimize-autoloader

# 3. Configure environment
cp .env.example .env

# Edit .env:
# DB_CONNECTION=mysql
# DB_DATABASE=nigeria_locations
# DB_USERNAME=your_user
# DB_PASSWORD=your_password
# APP_URL=https://your-domain.com
# CACHE_DRIVER=file   # or redis

# 4. Generate key
php artisan key:generate

# 5. Run migrations
php artisan migrate

# 6. Seed all data (~15-30 seconds)
php artisan db:seed

# 7. Verify
php artisan tinker --execute="echo 'States: '.App\Models\State::count().' | LGAs: '.App\Models\Lga::count().' | Countries: '.App\Models\Country::count().' | Country states: '.App\Models\CountryState::count();"
# Expected: States: 37 | LGAs: 764 | Countries: 250 | Country states: 5000+

# 8. Cache for production
php artisan config:cache && php artisan route:cache && php artisan view:cache

# 9. Start
php artisan serve
```

---

## API Reference

### Response Envelope

All endpoints return the same consistent structure:

```json
{
  "status": "success",
  "data": { },
  "meta": { "total": 37 }
}
```

Errors:
```json
{
  "status": "error",
  "message": "State not found"
}
```

**HTTP codes:** `200` Success · `404` Not found · `422` Validation error

**Slug resolution:** All `{slug}` parameters accept the slug (`lagos`), the state name (`Lagos`), a common alias (`Abuja`, `FCT`, `Akwa-Ibom`, `Cross-River`, `Federal Capital Territory`), or the ISO code (`NG-LA`). Case-insensitive.

---

### States

#### `GET /api/v1/states`

All 37 states + FCT with full geo data.

| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `geo_zone` | string | optional | Filter by zone: `NC` `NE` `NW` `SE` `SS` `SW` |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/states?geo_zone=SW"
```

```json
{
  "status": "success",
  "data": [
    {
      "id": 25,
      "name": "Lagos",
      "slug": "lagos",
      "capital": "Ikeja",
      "geo_zone": "SW",
      "geo_zone_full": "South West",
      "iso_code": "NG-LA",
      "country_code": "NG",
      "coordinates": { "lat": 6.5244, "lng": 3.3792 },
      "postal_prefix": "100",
      "lga_count": 20
    }
  ],
  "meta": { "total": 6 }
}
```

---

#### `GET /api/v1/states/{slug}`

Single state detail. Accepts slug, name, or ISO code.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/lagos
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/Lagos     # also works
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/NG-LA     # also works
```

---

#### `GET /api/v1/states/{slug}/lgas`

All LGAs for a state, ordered alphabetically. Includes state summary in `meta`.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/rivers/lgas
```

```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "name": "Port Harcourt",
      "slug": "port-harcourt",
      "state": "Rivers",
      "state_slug": "rivers",
      "country_code": "NG",
      "coordinates": { "lat": 4.8156, "lng": 7.0498 },
      "postal_code": "500001"
    }
  ],
  "meta": {
    "state": { "name": "Rivers", "capital": "Port Harcourt" },
    "total": 23
  }
}
```

---

#### `GET /api/v1/states/{slug}/bounds`

Geographic bounding box and center point for a state. Use to fly a map camera
to fit a full state on screen.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/states/lagos/bounds
```

```json
{
  "status": "success",
  "data": {
    "state": "Lagos",
    "south": 6.3934, "north": 6.7022,
    "west": 3.0982,  "east": 3.7297,
    "center": { "lat": 6.5244, "lng": 3.3792 },
    "source": "nominatim"
  }
}
```

---

### LGAs

#### `GET /api/v1/lgas`

All 764 LGAs in the current dataset.

| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `state` | string | optional | Filter by state slug or name |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/lgas?state=kano"
```

---

#### `GET /api/v1/lgas/search`

Fuzzy `LIKE` search on LGA name.

| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `q` | string | required | Search term, min 2 chars |
| `state` | string | optional | Scope to a single state |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/lgas/search?q=aba&state=abia"
```

---

#### `GET /api/v1/lgas/{slug}/bounds`

Approximate bounding box (±0.3° around centroid) for an LGA. Purely local,
no external call.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/lgas/ikeja/bounds
```

---

#### `GET /api/v1/lgas/{slug}/nearby-lgas`

LGAs within a radius of a given LGA, sorted by distance. Convenience wrapper
around the Haversine query — no raw coordinates needed.

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| `radius` | float | optional | 50 | km, max 500 |
| `limit` | int | optional | 10 | max 50 |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/lgas/ikeja/nearby-lgas?radius=30&limit=5"
```

---

### Geopolitical Zones

#### `GET /api/v1/geo-zones`

All 6 geopolitical zones with their states grouped.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/geo-zones
```

```json
{
  "status": "success",
  "data": [
    {
      "zone": "NC",
      "zone_full": "North Central",
      "state_count": 7,
      "states": [ ]
    }
  ],
  "meta": { "total_zones": 6 }
}
```

---

#### `GET /api/v1/geo-zones/{zone}/states`

States in a specific zone. Accepts short form (`SW`) or full name (`South West`).

**Valid zones:** `NC` · `NE` · `NW` · `SE` · `SS` · `SW`

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/geo-zones/SW/states
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/geo-zones/South%20West/states
```

---

### Postal Codes

#### `GET /api/v1/postal-codes/lookup`

Reverse lookup: postal code → LGA + state. Tries exact LGA match first,
falls back to state-level prefix match (first 3 digits).

| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `code` | string | required | NIPOST postal code, 3–10 digits |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/postal-codes/lookup?code=100283"
```

```json
{
  "status": "success",
  "data": {
    "postal_code": "100283",
    "lga": {
      "name": "Agege",
      "state": "Lagos",
      "coordinates": { "lat": 6.6167, "lng": 3.3167 }
    },
    "state": { "name": "Lagos", "capital": "Ikeja" }
  }
}
```

---

### Proximity Search

#### `GET /api/v1/nearby`

Find nearby LGAs or states within a radius using the Haversine formula.
100% local DB query — no external API, no rate limit.

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| `lat` | float | required | — | Latitude |
| `lng` | float | required | — | Longitude |
| `radius` | float | optional | 100 | km, max 500 |
| `limit` | int | optional | 10 | max 50 |
| `type` | string | optional | `lga` | `lga` or `state` |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/nearby?lat=6.45&lng=3.39&radius=30&limit=5"
```

```json
{
  "status": "success",
  "data": [
    {
      "name": "Lagos Island",
      "state": "Lagos",
      "coordinates": { "lat": 6.4531, "lng": 3.3958 },
      "postal_code": "101221",
      "distance_km": 1.84
    }
  ],
  "meta": {
    "center": { "lat": 6.45, "lng": 3.39 },
    "radius_km": 30,
    "total": 5
  }
}
```

---

### Geocoding

#### `GET /api/v1/geocode/reverse`

lat/lng → full address + LGA + state. Calls Nominatim (OpenStreetMap), then
enriches with local DB. Cached 24h per coordinate. Falls back to nearest LGA
from local DB if Nominatim is unavailable.

| Param | Type | Required |
|-------|------|----------|
| `lat` | float | required |
| `lng` | float | required |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/reverse?lat=6.45&lng=3.39"
```

```json
{
  "status": "success",
  "data": {
    "full_address": "Allen Avenue, Ikeja, Lagos, Nigeria",
    "coordinates": { "lat": 6.45, "lng": 3.39 },
    "address_parts": {
      "road": "Allen Avenue",
      "suburb": "Ikeja",
      "city": "Lagos",
      "postcode": "100281"
    },
    "lga": { "name": "Ikeja", "postal_code": "100281" },
    "state": { "name": "Lagos", "geo_zone": "SW" },
    "source": "nominatim+local"
  }
}
```

**Replaces:** Google Geocoding API (reverse)

---

#### `GET /api/v1/geocode/search`

Text query → matching Nigerian addresses with coordinates. Use for autocomplete
fields and location pickers. Queries Nominatim constrained to Nigeria.
Cached 1h.

| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `q` | string | required | Min 3 chars |
| `limit` | int | optional | Max 10, default 8 |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/search?q=Victoria+Island+Lagos&limit=5"
```

**Replaces:** Google Places Autocomplete API

---

#### `POST /api/v1/geocode/batch`

Reverse geocode up to 20 coordinates in one request using the local DB only.
No Nominatim calls, no rate limit. Returns nearest LGA + state for each point.
Use for bulk GPS log processing and analytics pipelines.

```bash
curl -X POST https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/batch \
  -H "Content-Type: application/json" \
  -d '{
    "points": [
      { "lat": 6.45, "lng": 3.39 },
      { "lat": 9.07, "lng": 7.39 }
    ]
  }'
```

---

#### `GET /api/v1/geocode/validate`

Check if coordinates are valid and inside Nigeria. Returns nearest LGA
if inside the Nigerian bounding box.

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/geocode/validate?lat=6.45&lng=3.39"
```

```json
{
  "status": "success",
  "data": {
    "lat": 6.45, "lng": 3.39,
    "valid": true, "in_nigeria": true,
    "nearest_lga": { "name": "Ikeja", "state": "Lagos", "distance_km": 2.3 }
  }
}
```

---

### Routing & Distance

#### `GET /api/v1/route`

Road route between two coordinates. Returns distance (km), duration (minutes),
Leaflet-ready polyline, and turn-by-turn steps. Powered by OSRM. Cached 30min.
Falls back to Haversine straight-line if OSRM is unavailable.

| Param | Type | Required | Default | Description |
|-------|------|----------|---------|-------------|
| `from_lat` | float | required | — | Origin latitude |
| `from_lng` | float | required | — | Origin longitude |
| `to_lat` | float | required | — | Destination latitude |
| `to_lng` | float | required | — | Destination longitude |
| `profile` | string | optional | `driving` | `driving` · `walking` · `cycling` |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/route?from_lat=6.45&from_lng=3.39&to_lat=9.07&to_lng=7.39"
```

```json
{
  "status": "success",
  "data": {
    "distance_km": 487.3,
    "duration_minutes": 365,
    "duration_text": "6 hr 5 mins",
    "profile": "driving",
    "polyline": [[6.45, 3.39], [6.48, 3.41]],
    "steps": [
      {
        "instruction": "turn right",
        "name": "Allen Avenue",
        "distance_km": 0.8,
        "duration_min": 3
      }
    ],
    "source": "osrm"
  }
}
```

**Replaces:** Google Directions API (without real-time traffic)

---

#### `GET /api/v1/route/lgas`

Same as `/route` but accepts LGA slugs instead of raw coordinates.
Looks up centroid coordinates from the local DB.

| Param | Type | Required | Description |
|-------|------|----------|-------------|
| `from` | string | required | Origin LGA slug |
| `to` | string | required | Destination LGA slug |
| `profile` | string | optional | `driving` · `walking` · `cycling` |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/route/lgas?from=ikeja&to=lekki&profile=driving"
```

---

#### `GET /api/v1/distance`

Straight-line (Haversine) distance between two coordinates. No external API call.
Instant response. Includes rough duration estimate at 40km/h average.

| Param | Type | Required |
|-------|------|----------|
| `from_lat` · `from_lng` | float | required |
| `to_lat` · `to_lng` | float | required |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/distance?from_lat=6.45&from_lng=3.39&to_lat=9.07&to_lng=7.39"
```

```json
{
  "status": "success",
  "data": {
    "distance_km": 418.2,
    "duration_minutes": 627,
    "duration_text": "10 hr 27 mins",
    "note": "Straight-line estimate. Road distance will be longer.",
    "source": "haversine"
  }
}
```

---

#### `POST /api/v1/distance/matrix`

Straight-line distances between multiple origins and destinations. Returns all
pairs sorted by distance. Max 10 × 10 = 100 pairs per request.

Use for nearest-warehouse, nearest-agent, and multi-stop logistics planning.

```bash
curl -X POST https://nigeria.jamiuadewaleyusuf.com/api/v1/distance/matrix \
  -H "Content-Type: application/json" \
  -d '{
    "origins": [
      { "lat": 6.45, "lng": 3.39, "label": "Warehouse Lagos" }
    ],
    "destinations": [
      { "lat": 9.07, "lng": 7.39, "label": "Customer Abuja" },
      { "lat": 4.81, "lng": 7.04, "label": "Customer PH" }
    ]
  }'
```

---

## Complete Endpoint List

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/meta` | Machine-readable capability, coverage, dataset & discovery manifest |
| GET | `/search` | Unified alias-aware fuzzy search (`q`, `type`, `limit`) |
| GET | `/countries` | All 250 countries (filters: `region`, `subregion`, `q`, `limit`) |
| GET | `/countries/{code}` | Country by ISO2, ISO3, numeric code, or name |
| GET | `/countries/{code}/states` | Global states/provinces for a country |
| GET | `/countries/{code}/states/{state}` | Single global state/province by code or name |
| GET | `/states` | All states (optional `?geo_zone=`) |
| GET | `/states/{slug}` | Single state |
| GET | `/states/{slug}/lgas` | LGAs for a state |
| GET | `/states/{slug}/bounds` | State bounding box + center |
| GET | `/lgas` | All LGAs (optional `?state=`) |
| GET | `/lgas/search` | Fuzzy LGA name search |
| GET | `/lgas/{slug}/bounds` | LGA bounding box + center |
| GET | `/lgas/{slug}/nearby-lgas` | Surrounding LGAs by distance |
| GET | `/geo-zones` | All 6 geopolitical zones |
| GET | `/geo-zones/{zone}/states` | States in a zone |
| GET | `/postal-codes/lookup` | Postal code → LGA + state |
| GET | `/nearby` | LGAs/states within radius (Haversine) |
| GET | `/geocode/reverse` | lat/lng → address + LGA + state |
| GET | `/geocode/search` | Text → Nigerian addresses (autocomplete) |
| POST | `/geocode/batch` | Bulk reverse geocode up to 20 coords |
| GET | `/geocode/validate` | Check if coords are inside Nigeria |
| GET | `/route` | Road route — polyline, distance, duration, steps |
| GET | `/route/lgas` | Route between two LGAs by slug |
| GET | `/distance` | Straight-line Haversine distance |
| POST | `/distance/matrix` | Many origins × many destinations |

---

## Free Alternatives to Google Maps

This API, combined with free tools, covers the full Google Maps feature set
for most Nigerian products:

| Google API | Free replacement |
|------------|-----------------|
| Maps JavaScript API | Leaflet.js + OpenStreetMap tiles |
| Places Autocomplete | This API `/geocode/search` |
| Geocoding API (reverse) | This API `/geocode/reverse` |
| Directions API | This API `/route` via OSRM |
| Distance Matrix API | This API `/distance/matrix` |
| Maps Embed API | Leaflet.js embed |

**What has no free equivalent:** Real-time traffic data, Street View,
business/POI listings, consumer voice navigation.

---

## Caching Strategy

| Data | Cache Duration | Why |
|------|---------------|-----|
| States/LGAs list | 1 hour | Changes almost never |
| Reverse geocode | 24 hours | Addresses don't move |
| Forward search | 1 hour | Repeated queries are common |
| Route | 30 minutes | Roads don't change hourly |
| State bounds | 24 hours | Fixed geography |

Cache driver is set in `.env` — `file` for simple setups, `redis` for production.

---

## Fallback Chain

Every external dependency has a local fallback:

```
Nominatim unavailable?
  → Return nearest LGA from local DB, labelled source: "local-fallback"

OSRM unavailable?
  → Return straight-line Haversine estimate, labelled source: "haversine"

Both unavailable?
  → All 12 original endpoints (states, LGAs, zones, postal, nearby, bounds)
    work perfectly — they are 100% local DB queries
```

---

## Integration Examples

### JavaScript

```js
const BASE = 'https://nigeria.jamiuadewaleyusuf.com/api/v1';

const states  = await fetch(`${BASE}/states`).then(r => r.json());
const lgas    = await fetch(`${BASE}/states/lagos/lgas`).then(r => r.json());
const geo     = await fetch(`${BASE}/geocode/reverse?lat=6.45&lng=3.39`).then(r => r.json());
const route   = await fetch(`${BASE}/route?from_lat=6.45&from_lng=3.39&to_lat=9.07&to_lng=7.39`).then(r => r.json());
const nearby  = await fetch(`${BASE}/nearby?lat=6.45&lng=3.39&radius=50`).then(r => r.json());
```

### PHP / Laravel

```php
use Illuminate\Support\Facades\Http;

$base = 'https://nigeria.jamiuadewaleyusuf.com/api/v1';

$states = Http::get("{$base}/states")->json('data');
$lgas   = Http::get("{$base}/states/lagos/lgas")->json('data');
$geo    = Http::get("{$base}/geocode/reverse", ['lat' => 6.45, 'lng' => 3.39])->json('data');
$route  = Http::get("{$base}/route", [
    'from_lat' => 6.45, 'from_lng' => 3.39,
    'to_lat'   => 9.07, 'to_lng'   => 7.39,
])->json('data');
```

### Python

```python
import requests

BASE = 'https://nigeria.jamiuadewaleyusuf.com/api/v1'

states = requests.get(f'{BASE}/states').json()['data']
lgas   = requests.get(f'{BASE}/states/lagos/lgas').json()['data']
geo    = requests.get(f'{BASE}/geocode/reverse', params={'lat': 6.45, 'lng': 3.39}).json()['data']
route  = requests.get(f'{BASE}/route', params={
    'from_lat': 6.45, 'from_lng': 3.39, 'to_lat': 9.07, 'to_lng': 7.39
}).json()['data']
```

### Flutter / Dart

```dart
import 'dart:convert';
import 'package:http/http.dart' as http;

const _base = 'https://nigeria.jamiuadewaleyusuf.com/api/v1';

Future<List> getStates() async =>
    jsonDecode((await http.get(Uri.parse('$_base/states'))).body)['data'];

Future<List> getLgas(String state) async =>
    jsonDecode((await http.get(Uri.parse('$_base/states/$state/lgas'))).body)['data'];

Future<Map> reverseGeocode(double lat, double lng) async {
  final uri = Uri.parse('$_base/geocode/reverse')
      .replace(queryParameters: {'lat': '$lat', 'lng': '$lng'});
  return jsonDecode((await http.get(uri)).body)['data'];
}
```

---

## Self-Hosting

### Self-host Nominatim (for high-volume geocoding)

```bash
# Nigeria OSM data ~120MB, import takes ~2 hours on a 4-core VPS
docker run -it \
  -e PBF_URL=https://download.geofabrik.de/africa/nigeria-latest.osm.pbf \
  -e REPLICATION_URL=https://download.geofabrik.de/africa/nigeria-updates/ \
  -p 8080:8080 \
  mediagis/nominatim:4.4

# Then in GeoService.php:
private string $nominatimBase = 'http://localhost:8080';
```

### Self-host OSRM (for unlimited routing)

```bash
# Processing takes ~30 minutes. After that: unlimited free routing.
wget https://download.geofabrik.de/africa/nigeria-latest.osm.pbf

docker run -t -v $(pwd):/data osrm/osrm-backend osrm-extract -p /opt/car.lua /data/nigeria-latest.osm.pbf
docker run -t -v $(pwd):/data osrm/osrm-backend osrm-partition /data/nigeria-latest.osrm
docker run -t -v $(pwd):/data osrm/osrm-backend osrm-customize /data/nigeria-latest.osrm

docker run -t -i -p 5000:5000 -v $(pwd):/data osrm/osrm-backend \
  osrm-routed --algorithm mld /data/nigeria-latest.osrm

# Then in GeoService.php:
private string $osrmBase = 'http://localhost:5000';
```

---

## Deployment (Contabo VPS / Nginx)

```bash
# Clone and setup
cd /var/www
git clone https://github.com/YOUR_USERNAME/nigeria-locations-api.git
cd nigeria-locations-api
composer install --no-dev --optimize-autoloader
cp .env.example .env
# Edit .env with your DB credentials and APP_URL
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan config:cache && php artisan route:cache && php artisan view:cache

# Permissions
chown -R www-data:www-data /var/www/nigeria-locations-api
chmod -R 775 storage bootstrap/cache

# SSL
certbot --nginx -d nigeria.jamiuadewaleyusuf.com
```

---

## License

Code is MIT — free for personal and commercial use. Bundled geographic data has separate licenses: the Nigeria dataset sources are listed above, and the global country/state dataset is ODbL v1.0 with attribution to the [Countries States Cities Database](https://github.com/dr5hn/countries-states-cities-database). See [data attribution](./docs/data.md) and [third-party notices](./packages/nigeria-locations/THIRD_PARTY_NOTICES.md).

---

## Built by

**Jamiu Adewale Yusuf** · Lagos, Nigeria
[jamiuadewaleyusuf.com](https://jamiuadewaleyusuf.com)

Powered by [Nominatim](https://nominatim.org) ·
[OSRM](https://project-osrm.org) ·
[Leaflet.js](https://leafletjs.com) ·
[OpenStreetMap](https://openstreetmap.org)
