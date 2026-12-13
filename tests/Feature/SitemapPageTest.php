<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_page_lists_menu_pages_and_programs(): void
    {
        $this->get(route('plan-du-site'))->assertOk()
            ->assertSee('Plan du site')
            ->assertSee('Le CREDS')
            ->assertSee('Programme d’action 2026–2030', false)
            ->assertSee(route('navigation.chercheurs'), false)
            ->assertSee(route('mentions-legales'), false)
            ->assertSee('Programmes scientifiques');
    }

    public function test_footer_links_to_sitemap_page_and_xml_lists_it(): void
    {
        $this->get(route('home'))->assertSee(route('plan-du-site'), false);
        $this->get(route('sitemap'))->assertSee(route('plan-du-site'), false);
    }

    public function test_sitemap_page_is_translated(): void
    {
        $this->withSession(['locale' => 'en'])->get(route('plan-du-site'))->assertOk()
            ->assertSee('Site map')
            ->assertSee('Search for a page…');
    }
}
