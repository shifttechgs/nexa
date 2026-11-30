<?php

namespace Tests\Feature;

use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    public function test_unknown_page_returns_404_and_is_kept_out_of_search(): void
    {
        $this->get('/totally/random/thing')
            ->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('This page didn&rsquo;t make it to site.', false)
            ->assertSee('/totally/random/thing')
            ->assertDontSee('Were you looking for');
    }

    public function test_mistyped_address_suggests_the_closest_page(): void
    {
        $this->get('/products/hydrolic-hoses')->assertNotFound()->assertSee('Hydraulic Hoses &amp; Fittings', false);
        $this->get('/products/cone-liners')->assertNotFound()->assertSee('Cone Crusher Liners');
        $this->get('/regions/zimbabwee')->assertNotFound()->assertSee('Were you looking for this region?');
        $this->get('/contact-us')->assertNotFound()->assertSee('Contact and quotes');
    }
}
