<?php

namespace Tests\Feature;

use App\Models\StaticPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaticPageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_presentation_uses_defaults_then_edited_content(): void
    {
        $this->get(route('presentation'))->assertOk()->assertSee('Vision et mission');

        StaticPage::syncFromConfig();
        StaticPage::where('slug', 'presentation')->update(['content' => [
            'band_title' => 'Titre modifié en admin',
            'values' => [['name' => 'Rigueur', 'text' => 'Texte édité']],
        ]]);

        $this->get(route('presentation'))
            ->assertOk()
            ->assertSee('Titre modifié en admin')
            ->assertSee('Rigueur')
            ->assertDontSee('Responsabilité sociale');
    }

    public function test_vision_mission_historique_render_and_are_editable(): void
    {
        foreach (['vision', 'mission', 'historique'] as $slug) {
            $this->get(route($slug))->assertOk();
        }

        StaticPage::syncFromConfig();
        StaticPage::where('slug', 'vision')->update(['content' => ['vision_statement' => 'Vision éditée XYZ']]);
        StaticPage::where('slug', 'historique')->update(['content' => [
            'timeline' => [['date' => '1999', 'name' => 'Étape éditée', 'text' => '']],
        ]]);

        $this->get(route('vision'))->assertOk()->assertSee('Vision éditée XYZ');
        $this->get(route('historique'))->assertOk()->assertSee('Étape éditée');
    }

    public function test_gouvernance_renders_organigramme_and_is_editable(): void
    {
        $this->get(route('gouvernance'))->assertOk()
            ->assertSee('Conseil scientifique ou Comité scientifique ?')
            ->assertSee('Unité éditoriale')
            ->assertSee('organigramme-creds.png');

        StaticPage::syncFromConfig();
        StaticPage::where('slug', 'gouvernance')->update(['content' => ['intro_title' => 'Titre gouvernance édité']]);

        $this->get(route('gouvernance'))->assertOk()->assertSee('Titre gouvernance édité');
    }

    public function test_ancrage_unikin_renders_and_is_editable(): void
    {
        $this->get(route('ancrage-unikin'))->assertOk()->assertSee('info@creds.cd')->assertSee('Lemba');

        StaticPage::syncFromConfig();
        StaticPage::where('slug', 'ancrage-unikin')->update(['content' => ['intro_title' => 'Ancrage édité XYZ']]);

        $this->get(route('ancrage-unikin'))->assertOk()->assertSee('Ancrage édité XYZ');
    }

    public function test_partner_pages_list_active_partners_of_their_category(): void
    {
        foreach (['universites', 'centres', 'institutions', 'ong', 'bailleurs', 'secteur-prive', 'reseaux'] as $slug) {
            $this->get(route($slug))->assertOk();
        }

        \App\Models\Partner::create(['name' => 'Université Test XYZ', 'category' => 'universites', 'partnership_type' => 'technique', 'logo' => 'partners/x.png', 'logo_authorized' => false]);
        \App\Models\Partner::create(['name' => 'ONG Test XYZ', 'category' => 'ong']);
        \App\Models\Partner::create(['name' => 'Masquée XYZ', 'category' => 'universites', 'is_active' => false]);

        $this->get(route('universites'))->assertOk()
            ->assertSee('Université Test XYZ')
            ->assertSee('Partenariat technique')
            ->assertDontSee('ONG Test XYZ')
            ->assertDontSee('Masquée XYZ')
            ->assertDontSee('partners/x.png');
    }

    public function test_equipe_lists_active_members_with_socials(): void
    {
        // Repartir d'une équipe vide : les migrations chargent les chercheurs du CREDS.
        \App\Models\TeamMember::query()->delete();

        $this->get(route('equipe'))->assertOk()->assertSee('Les membres seront publiés');

        \App\Models\TeamGroup::create(['name' => 'Groupe Perso', 'slug' => 'groupe_perso', 'description' => 'Desc perso']);
        \App\Models\TeamMember::create([
            'name' => 'Jeanne Test', 'group' => 'groupe_perso', 'role' => 'Directrice',
            'linkedin' => 'https://linkedin.com/in/jeanne-test',
        ]);
        \App\Models\TeamMember::create(['name' => 'Caché Membre', 'group' => 'chercheur', 'is_active' => false]);

        $this->get(route('equipe'))
            ->assertOk()
            ->assertSee('Groupe Perso')
            ->assertSee('Desc perso')
            ->assertSee('Jeanne Test')
            ->assertSee('Directrice')
            ->assertSee('https://linkedin.com/in/jeanne-test')
            ->assertDontSee('Caché Membre');
    }
}
