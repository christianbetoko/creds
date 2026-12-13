<?php

namespace Tests\Feature;

use App\Models\Entreprise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeveloperCreditTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_shows_the_credit_by_default(): void
    {
        Entreprise::create(['name' => 'CREDS', 'email' => 'contact@creds.test']);

        $this->get('/')->assertOk()
            ->assertSee('class="cf-credit"', false)
            ->assertSee('https://www.christianbetoko.dev', false);
    }

    public function test_admin_can_hide_the_footer_credit_but_legal_page_keeps_it(): void
    {
        Entreprise::create(['name' => 'CREDS', 'email' => 'contact@creds.test', 'show_developer_credit' => false]);

        $this->get('/')->assertOk()->assertDontSee('class="cf-credit"', false);

        $this->get('/mentions-legales')->assertOk()
            ->assertSee('Conception et réalisation')
            ->assertSee('https://www.christianbetoko.dev', false);
    }

    public function test_pages_carry_the_hidden_signature(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<meta name="developer"', false)
            ->assertSee('humans.txt', false);
    }
}
