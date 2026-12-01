<?php

namespace Tests\Feature;

use App\Models\Service;
use Tests\TestCase;

class ServicesTest extends TestCase
{
    public function test_services_page_lists_every_service(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('Mining &amp; Industrial Supply', false)
            ->assertSee('id="fuel-energy"', false)
            ->assertSee("What's included", false)
            ->assertSee('Training');
    }

    public function test_header_and_home_link_to_each_service_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('services.show', 'fuel-energy').'"', false)
            ->assertSee('All services');
    }

    public function test_every_service_has_its_own_page(): void
    {
        foreach (Service::all() as $service) {
            $this->get('/services/'.$service->slug)
                ->assertOk()
                ->assertSee('<h1', false)
                ->assertSee(e($service->title).'.', false)
                ->assertSee("What's included", false)
                ->assertSee('"@type":"Service"', false)
                ->assertSee(route('contact', ['service' => $service->title]), false);
        }
    }

    public function test_service_page_shows_details_products_and_other_services(): void
    {
        $this->get('/services/mining-industrial-supply')
            ->assertOk()
            ->assertSee('Surface bulk emulsions, packaged emulsions, watergels and drygels')
            ->assertSee('From the catalogue')
            ->assertSee(route('regions.show', 'drc'), false)
            ->assertSee(route('services.show', 'training'), false);
    }

    public function test_service_without_products_skips_catalogue_section(): void
    {
        $this->get('/services/training')
            ->assertOk()
            ->assertSee('Mining consumables and equipment product training')
            ->assertDontSee('From the catalogue');
    }

    public function test_unknown_service_is_not_found(): void
    {
        $this->get('/services/underwater-basket-weaving')->assertNotFound();
    }

    public function test_sitemap_lists_service_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('services.show', 'equipment-logistics'), false);
    }

    public function test_quote_form_preselects_service_from_query(): void
    {
        $this->get('/contact?service='.urlencode('Fuel & Energy'))
            ->assertOk()
            ->assertSee('name="service_interest" :value="value" value="Fuel &amp; Energy"', false);
    }
}
