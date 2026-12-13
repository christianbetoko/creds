<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\Project;
use App\Models\StaticPage;
use App\Models\TeamMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Contenus issus du document SGR du CREDS (10/08/2026). */
class SgrContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_researchers_are_loaded_and_listed(): void
    {
        $this->assertSame(12, TeamMember::where('group', 'chercheur')->count());

        $this->get(route('navigation.chercheurs'))->assertOk()
            ->assertSee('BOWOSO ELENGA')
            ->assertSee('Chef de Travaux')
            ->assertSee('ILENDA NGYANGISA Tryphon');
    }

    public function test_programs_show_objective_themes_and_results(): void
    {
        $program = Program::where('number', 2)->firstOrFail();

        $this->assertStringContainsString('insalubrité urbaine', $program->objective);

        $this->get(route('programs.show', $program->slug))->assertOk()
            ->assertSee('Objectif général')
            ->assertSee('Thématiques prioritaires')
            ->assertSee('Décharges sauvages')
            ->assertSee('Plans d’assainissement communautaires', false);
    }

    public function test_action_programme_page_lists_axes_plan_and_indicators(): void
    {
        $this->get(route('programme-action'))->assertOk()
            ->assertSee('Cinq axes stratégiques')
            ->assertSee('Valorisation scientifique et mobilisation des ressources')
            ->assertSee('Plan d’action opérationnel 2026', false)
            ->assertSee('Indicateurs institutionnels');

        $this->get(route('vision'))->assertSee(route('programme-action'), false);
    }

    public function test_demo_projects_are_replaced_by_creds_projects(): void
    {
        $this->assertSame(0, Project::where('slug', 'like', 'demo-%')->count());
        $this->assertTrue(Project::where('slug', 'habiter-kinshasa-autrement')->exists());
    }

    public function test_full_objectives_and_pertinence_are_displayed(): void
    {
        $this->get(route('mission'))->assertOk()
            ->assertSee('Objectifs liés à la recherche')
            ->assertSee('certificat carbone');

        $this->get(route('pertinence-rdc'))->assertOk()
            ->assertSee('La valorisation du patrimoine écologique de la RDC')
            ->assertSee('générations présentes et futures');
    }

    public function test_refresh_migration_drops_old_defaults_but_keeps_custom_texts(): void
    {
        $migration = require database_path('migrations/2026_12_20_140000_refresh_sgr_static_texts.php');
        $old = (fn () => $this->oldDefaults())->call($migration);

        StaticPage::syncFromConfig();
        StaticPage::where('slug', 'mission')->update(['content' => ['objectives' => $old['mission']['objectives'], 'title' => 'Mission']]);
        StaticPage::where('slug', 'pertinence-rdc')->update(['content' => ['points' => [['icon' => 'ri-star-line', 'name' => 'Texte maison', 'text' => 'Rédigé par l’équipe']]]]);

        $migration->up();

        $mission = StaticPage::where('slug', 'mission')->first()->content;
        $this->assertArrayNotHasKey('objectives', $mission);
        $this->assertSame('Mission', $mission['title']);
        $this->assertSame('Texte maison', StaticPage::where('slug', 'pertinence-rdc')->first()->content['points'][0]['name']);
    }
}
