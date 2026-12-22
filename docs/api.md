---
title: API reference
description: Full reference for the Nigeria Locations API — all endpoints, parameters, and the JSON response envelope, no API key required.
nav_order: 3
permalink: /api/
---

# API reference

Base URL: <https://nigeria.jamiuadewaleyusuf.com/api/v1>

For local/offline JavaScript usage, see the [`@uselodger/nigeria-locations` npm package](https://www.npmjs.com/package/@uselodger/nigeria-locations); its README is the complete package reference.

Health check: `GET /states`

No API key is required. All endpoints return JSON, with open CORS and no rate limit headers to manage.

**Machine-readable specs:** [OpenAPI 3.0.3](https://nigeria.jamiuadewaleyusuf.com/openapi.json) · [llms.txt](https://nigeria.jamiuadewaleyusuf.com/llms.txt) · [llms-full.txt](https://nigeria.jamiuadewaleyusuf.com/llms-full.txt) · [MCP manifest](https://nigeria.jamiuadewaleyusuf.com/mcp.json) · [bulk datasets](https://nigeria.jamiuadewaleyusuf.com/datasets).

## Response envelope

Success:

```json
{
  "status": "success",
  "data": [],
  "meta": { "total": 0 }
}
```

Error:

```json
{
  "status": "error",
  "message": "State not found"
}
```

HTTP codes: `200` success, `404` not found, `422` validation error.

## Endpoint groups

| Group | Endpoints | Description |
|---|---|---|
| Discovery & search | `/meta`, `/search` | Capability manifest + unified alias-aware fuzzy search |
| Nigeria states | `/states`, `/states/{slug}`, `/states/{slug}/lgas`, `/states/{slug}/bounds` | Nigerian states, LGAs, map bounds |
| Nigeria LGAs | `/lgas`, `/lgas/search`, `/lgas/{slug}/bounds`, `/lgas/{slug}/nearby-lgas` | LGA lists, fuzzy search, bounds, proximity |
| Zones | `/geo-zones`, `/geo-zones/{zone}/states` | 6 geopolitical zones |
| Postal | `/postal-codes/lookup` | Postal code → LGA/state |
| Proximity | `/nearby` | Haversine nearby LGAs/states |
| Geocoding | `/geocode/reverse`, `/geocode/search`, `/geocode/batch`, `/geocode/validate` | Nominatim + local enrichment |
| Routing | `/route`, `/route/lgas` | OSRM road routing |
| Distance | `/distance`, `/distance/matrix` | Haversine distance + matrix |
| Global countries | `/countries`, `/countries/{code}`, `/countries/{code}/states`, `/countries/{code}/states/{state}` | 250 countries and 5,000+ states/provinces |

## Global countries

These endpoints were added for clients that need country metadata (ISO codes, phone codes, currency, timezone, translations) and states/provinces outside Nigeria.

> `/countries/{code}/states` returns the **global states/provinces** dataset. It is different from `/states`, which is Nigeria-specific and includes LGAs, geopolitical zones, and Nigeria bounds. For Nigeria, both exist: `/states` is the richer local dataset, `/countries/NG/states` is the global dataset with external `state_code` values.

### `GET /countries`

List all countries, optionally filtered.

| Param | Type | Description |
|---|---|---|
| `region` | string | e.g. `Africa`, `Asia` |
| `subregion` | string | e.g. `Western Africa` |
| `q` | string, min 2 | name, ISO2, ISO3, capital, currency, phone code |
| `limit` | int, 1–250 | default `250` |

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/countries"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/countries?region=Africa"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/countries?q=Nigeria"
```

Response item:

```json
{
  "id": 161,
  "name": "Nigeria",
  "iso2": "NG",
  "iso3": "NGA",
  "numeric_code": "566",
  "phone_code": "234",
  "capital": "Abuja",
  "currency": "NGN",
  "currency_name": "Nigerian naira",
  "currency_symbol": "₦",
  "tld": ".ng",
  "native": "Nigeria",
  "region": "Africa",
  "subregion": "Western Africa",
  "nationality": "Nigerian",
  "timezones": [
    {
      "zoneName": "Africa/Lagos",
      "gmtOffset": 3600,
      "gmtOffsetName": "UTC+01:00",
      "abbreviation": "WAT",
      "tzName": "West Africa Time"
    }
  ],
  "translations": { "fr": "Nigéria", "cn": "尼日利亚" },
  "coordinates": { "lat": 10.0, "lng": 8.0 },
  "emoji": "🇳🇬",
  "emojiU": "U+1F1F3 U+1F1EC"
}
```

### `GET /countries/{code}`

Resolve one country by ISO2, ISO3, numeric code, or name.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NGA
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/566
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/Nigeria
```

### `GET /countries/{code}/states`

List global states/provinces for a country.

| Param | Type | Description |
|---|---|---|
| `q` | string, min 2 | state name or code substring |
| `state_code` | string | exact state/province code |
| `limit` | int, 1–5000 | default `5000` |

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG/states
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG/states?state_code=AB"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG/states?q=Lagos"
```

Response item:

```json
{
  "id": 303,
  "name": "Abia",
  "state_code": "AB",
  "type": "state",
  "country": "Nigeria",
  "country_code": "NG",
  "coordinates": { "lat": 5.4527354, "lng": 7.5248414 }
}
```

### `GET /countries/{code}/states/{state}`

Resolve one state/province by code or name.

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG/states/AB
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG/states/abia
```

## Discovery & unified search

### `GET /meta`

Machine-readable manifest of coverage counts (37 states, 764 LGAs, 250 countries, 5,084 global states), endpoint list, dataset URLs, data sources, licenses, honest limitations, and AI/agent discovery links.

### `GET /search?q=agbado&type=all&limit=20`

Ranked fuzzy search across states, LGAs, countries, and global states/provinces. Normalizes hyphens, underscores, punctuation, and common aliases such as `Akwa-Ibom`, `Cross-River`, `FCT`, `Abuja`, and `Federal Capital Territory`. `type` can be `all`, `state`, `lga`, `country`, or `country_state`. Results carry `type`, `name`, `slug`, `code`, `parent`, `coordinates`, `postal_code`, `score`, and the full `item`.

```bash
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/search?q=agege"
curl "https://nigeria.jamiuadewaleyusuf.com/api/v1/search?q=akwa-ibom&type=state"
```

### Bulk dataset downloads

`https://nigeria.jamiuadewaleyusuf.com/datasets/{nigeria|states|lgas|countries|country-states}.{json|ndjson|csv}` (`nigeria` is JSON only). Filter with `?state=lagos` on `lgas` and `?geo_zone=SW` on `states`. Open CORS and `Cache-Control: public, max-age=3600`.

## Nigeria states

### `GET /states`

All 37 states + FCT. Optional `?geo_zone=SW` or `?geo_zone=South%20West`.

### `GET /states/{slug}`

Accepts slug, name, common alias (`Akwa-Ibom`, `Cross-River`, `Abuja`, `FCT`, `Federal Capital Territory`), or ISO code (`lagos`, `Lagos`, `NG-LA`), case-insensitively.

### `GET /states/{slug}/lgas`

All LGAs for a state, with state summary in `meta`.

### `GET /states/{slug}/bounds`

Bounding box and center point, Nominatim-backed with local fallback.

## Nigeria LGAs

### `GET /lgas`

All 764 LGAs. Optional `?state=kano`.

### `GET /lgas/search?q=aba&state=abia`

Fuzzy name search, minimum 2 characters.

### `GET /lgas/{slug}/bounds`

Approximate bounding box around LGA centroid (±0.3°).

### `GET /lgas/{slug}/nearby-lgas?radius=30&limit=5`

Nearby LGAs by Haversine distance.

## Geopolitical zones

### `GET /geo-zones`

All 6 zones with grouped states.

### `GET /geo-zones/{zone}/states`

Accepts `SW` or `South%20West`. Valid: `NC`, `NE`, `NW`, `SE`, `SS`, `SW`.

## Postal codes

### `GET /postal-codes/lookup?code=100283`

Exact LGA match first, then state-level 3-digit prefix fallback.

## Proximity

### `GET /nearby?lat=6.45&lng=3.39&radius=30&limit=5&type=lga`

`type` can be `lga` (default) or `state` (Nigeria state). Uses Haversine locally.

## Geocoding

### `GET /geocode/reverse?lat=6.45&lng=3.39`

Nominatim reverse geocode + local LGA/state enrichment. Cached 24h. Falls back to nearest LGA.

### `GET /geocode/search?q=Victoria+Island+Lagos&limit=5`

Forward/autocomplete search constrained to Nigeria. Cached 1h.

### `POST /geocode/batch`

Body:

```json
{
  "points": [
    { "lat": 6.45, "lng": 3.39 },
    { "lat": 9.07, "lng": 7.39 }
  ]
}
```

Maximum 20 points. Local DB only.

### `GET /geocode/validate?lat=6.45&lng=3.39`

Bounding-box validation + nearest LGA.

## Routing and distance

### `GET /route?from_lat=...&from_lng=...&to_lat=...&to_lng=...&profile=driving`

OSRM road route with polyline, distance, duration, and steps. Profiles: `driving`, `walking`, `cycling`. Falls back to straight-line if OSRM is unavailable.

### `GET /route/lgas?from=ikeja&to=lekki`

Same as `/route`, but accepts LGA slugs.

### `GET /distance?from_lat=...&from_lng=...&to_lat=...&to_lng=...`

Straight-line Haversine distance with 40 km/h duration estimate.

### `POST /distance/matrix`

Body:

```json
{
  "origins": [{ "lat": 6.45, "lng": 3.39, "label": "Warehouse Lagos" }],
  "destinations": [{ "lat": 9.07, "lng": 7.39, "label": "Customer Abuja" }]
}
```

Maximum 10×10 pairs.

## Caching and fallbacks

| Data | Cache |
|---|---:|
| Country/state lists | local DB queries |
| Nigeria states/LGAs | local DB queries |
| Reverse geocode | 24h |
| Forward geocode | 1h |
| Route | 30m |
| State bounds | 24h |

External dependency fallbacks:

- Nominatim unavailable → nearest LGA from local DB, `source: "local-fallback"`.
- OSRM unavailable → Haversine estimate, `source: "haversine"`.
- Both unavailable → all local endpoints still work.

## Data licenses

API code: MIT. Geographic data: see [Data & attribution](/geo-location/data/). The global country/state data requires attribution to the Countries States Cities Database under ODbL v1.0.
