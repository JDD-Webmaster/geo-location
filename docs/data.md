---
title: Data & attribution
description: Where the Nigeria Locations dataset comes from — states, LGAs, postal codes, coordinates, geo zones, and global country data, with licenses and attribution.
nav_order: 5
permalink: /data/
---

# Data coverage & attribution

This project includes two geographic datasets available through both the API and the npm package.

## 1. Nigeria-specific dataset

Available through:

- API: `/api/v1/states`, `/api/v1/lgas`, `/api/v1/geo-zones`, etc.
- npm: `getStates()`, `getState()`, `getLgas()`, `searchLgas()`, `lookupPostalCode()`, `nearby()`

| Data | Coverage |
|---|---:|
| States + FCT | 37 |
| LGAs | 764 |
| State coordinates | All |
| LGA coordinates | All |
| LGA postal codes | All (NIPOST 6-digit format) |
| Geopolitical zones | 6 |
| ISO codes | ISO 3166-2:NG |

Canonical sources in this repo:

- `database/seeders/StateSeeder.php`
- `database/seeders/LgaSeeder.php`

Documented upstream sources: Nigerian Federal Government classification, GeoNames/OpenStreetMap centroids, NIPOST postal-code format, ISO 3166-2:NG, and Federal Government geopolitical-zone classification.

## 2. Global countries and states/provinces

Available through:

- API: `/api/v1/countries`, `/api/v1/countries/{code}`, `/api/v1/countries/{code}/states`, `/api/v1/countries/{code}/states/{state}`
- npm: `getCountries()`, `getCountry()`, `getCountryStates()`, `getCountryState()`, `getCountriesByPhoneCode()`

| Data | Coverage |
|---|---:|
| Countries | 250 |
| States/provinces/regions | 5,000+ |
| ISO2 / ISO3 / numeric codes | All countries |
| Phone codes | All countries |
| Currency + currency name/symbol | All countries |
| Capital, native name, nationality, TLD | All countries |
| Timezones | Country-level IANA data |
| Translations | Multiple languages |
| Emoji + Unicode | All countries |

Canonical sources in this repo:

- `database/data/countries.json`
- `database/data/country-states.json`

### Attribution

```
Data by Countries States Cities Database
https://github.com/dr5hn/countries-states-cities-database | ODbL v1.0
```

- License: Open Database License v1.0 — [full text](/geo-location/data-attribution/ODbL-1.0.txt)
- Source credits and notices: [SOURCES.txt](/geo-location/data-attribution/SOURCES.txt)
- Unicode CLDR notice: [Unicode-3.0.txt](/geo-location/data-attribution/Unicode-3.0.txt)

Some records include data credited to GeoNames (CC BY 4.0), OpenStreetMap contributors (ODbL 1.0), Wikidata (CC0), and official registers listed in `SOURCES.txt`. Those notices are shipped with the npm package and included in this docs directory.

## License summary

| Material | License |
|---|---|
| Laravel API code | MIT |
| npm package code | MIT |
| Nigeria dataset | Project documentation sources listed above |
| Global country/state dataset | ODbL v1.0 + source notices |

The npm package declares `"license": "MIT AND ODbL-1.0"` and includes `THIRD_PARTY_NOTICES.md`.

## Data caveats

- Coordinates are centroids, not exact polygon boundaries.
- Postal codes are NIPOST-format LGA codes; treat state-prefix fallback matches as lower-confidence.
- Country/state names and codes can change. Verify critical KYC/legal flows against official sources.
- The upstream global dataset is community-maintained and may lag geopolitical changes.

## Updating the data

### Nigeria seeders

Edit the PHP seeders, then:

```bash
php artisan db:seed --class=StateSeeder --force
php artisan db:seed --class=LgaSeeder --force

cd packages/nigeria-locations
npm run build:data
npm test
```

### Global country/state data

Replace `database/data/countries.json` / `country-states.json` from a verified upstream release, then:

```bash
php artisan db:seed --class=CountrySeeder --force
php artisan db:seed --class=CountryStateSeeder --force

cd packages/nigeria-locations
npm run build:data
npm test
```

The API seeders and npm data generator both read the same canonical files, so both stay in sync.

## Reporting data issues

Open an issue with:

- dataset (Nigeria or global)
- identifier (slug/ISO/state code)
- current value
- expected value
- source link if available

<https://github.com/JDD-Webmaster/geo-location/issues>
