<?php

namespace Tests\Feature;

use App\Models\CollaborationRequest;
use App\Models\Entreprise;
use App\Models\Entry;
use App\Models\EntryType;
use App\Models\Program;
use App\Models\Project;
use App\Models\StaticPage;
use App\Models\TeamMember;
use App\Models\Training;
use App\Models\TrainingRegistration;
use App\Models\TrainingType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ResearchTrainingImpactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        StaticPage::syncFromConfig();
    }

    public function test_all_pages_render(): void
    {
        $slugs = [
            'axes-recherche', 'programmes', 'projets', 'equipes-recherche', 'chercheurs', 'observatoires',
            'formations', 'certificats', 'mentorat', 'ateliers', 'seminaires', 'ecoles-terrain', 'webinaires',
            'etudes', 'audits', 'evaluation', 'appui-technique', 'sauvegardes', 'dechets', 'climat',
            'recherche-action', 'savoirs-endogenes', 'sensibilisation', 'politiques-publiques', 'histoires-impact',
        ];

        foreach ($slugs as $s) {
            $this->get(route("navigation.$s"))->assertOk();
        }

        $this->get(route('navigation.etudes'))->assertSee('Demander une expertise');
        $this->get(route('navigation.politiques-publiques'))->assertDontSee('id="formulaire"', false);
        $this->get(route('navigation.programmes'))->assertSee('programme');
    }

    public function test_programs_projects_and_researchers(): void
    {
        $program = Program::where('slug', 'programme-1')->firstOrFail();
        $project = Project::create(['program_id' => $program->id, 'title' => 'Projet visible', 'status' => 'ongoing', 'is_published' => true]);
        Project::create(['program_id' => $program->id, 'title' => 'Projet caché', 'status' => 'ongoing', 'is_published' => false]);
        TeamMember::create(['name' => 'Jeanne Chercheuse', 'group' => 'chercheur', 'is_active' => true]);
        TeamMember::create(['name' => 'Paul Directeur', 'group' => 'direction', 'is_active' => true]);

        $this->get(route('programs.show', $program->slug))->assertOk()->assertSee('Projet visible')->assertDontSee('Projet caché');
        $this->get(route('projects.show', $project->slug))->assertOk()->assertSee('Projet visible');
        $this->get(route('navigation.projets'))->assertSee('Projet visible')->assertDontSee('Projet caché');
        $this->get(route('navigation.chercheurs'))->assertSee('Jeanne Chercheuse')->assertDontSee('Paul Directeur');
        $this->get(route('projects.show', 'inconnu'))->assertNotFound();
    }

    public function test_trainings_listed_by_type_and_registration(): void
    {
        Mail::fake();
        Entreprise::unguarded(fn () => Entreprise::create(['email' => 'equipe@creds.test']));

        $type = TrainingType::where('slug', 'ateliers')->firstOrFail();
        $other = TrainingType::where('slug', 'webinaires')->firstOrFail();
        $training = Training::create([
            'training_type_id' => $type->id, 'title' => 'Atelier ouvert', 'start_date' => now()->addMonth(),
            'accepts_registrations' => true, 'seats' => 1, 'is_published' => true,
        ]);
        Training::create(['training_type_id' => $other->id, 'title' => 'Webinaire autre', 'start_date' => now()->addMonth(), 'is_published' => true]);

        $this->get(route('navigation.ateliers'))->assertSee('Atelier ouvert')->assertDontSee('Webinaire autre');
        $this->get(route('navigation.formations'))->assertSee('Atelier ouvert')->assertSee('Webinaire autre');
        $this->get(route('trainings.show', $training->slug))->assertOk()->assertSee('Je m’inscris');

        Livewire::test(\App\Livewire\TrainingRegistrationForm::class, ['training' => $training])
            ->set('name', 'Marie')->set('email', 'marie@example.com')
            ->call('submit')->assertHasNoErrors()->assertSet('submitted', true);

        $this->assertDatabaseHas('training_registrations', ['training_id' => $training->id, 'email' => 'marie@example.com', 'status' => 'pending']);
        Mail::assertSent(\App\Mail\SubmissionMail::class, 2);

        // Plus de place : les inscriptions sont closes.
        Livewire::test(\App\Livewire\TrainingRegistrationForm::class, ['training' => $training->fresh()])
            ->set('name', 'Luc')->set('email', 'luc@example.com')
            ->call('submit')->assertHasErrors('email');
        $this->assertSame(1, TrainingRegistration::count());
    }

    public function test_duplicate_and_bot_registrations_are_rejected(): void
    {
        Mail::fake();
        $training = Training::create([
            'training_type_id' => TrainingType::first()->id, 'title' => 'Session', 'start_date' => now()->addMonth(),
            'accepts_registrations' => true, 'is_published' => true,
        ]);

        Livewire::test(\App\Livewire\TrainingRegistrationForm::class, ['training' => $training])
            ->set('name', 'Bot')->set('email', 'bot@example.com')->set('website', 'http://spam')
            ->call('submit');
        $this->assertSame(0, TrainingRegistration::count());

        $form = fn () => Livewire::test(\App\Livewire\TrainingRegistrationForm::class, ['training' => $training])
            ->set('name', 'Ana')->set('email', 'ana@example.com')->call('submit');
        $form()->assertHasNoErrors();
        $form()->assertHasErrors('email');
        $this->assertSame(1, TrainingRegistration::count());
    }

    public function test_entries_and_collaboration_request(): void
    {
        Mail::fake();
        $type = EntryType::where('slug', 'etudes')->firstOrFail();
        $entry = Entry::create(['entry_type_id' => $type->id, 'title' => 'Étude publiée', 'is_published' => true]);
        Entry::create(['entry_type_id' => $type->id, 'title' => 'Étude cachée', 'is_published' => false]);

        $this->get(route('navigation.etudes'))->assertSee('Étude publiée')->assertDontSee('Étude cachée');
        $this->get(route('entries.show', $entry->slug))->assertOk()->assertSee('Étude publiée');

        Livewire::test(\App\Livewire\CollaborationForm::class, ['kind' => 'expertise', 'page' => 'etudes'])
            ->set('name', 'Client')->set('email', 'client@example.com')->set('subject', 'Besoin')->set('message', 'Bonjour, nous avons un besoin.')
            ->call('submit')->assertHasNoErrors();

        $this->assertDatabaseHas('collaboration_requests', ['email' => 'client@example.com', 'kind' => 'expertise', 'page' => 'etudes', 'status' => 'pending']);
        $this->assertSame(1, CollaborationRequest::count());
    }
}
