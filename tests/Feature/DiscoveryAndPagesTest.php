<?php

namespace Tests\Feature;

use Database\Seeders\CountrySeeder;
use Database\Seeders\CountryStateSeeder;
use Database\Seeders\LgaSeeder;
use Database\Seeders\StateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscoveryAndPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            StateSeeder::class,
            LgaSeeder::class,
            CountrySeeder::class,
            CountryStateSeeder::class,
        ]);
    }

    public function test_unified_search_handles_lgas_aliases_and_countries(): void
    {
        $this->getJson('/api/v1/search?q=agege')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.0.type', 'lga')
            ->assertJsonPath('data.0.name', 'Agege')
            ->assertJsonPath('data.0.postal_code', '100283');

        $this->getJson('/api/v1/search?q=akwa-ibom&type=state')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Akwa Ibom');

        $this->getJson('/api/v1/search?q=NG')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Nigeria');

        $this->getJson('/api/v1/search?q=x')->assertStatus(422);
    }

    public function test_state_aliases_work_on_existing_endpoints(): void
    {
        $this->getJson('/api/v1/states/Akwa-Ibom')
            ->assertOk()
            ->assertJsonPath('data.slug', 'akwa-ibom');

        $this->getJson('/api/v1/states/Abuja')
            ->assertOk()
            ->assertJsonPath('data.slug', 'fct');

        $this->getJson('/api/v1/states/NG-LA/lgas')
            ->assertOk()
            ->assertJsonPath('meta.total', 20);
    }

    public function test_meta_manifest_exposes_coverage_and_discovery_links(): void
    {
        $this->getJson('/api/v1/meta')
            ->assertOk()
            ->assertJsonPath('data.coverage.nigeria_states', 37)
            ->assertJsonPath('data.coverage.nigeria_lgas', \App\Models\Lga::count())
            ->assertJsonPath('data.coverage.global_countries', 250)
            ->assertJsonPath('data.machine_readable.openapi', url('/openapi.json'))
            ->assertJsonPath('data.machine_readable.llms_txt', url('/llms.txt'))
            ->assertJsonPath('data.machine_readable.mcp_manifest', url('/mcp.json'));
    }

    public function test_bulk_datasets_are_downloadable_and_filterable(): void
    {
        $this->get('/datasets/states.json')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', '*')
            ->assertJsonCount(37);

        $this->get('/datasets/lgas.csv?state=lagos')
            ->assertOk()
            ->assertSee('Agege')
            ->assertDontSee('Aba North');

        $this->get('/datasets/nigeria.json')
            ->assertOk()
            ->assertJsonStructure(['states', 'lgas']);

        $this->get('/datasets/country-states.ndjson')->assertOk();

        $this->get('/datasets/unknown.json')->assertNotFound();
    }

    public function test_seo_landing_pages_render_real_data_and_json_ld(): void
    {
        $this->get('/states')
            ->assertOk()
            ->assertSee('All 37 Nigerian States')
            ->assertSee('/states/lagos')
            ->assertSee('application/ld+json', false);

        $this->get('/states/lagos')
            ->assertOk()
            ->assertSee('Agege')
            ->assertSee('100283')
            ->assertSee('Lagos State — LGAs')
            ->assertSee('application/ld+json', false);

        $this->get('/states/not-a-state')->assertNotFound();

        $this->get('/datasets')
            ->assertOk()
            ->assertSee('/datasets/lgas.json');

        $this->get('/search?q=agege')
            ->assertOk()
            ->assertSee('Agege')
            ->assertSee('/api/v1/search?q=agege');
    }

    public function test_welcome_page_has_rich_json_ld_graph(): void
    {
        $response = $this->get('/')->assertOk();
        $html = $response->getContent();

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $this->assertNotEmpty($matches[1]);

        $graph = json_decode($matches[1], true);
        $this->assertSame('https://schema.org', $graph['@context']);
        $types = array_column($graph['@graph'], '@type');
        $this->assertContains('WebAPI', $types);
        $this->assertContains('Dataset', $types);
        $this->assertContains('SoftwareApplication', $types);
        $this->assertContains('FAQPage', $types);
    }

    public function test_discovery_files_are_served(): void
    {
        $this->get('/llms.txt')->assertOk()->assertSee('https://nigeria.jamiuadewaleyusuf.com/api/v1');
        $this->get('/llms-full.txt')->assertOk()->assertSee('@uselodger/nigeria-mcp');
        $this->get('/openapi.json')->assertOk()->assertJsonPath('openapi', '3.0.3');
        $this->get('/mcp.json')->assertOk()->assertJsonPath('transport', 'stdio');
        $this->get('/robots.txt')->assertOk()->assertSee('GPTBot')->assertSee('ClaudeBot');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/states/lagos');
    }
}
