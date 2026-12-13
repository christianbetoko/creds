<?php

namespace Tests\Feature;

use App\Models\Opportunity;
use App\Models\OpportunityType;
use App\Models\Publication;
use App\Models\PublicationType;
use App\Models\StaticPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationsOpportunitiesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        StaticPage::syncFromConfig();
    }

    public function test_all_pages_render(): void
    {
        foreach (['articles', 'ouvrages', 'revue', 'actes', 'rapports', 'working-papers', 'policy-briefs'] as $s) {
            $this->get(route("navigation.$s"))->assertOk();
        }
        foreach (['bourses', 'stages', 'fellowships', 'appels-projets', 'appels-communications', 'carrieres'] as $s) {
            $this->get(route("navigation.$s"))->assertOk();
        }
        $this->get(route('navigation.revue'))->assertSee('Soumettre un article')->assertSee('Comité éditorial');
    }

    public function test_publications_filtered_by_type_and_published(): void
    {
        $art = PublicationType::where('slug', 'articles')->first();
        $ouv = PublicationType::where('slug', 'ouvrages')->first();
        Publication::create(['publication_type_id' => $art->id, 'title' => 'Article visible', 'year' => 2026, 'authors' => 'A. Auteur', 'is_published' => true]);
        Publication::create(['publication_type_id' => $art->id, 'title' => 'Article brouillon', 'is_published' => false]);
        Publication::create(['publication_type_id' => $ouv->id, 'title' => 'Ouvrage visible', 'is_published' => true]);

        $this->get(route('navigation.articles'))->assertSee('Article visible')->assertDontSee('Article brouillon')->assertDontSee('Ouvrage visible');
        $this->get(route('navigation.articles', ['q' => 'Auteur']))->assertSee('Article visible');
        $this->get(route('navigation.articles', ['q' => 'zzz']))->assertDontSee('Article visible');
    }

    public function test_custom_type_on_a_page_and_detail_with_og(): void
    {
        $t = PublicationType::create(['slug' => 'guides', 'name' => 'Guide test', 'page' => 'rapports']);
        $p = Publication::create(['publication_type_id' => $t->id, 'title' => 'Mon guide', 'abstract' => 'Un résumé', 'doi' => '10.1/x', 'is_published' => true]);

        $this->get(route('navigation.rapports'))->assertSee('Mon guide');
        $this->get(route('publications.show', $p->slug))->assertOk()
            ->assertSee('og:title', false)->assertSee('Un résumé')->assertSee('https://doi.org/10.1/x', false);
        $this->get(route('publications.show', 'inconnu'))->assertNotFound();
    }

    public function test_publication_download_counts(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('publications/a.pdf', '%PDF-1.4');
        $t = PublicationType::first();
        $p = Publication::create(['publication_type_id' => $t->id, 'title' => 'Pdf', 'file' => 'publications/a.pdf', 'is_published' => true]);

        $this->get(route('publications.read', $p))->assertOk();
        $this->assertSame(0, $p->fresh()->downloads);
        $this->get(route('publications.download', $p))->assertOk();
        $this->assertSame(1, $p->fresh()->downloads);
    }

    public function test_opportunities_open_closed_and_detail(): void
    {
        $t = OpportunityType::where('slug', 'bourses')->first();
        $open = Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'Bourse ouverte', 'deadline' => now()->addMonth(), 'apply_url' => 'https://example.org', 'is_published' => true]);
        Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'Bourse passée', 'deadline' => now()->subMonth(), 'is_published' => true]);
        Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'Bourse cachée', 'is_published' => false]);

        $this->get(route('navigation.bourses'))->assertSee('Bourse ouverte')->assertSee('Bourse passée')->assertSee('Clôturé')->assertDontSee('Bourse cachée');
        $this->get(route('navigation.stages'))->assertDontSee('Bourse ouverte');
        $this->get(route('opportunities.show', $open->slug))->assertOk()->assertSee('og:title', false)->assertSee('Postuler');
    }

    public function test_visitor_can_apply_with_cv(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $t = OpportunityType::where('slug', 'carrieres')->first();
        $o = Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'Poste test', 'deadline' => now()->addWeek(), 'is_published' => true]);

        $cv = \Illuminate\Http\UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        \Livewire\Livewire::test(\App\Livewire\OpportunityApplicationForm::class, ['opportunity' => $o])
            ->set('name', 'Jean Test')->set('email', 'jean@example.org')->set('cv', $cv)
            ->call('submit')->assertHasNoErrors()->assertSet('submitted', true);

        $app = \App\Models\OpportunityApplication::first();
        $this->assertSame('Jean Test', $app->name);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($app->cv_path);

        \Livewire\Livewire::test(\App\Livewire\OpportunityApplicationForm::class, ['opportunity' => $o])
            ->set('name', 'Jean')->set('email', 'jean@example.org')
            ->set('cv', \Illuminate\Http\UploadedFile::fake()->create('cv2.pdf', 100, 'application/pdf'))
            ->call('submit')->assertHasErrors('email');
        $this->assertSame(1, \App\Models\OpportunityApplication::count());
    }

    public function test_cv_required_and_closed_opportunity_refused(): void
    {
        $t = OpportunityType::where('slug', 'carrieres')->first();
        $closed = Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'Poste clos', 'deadline' => now()->subDay(), 'is_published' => true]);

        \Livewire\Livewire::test(\App\Livewire\OpportunityApplicationForm::class, ['opportunity' => $closed])
            ->set('name', 'X')->set('email', 'x@example.org')->call('submit')->assertHasErrors('cv');

        \Livewire\Livewire::test(\App\Livewire\OpportunityApplicationForm::class, ['opportunity' => $closed])
            ->set('name', 'X')->set('email', 'x@example.org')
            ->set('cv', \Illuminate\Http\UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'))
            ->call('submit')->assertHasErrors('email');
        $this->assertSame(0, \App\Models\OpportunityApplication::count());
    }

    public function test_application_sends_confirmation_and_team_notification(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        \Illuminate\Support\Facades\Storage::fake('local');
        \App\Models\Entreprise::unguarded(fn () => \App\Models\Entreprise::create(['email' => 'equipe@creds.test']));
        $t = OpportunityType::where('slug', 'carrieres')->first();
        $o = Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'Poste mail', 'is_published' => true]);

        \Livewire\Livewire::test(\App\Livewire\OpportunityApplicationForm::class, ['opportunity' => $o])
            ->set('name', 'Marie')->set('email', 'marie@example.org')
            ->set('cv', \Illuminate\Http\UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'))
            ->call('submit')->assertHasNoErrors();

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OpportunityApplicationMail::class, fn ($m) => $m->hasTo('marie@example.org') && ! $m->forTeam);
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\OpportunityApplicationMail::class, fn ($m) => $m->hasTo('equipe@creds.test') && $m->forTeam);
    }

    public function test_application_files_require_login(): void
    {
        $t = OpportunityType::where('slug', 'carrieres')->first();
        $o = Opportunity::create(['opportunity_type_id' => $t->id, 'title' => 'P', 'is_published' => true]);
        $a = \App\Models\OpportunityApplication::create(['opportunity_id' => $o->id, 'name' => 'A', 'email' => 'a@a.org', 'cv_path' => 'x.pdf']);

        $this->get(route('admin.opportunity-applications.file', [$a, 'cv']))->assertRedirect();
    }
}
