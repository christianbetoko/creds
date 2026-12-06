<?php

namespace Tests\Feature;

use App\Livewire\Components\NavBar;
use App\Livewire\NavigationPage;
use App\Models\Entreprise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_navigation_pages_have_named_routes_and_render_their_content(): void
    {
        foreach (array_keys(config('navigation')) as $slug) {
            $route = Route::getRoutes()->getByName("navigation.{$slug}")
                ?? Route::getRoutes()->getByName($slug);

            $this->assertNotNull($route);
            $this->assertSame(url("/{$slug}"), route($route->getName()));
            $this->assertSame($slug, $route->defaults['slug']);
        }

        Livewire::test(NavigationPage::class, ['slug' => 'axes-recherche'])
            ->assertSee('Axes de recherche')
            ->assertSee('Programmes de recherche')
            ->assertSee('Chantier numérique en cours')
            ->assertSee('construction-site.svg');

        $this->assertFileExists(public_path('assets/images/construction-site.svg'));

        Entreprise::create([
            'name' => 'Laboratoire de test CREDS',
            'sigle' => 'CREDS',
            'address' => 'Campus universitaire',
            'phone' => '+243 000 000 000',
            'email' => 'contact@creds.test',
            'latitude' => '-4.325',
            'longitude' => '15.322',
        ]);

        $this->get(route('presentation'))
            ->assertSuccessful()
            ->assertSee('Laboratoire de test CREDS')
            ->assertSee('Campus universitaire')
            ->assertSee('contact@creds.test')
            ->assertSee('-4.325, 15.322');

        Livewire::test(NavBar::class)
            ->assertSee(route('presentation'))
            ->assertSee(route('navigation.axes-recherche'));
    }

    public function test_presentation_page_shows_a_fallback_when_enterprise_is_missing(): void
    {
        $this->get(route('presentation'))
            ->assertSuccessful()
            ->assertSee('CREDS')
            ->assertSee('Les informations de présentation ne sont pas encore renseignées.');
    }
}
