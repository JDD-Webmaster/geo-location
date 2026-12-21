---
title: Data attribution
nav_order: 6
permalink: /data-attribution/
---

# Data attribution

This project bundles data from several sources. The source licenses are included in this directory and in the npm package at `data-attribution/`.

## Nigeria states, LGAs, coordinates, postal codes

Generated from this repository's seeders:

- `database/seeders/StateSeeder.php`
- `database/seeders/LgaSeeder.php`

The seeder comments document the project's sources: Nigerian Federal Government classification, GeoNames/OpenStreetMap centroids, NIPOST postal-code format, ISO 3166-2:NG, and the Federal Government geopolitical-zone classification.

## Global countries and states/provinces

```
Data by Countries States Cities Database
https://github.com/dr5hn/countries-states-cities-database | ODbL v1.0
```

- License: [Open Database License v1.0](ODbL-1.0.txt)
- Source credits and notices: [SOURCES.txt](SOURCES.txt)
- Unicode CLDR notice: [Unicode-3.0.txt](Unicode-3.0.txt)

The upstream dataset includes records credited to GeoNames (CC BY 4.0), OpenStreetMap contributors (ODbL 1.0), Wikidata (CC0), and official registers listed in `SOURCES.txt`. Those notices must travel with copies of the data.

## Code vs data licenses

- Project code and npm package code: MIT.
- Bundled geographic data: ODbL v1.0 and the additional source notices above.

See the package `THIRD_PARTY_NOTICES.md` for the copy shipped with `@uselodger/nigeria-locations`.
