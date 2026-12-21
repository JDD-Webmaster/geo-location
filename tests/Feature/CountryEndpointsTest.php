<?php

namespace Tests\Feature;

use Database\Seeders\CountrySeeder;
use Database\Seeders\CountryStateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CountrySeeder::class);
        $this->seed(CountryStateSeeder::class);
    }

    public function test_countries_can_be_listed_and_filtered(): void
    {
        $this->getJson('/api/v1/countries')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('meta.total', 250);

        $this->getJson('/api/v1/countries?region=Africa')
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->getJson('/api/v1/countries?q=Nigeria')
            ->assertOk()
            ->assertJsonPath('data.0.iso2', 'NG');
    }

    public function test_country_can_be_resolved_by_iso_code_and_name(): void
    {
        $this->getJson('/api/v1/countries/NG')
            ->assertOk()
            ->assertJsonPath('data.iso3', 'NGA');

        $this->getJson('/api/v1/countries/NGA')
            ->assertOk()
            ->assertJsonPath('data.iso2', 'NG');

        $this->getJson('/api/v1/countries/Nigeria')
            ->assertOk()
            ->assertJsonPath('data.phone_code', '234');

        $this->getJson('/api/v1/countries/XX')->assertNotFound();
    }

    public function test_country_states_can_be_listed_and_resolved(): void
    {
        $this->getJson('/api/v1/countries/NG/states')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('meta.total', 37)
            ->assertJsonPath('meta.country_code', 'NG');

        $this->getJson('/api/v1/countries/NG/states?state_code=AB')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Abia');

        $this->getJson('/api/v1/countries/NG/states/abia')
            ->assertOk()
            ->assertJsonPath('data.state_code', 'AB');

        $this->getJson('/api/v1/countries/NG/states/not-real')->assertNotFound();
    }
}
