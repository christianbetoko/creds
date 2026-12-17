<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.debug' => false]);
    }

    public function test_unknown_page_shows_branded_404_with_search(): void
    {
        $this->get('/page-qui-nexiste-pas')->assertNotFound()
            ->assertSee('Page introuvable')
            ->assertSee('name="q" value="page qui nexiste pas"', false)
            ->assertSee(route('plan-du-site'), false)
            ->assertSee('noindex', false);
    }

    public function test_404_follows_the_chosen_language(): void
    {
        $this->withSession(['locale' => 'en'])->get('/nothing-here')->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('Useful pages');
    }

    public function test_server_and_other_errors_use_branded_pages(): void
    {
        Route::get('/_test/{code}', fn (int $code) => abort($code))->middleware('web');

        $this->get('/_test/500')->assertStatus(500)->assertSee('Un incident technique est survenu')->assertSee('Réessayer');
        $this->get('/_test/503')->assertStatus(503)->assertSee('Le site fait peau neuve');
        $this->get('/_test/403')->assertForbidden()->assertSee('Cet espace est réservé');
        $this->get('/_test/419')->assertStatus(419)->assertSee('Votre session a expiré');
        $this->get('/_test/429')->assertStatus(429)->assertSee('Un peu de patience');
        $this->get('/_test/410')->assertStatus(410)->assertSee('Erreur 410', false);
        $this->get('/_test/502')->assertStatus(502)->assertSee('momentanément indisponible');
    }
}
