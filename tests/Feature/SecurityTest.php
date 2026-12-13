<?php

namespace Tests\Feature;

use App\Filament\Resources\Publications\Pages\ManagePublications;
use App\Livewire\AdhesionPage;
use App\Livewire\ContactPage;
use App\Models\CollaborationRequest;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\MembershipApplication;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use App\Models\OpportunityType;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function opportunityApplication(): OpportunityApplication
    {
        $type = OpportunityType::where('slug', 'carrieres')->first();
        $opportunity = Opportunity::create(['opportunity_type_id' => $type->id, 'title' => 'Poste', 'is_published' => true]);
        Storage::disk('local')->put('opportunity-applications/1/cv.pdf', 'pdf');

        return OpportunityApplication::create([
            'opportunity_id' => $opportunity->id, 'name' => 'A', 'email' => 'a@example.org',
            'cv_path' => 'opportunity-applications/1/cv.pdf', 'cv_name' => 'cv.pdf',
        ]);
    }

    public function test_confidential_downloads_are_refused_to_roles_without_access(): void
    {
        Storage::fake('local');
        $application = $this->opportunityApplication();

        // Le contributeur n'a pas accès à la rubrique des candidatures.
        $this->actingAs(User::factory()->role('contributor')->create())
            ->get(route('admin.opportunity-applications.file', [$application, 'cv']))
            ->assertForbidden();

        $this->actingAs(User::factory()->role('training')->create())
            ->get(route('admin.opportunity-applications.file', [$application, 'cv']))
            ->assertOk();
    }

    public function test_membership_documents_are_refused_to_roles_without_access(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('membership-applications/1/id.pdf', 'pdf');
        $application = new MembershipApplication;
        $application->forceFill(['id' => 1, 'documents' => [['path' => 'membership-applications/1/id.pdf', 'name' => 'id.pdf']]]);
        $application->exists = true;
        $this->app['router']->bind('application', fn () => $application);

        $this->actingAs(User::factory()->role('contributor')->create())
            ->get('/admin/membership-applications/1/documents/0')
            ->assertForbidden();

        $this->actingAs(User::factory()->role('editor')->create())
            ->get('/admin/membership-applications/1/documents/0')
            ->assertOk();
    }

    public function test_collaboration_attachment_requires_access_to_the_research_section(): void
    {
        $request = CollaborationRequest::create(['kind' => 'project', 'name' => 'B', 'email' => 'b@example.org', 'message' => 'Une proposition de projet.']);

        $this->actingAs(User::factory()->role('training')->create())
            ->get(route('admin.collaboration-requests.file', $request))
            ->assertForbidden();
    }

    public function test_inactive_account_cannot_download(): void
    {
        Storage::fake('local');
        $application = $this->opportunityApplication();

        $this->actingAs(User::factory()->create(['is_active' => false]))
            ->get(route('admin.opportunity-applications.file', [$application, 'cv']))
            ->assertForbidden();
    }

    public function test_admin_document_upload_rejects_scripts(): void
    {
        Storage::fake('public');
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create());

        Livewire::test(ManagePublications::class)
            ->callAction('create', data: [
                'title' => 'Publication piégée',
                'file' => [UploadedFile::fake()->create('shell.php', 1, 'text/x-php')],
            ])
            ->assertHasFormErrors(['file']);

        Livewire::test(ManagePublications::class)
            ->callAction('create', data: [
                'title' => 'Publication valide',
                'file' => [UploadedFile::fake()->create('article.pdf', 1, 'application/pdf')],
            ])
            ->assertHasNoFormErrors(['file']);
    }

    public function test_contact_form_honeypot_and_rate_limit(): void
    {
        Mail::fake();
        RateLimiter::clear('contact-message:127.0.0.1');

        $fill = fn () => Livewire::test(ContactPage::class)
            ->set('first_name', 'Amina')->set('last_name', 'Mukendi')
            ->set('email', 'amina@example.test')->set('message', 'Bonjour, une question.')
            ->set('terms', true);

        $fill()->set('website', 'http://spam.example')->call('envoyer');
        $this->assertSame(0, ContactMessage::count());

        for ($i = 0; $i < 5; $i++) {
            $fill()->call('envoyer')->assertHasNoErrors();
        }
        $fill()->call('envoyer')->assertHasErrors('message');

        $this->assertSame(5, ContactMessage::count());
    }

    public function test_membership_form_honeypot_saves_nothing(): void
    {
        Livewire::test(AdhesionPage::class)->set('fax', 'robot')->call('submit');

        $this->assertSame(0, MembershipApplication::count());
    }

    public function test_rich_descriptions_are_sanitized(): void
    {
        Event::create([
            'title' => 'Événement', 'slug' => 'evenement', 'event_type' => 'conference_publique',
            'starts_at' => now()->addWeek(), 'is_published' => true,
            'description' => '<p>Programme</p><script>alert(1)</script><img src="x" onerror="alert(2)">',
        ]);

        $this->get(route('events.show', 'evenement'))
            ->assertOk()
            ->assertSee('<p>Programme</p>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('onerror', false);
    }

    public function test_security_headers_are_sent_on_site_and_admin(): void
    {
        foreach (['/', '/admin/login'] as $url) {
            $this->get($url)
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeaderMissing('X-Powered-By');
        }
    }
}
