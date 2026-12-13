<?php

namespace Tests\Feature;

use App\Filament\Resources\Stats\Pages\ListStats;
use App\Models\Entry;
use App\Models\EntryType;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Stat;
use App\Models\TeamMember;
use App\Models\Training;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KeyFiguresTest extends TestCase
{
    use RefreshDatabase;

    private function figure(string $source): ?int
    {
        return Stat::where('source', $source)->firstOrFail()->value();
    }

    public function test_the_six_key_figures_are_computed_from_published_content(): void
    {
        $this->assertSame(['projects', 'publications', 'researchers', 'trained', 'partners', 'communities'],
            Stat::orderBy('sort_order')->pluck('source')->all());

        // Repartir de zéro : les migrations chargent les contenus réels du CREDS.
        TeamMember::query()->delete();
        Project::query()->delete();

        Project::create(['title' => 'Projet publié', 'slug' => 'projet-publie', 'is_published' => true]);
        Project::create(['title' => 'Projet brouillon', 'slug' => 'projet-brouillon', 'is_published' => false]);
        TeamMember::create(['name' => 'Chercheuse', 'slug' => 'chercheuse', 'group' => 'chercheur', 'is_active' => true]);
        TeamMember::create(['name' => 'Agent', 'slug' => 'agent', 'group' => 'personnel', 'is_active' => true]);
        Partner::create(['name' => 'Université partenaire', 'category' => 'universites', 'is_active' => true]);
        Training::create(['title' => 'Atelier SIG', 'slug' => 'atelier-sig', 'is_published' => true, 'trained_count' => 25]);
        Training::create(['title' => 'Atelier cartes', 'slug' => 'atelier-cartes', 'is_published' => true, 'trained_count' => 15]);
        Training::create(['title' => 'Atelier brouillon', 'slug' => 'atelier-brouillon', 'is_published' => false, 'trained_count' => 99]);
        $type = EntryType::query()->firstOrFail();
        Entry::create(['entry_type_id' => $type->id, 'title' => 'Appui aux quartiers', 'slug' => 'appui-quartiers', 'is_published' => true, 'communities_count' => 7]);

        $this->assertSame(1, $this->figure('projects'));
        $this->assertSame(1, $this->figure('researchers'));
        $this->assertSame(1, $this->figure('partners'));
        $this->assertSame(40, $this->figure('trained'));
        $this->assertSame(7, $this->figure('communities'));
        $this->assertSame(0, $this->figure('publications'));

        $this->get('/')
            ->assertOk()
            ->assertSee('data-count="40"', false)
            ->assertSee('Personnes formées')
            ->assertDontSee('data-count="0"', false);
    }

    public function test_manual_figures_are_only_shown_once_verified(): void
    {
        $stat = Stat::create(['title' => 'Villages sensibilisés', 'source' => 'manual', 'number' => 120, 'status' => true]);

        $this->assertNull($stat->value());
        $this->assertFalse(Stat::forHome()->contains('id', $stat->id));

        $stat->update(['verified_at' => now(), 'source_note' => 'Rapport annuel 2026']);
        $this->assertSame(120, $stat->fresh()->value());
        $this->assertTrue(Stat::forHome()->contains('id', $stat->id));

        // Changer le nombre annule la vérification.
        $stat->update(['number' => 300]);
        $this->assertNull($stat->fresh()->verified_at);
        $this->assertFalse(Stat::forHome()->contains('id', $stat->id));
    }

    public function test_admin_list_shows_where_each_figure_comes_from(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create());

        Livewire::test(ListStats::class)
            ->assertOk()
            ->assertSee('Calcul automatique')
            ->assertSee('Somme des « personnes effectivement formées »');
    }
}
