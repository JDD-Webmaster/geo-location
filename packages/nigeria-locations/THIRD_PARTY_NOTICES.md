# Third-party data notices

The geographic datasets bundled in this package come from multiple sources with their own licenses.

## Nigeria states, LGAs, coordinates, postal codes

- Source: this repository's Laravel seeders (`database/seeders/StateSeeder.php` and `database/seeders/LgaSeeder.php`).
- Data sources documented by the project: Nigerian Federal Government official classification, GeoNames/OpenStreetMap centroids, NIPOST postal-code format, ISO 3166-2:NG, and the Federal Government geopolitical-zone classification.

## Global countries and states/provinces

```
Data by Countries States Cities Database
https://github.com/dr5hn/countries-states-cities-database | ODbL v1.0
```

- License: Open Database License (ODbL v1.0).
- Full license text: `data-attribution/ODbL-1.0.txt`
- Source credits and notices: `data-attribution/SOURCES.txt`
- Unicode CLDR notice: `data-attribution/Unicode-3.0.txt`

Some records in the upstream dataset also carry names or points from GeoNames (CC BY 4.0), OpenStreetMap contributors (ODbL 1.0), Wikidata (CC0), and official registers listed in `data-attribution/SOURCES.txt`. Those notices are included with this package.

The code in this package is MIT licensed. The bundled data remains subject to its respective licenses above.
