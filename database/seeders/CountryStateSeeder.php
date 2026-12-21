<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\CountryState;
use Illuminate\Database\Seeder;

class CountryStateSeeder extends Seeder
{
    /**
     * Seed global states/provinces/regions from database/data/country-states.json.
     *
     * These are separate from the Nigeria-specific `states` table used by the
     * existing /states endpoints (which also power the LGA relationships).
     */
    public function run(): void
    {
        $path = database_path('data/country-states.json');

        if (!file_exists($path)) {
            $this->command->error("Country state data file not found: {$path}");
            return;
        }

        $states = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $knownCountries = Country::pluck('iso2', 'source_id')->all();
        $count = 0;
        $skipped = 0;

        foreach ($states as $item) {
            $country = $knownCountries[(int) $item['country_id']] ?? null;

            if (!$country) {
                $skipped++;
                continue;
            }

            CountryState::updateOrCreate(
                [
                    'country_code' => $item['country_code'],
                    'state_code' => $item['state_code'],
                ],
                [
                    'source_id' => $item['id'],
                    'name' => $item['name'],
                    'country_source_id' => $item['country_id'],
                    'country_name' => $item['country_name'],
                    'type' => $item['type'] ?? null,
                    'latitude' => $item['latitude'] !== '' && $item['latitude'] !== null ? (float) $item['latitude'] : null,
                    'longitude' => $item['longitude'] !== '' && $item['longitude'] !== null ? (float) $item['longitude'] : null,
                ]
            );
            $count++;
        }

        $this->command->info("Seeded {$count} country states.");
        if ($skipped > 0) {
            $this->command->warn("Skipped {$skipped} states with missing countries.");
        }
    }
}
