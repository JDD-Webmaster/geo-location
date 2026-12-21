<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Seed the global country dataset from database/data/countries.json.
     *
     * Source: Countries States Cities Database (ODbL v1.0).
     * See docs/data-attribution/README.md for full attribution.
     */
    public function run(): void
    {
        $path = database_path('data/countries.json');

        if (!file_exists($path)) {
            $this->command->error("Country data file not found: {$path}");
            return;
        }

        $countries = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $count = 0;

        foreach ($countries as $item) {
            Country::updateOrCreate(
                ['iso2' => $item['iso2']],
                [
                    'source_id' => $item['id'],
                    'name' => $item['name'],
                    'iso3' => $item['iso3'] ?? null,
                    'numeric_code' => $item['numeric_code'] ?? null,
                    'phone_code' => $item['phone_code'] ?? null,
                    'capital' => $item['capital'] ?? null,
                    'currency' => $item['currency'] ?? null,
                    'currency_name' => $item['currency_name'] ?? null,
                    'currency_symbol' => $item['currency_symbol'] ?? null,
                    'tld' => $item['tld'] ?? null,
                    'native' => $item['native'] ?? null,
                    'region' => $item['region'] ?? null,
                    'region_id' => $item['region_id'] ?? null,
                    'subregion' => $item['subregion'] ?? null,
                    'subregion_id' => $item['subregion_id'] ?? null,
                    'nationality' => $item['nationality'] ?? null,
                    'timezones' => $item['timezones'] ?? [],
                    'translations' => $item['translations'] ?? [],
                    'latitude' => $item['latitude'] !== '' && $item['latitude'] !== null ? (float) $item['latitude'] : null,
                    'longitude' => $item['longitude'] !== '' && $item['longitude'] !== null ? (float) $item['longitude'] : null,
                    'emoji' => $item['emoji'] ?? null,
                    'emoji_u' => $item['emojiU'] ?? null,
                ]
            );
            $count++;
        }

        $this->command->info("Seeded {$count} countries.");
    }
}
