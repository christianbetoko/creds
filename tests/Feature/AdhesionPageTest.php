<?php

namespace Tests\Feature;

use App\Livewire\AdhesionPage;
use App\Mail\MembershipApplicationConfirmationMail;
use App\Mail\SubmissionMail;
use App\Models\Entreprise;
use App\Models\MembershipApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdhesionPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_adhesion_page_renders_the_application_form(): void
    {
        $this->get(route('adhesion'))
            ->assertSuccessful()
            ->assertSee('Formulaire d’affiliation')
            ->assertSee('Conditions d’adhésion')
            ->assertSee('Frais d’affiliation et avantages')
            ->assertSee('Preuve de paiement des frais d’affiliation')
            ->assertSee('Déclaration du candidat')
            ->assertSee('Type de candidat')
            ->assertSee('Identité personnelle')
            ->assertSee('Situation professionnelle')
            ->assertSee('Adresse et coordonnées')
            ->assertSeeHtml('class="membership-fieldset"')
            ->assertSeeHtml('rs-breadcrumb-area rs-breadcrumb-one rs-contact-breadcrumb')
            ->assertSeeHtml('rs-contact-area rs-contact-four')
            ->assertSeeHtml('rs-contact-form membership-form-panel')
            ->assertSeeHtml('rs-btn has-theme-yellow hover-white w-100')
            ->assertSeeHtml('id="declaration_accepted"')
            ->assertSeeHtml('for="declaration_accepted"')
            ->assertSeeHtml('id="sex-female"')
            ->assertSeeHtml('id="sex-male"')
            ->assertSeeHtml('wire:model.live="sex"')
            ->assertSeeHtml('wire:submit="submit"')
            ->assertDontSee('Cadre réservé à l’administration du CREDS');
    }

    public function test_valid_application_is_saved_with_its_private_attachments(): void
    {
        Storage::fake('local');
        Mail::fake();

        $application = $this->filledForm()
            ->call('submit');

        $application->assertHasNoErrors()
            ->assertSee('Votre demande d’adhésion a bien été enregistrée')
            ->assertSet('candidate_type', 'individual')
            ->assertSet('last_name', '')
            ->assertSet('post_name', '')
            ->assertSet('first_name', '')
            ->assertSet('sex', '')
            ->assertSet('birth_date', '')
            ->assertSet('nationality', '')
            ->assertSet('profession', '')
            ->assertSet('institution', '')
            ->assertSet('function', '')
            ->assertSet('organization_name', '')
            ->assertSet('acronym', '')
            ->assertSet('legal_status', '')
            ->assertSet('registration_number', '')
            ->assertSet('address', '')
            ->assertSet('city', '')
            ->assertSet('province', '')
            ->assertSet('country', '')
            ->assertSet('phone', '')
            ->assertSet('email', '')
            ->assertSet('website', '')
            ->assertSet('membership_category', '')
            ->assertSet('expertise_areas', [])
            ->assertSet('other_expertise', '')
            ->assertSet('membership_conditions', [])
            ->assertSet('financial_commitments', [])
            ->assertSet('participation', [])
            ->assertSet('documents', [])
            ->assertSet('declaration_accepted', false)
            ->assertSet('declarant_name', '')
            ->assertSet('declared_at', now()->toDateString());

        $savedApplication = MembershipApplication::query()->sole();

        $this->assertSame('individual', $savedApplication->getAttribute('candidate_type'));
        $this->assertSame('Amina Mukendi', $savedApplication->getAttribute('full_name'));
        $this->assertSame('effective', $savedApplication->getAttribute('membership_category'));
        $this->assertSame('new', $savedApplication->getAttribute('status'));
        $this->assertTrue($savedApplication->declaration_accepted);
        $this->assertSame(['scientific_research'], $savedApplication->expertise_areas);
        $this->assertCount(5, $savedApplication->documents);
        $this->assertSame('identity', $savedApplication->documents[0]['type']);
        $this->assertCount(1, array_filter($savedApplication->documents, fn (array $document): bool => $document['type'] === 'photos'));

        foreach ($savedApplication->documents as $document) {
            Storage::disk('local')->assertExists($document['path']);
        }

        Mail::assertSent(
            MembershipApplicationConfirmationMail::class,
            fn (MembershipApplicationConfirmationMail $mail): bool => $mail->hasTo('amina@example.test')
                && \str_contains($mail->render(), 'Nous avons bien reçu votre demande d’affiliation')
                && \str_contains($mail->render(), 'CREDS-ADH-000001'),
        );

        $confirmationMail = new MembershipApplicationConfirmationMail($savedApplication);
        $this->assertSame('CREDS-ADH-000001', $confirmationMail->trackingNumber());

        $attachment = $confirmationMail->attachments()[0];
        $this->assertSame('confirmation-CREDS-ADH-000001.pdf', $attachment->as);
        $this->assertSame('application/pdf', $attachment->mime);

        $pdfContents = null;
        $attachment->attachWith(
            static fn () => null,
            function ($data) use (&$pdfContents): void {
                $pdfContents = $data();
            },
        );

        $this->assertIsString($pdfContents);
        $this->assertStringStartsWith('%PDF-', $pdfContents);
    }

    public function test_invalid_application_is_not_saved(): void
    {
        Livewire::test(AdhesionPage::class)
            ->call('submit')
            ->assertHasErrors([
                'last_name',
                'first_name',
                'sex',
                'birth_date',
                'nationality',
                'profession',
                'address',
                'city',
                'province',
                'country',
                'phone',
                'email',
                'membership_category',
                'expertise_areas',
                'membership_conditions',
                'financial_commitments',
                'documents.identity',
                'documents.cv',
                'documents.photos',
                'documents.motivation',
                'documents.payment_proof',
                'declarant_name',
                'declaration_accepted',
            ]);

        $this->assertSame(0, MembershipApplication::count());
    }

    public function test_organization_application_requires_organization_name(): void
    {
        $this->filledForm()
            ->set('candidate_type', 'organization')
            ->call('submit')
            ->assertHasErrors(['organization_name']);

        $this->assertSame(0, MembershipApplication::count());
    }

    public function test_organization_can_only_apply_as_a_supporting_member(): void
    {
        $this->filledForm()
            ->set('candidate_type', 'organization')
            ->set('organization_name', 'Institut CREDS')
            ->set('membership_category', 'effective')
            ->call('submit')
            ->assertHasErrors(['membership_category']);

        $this->assertSame(0, MembershipApplication::count());
    }

    public function test_underage_candidate_is_rejected_even_with_one_passport_photo(): void
    {
        $this->filledForm()
            ->set('birth_date', now()->subYears(17)->toDateString())
            ->call('submit')
            ->assertHasErrors(['birth_date']);

        $this->assertSame(0, MembershipApplication::count());
    }

    public function test_validation_messages_are_in_french_and_the_form_scrolls_to_errors(): void
    {
        app()->setLocale('fr');

        Livewire::test(AdhesionPage::class)
            ->call('submit')
            ->assertDispatched('membership-form-invalid')
            ->assertSee('Le champ nom est obligatoire.')
            ->assertSee('points sont à corriger')
            ->assertDontSee('validation.required');
    }

    public function test_creds_team_is_notified_of_a_new_application(): void
    {
        Storage::fake('local');
        Mail::fake();
        Entreprise::create(['name' => 'CREDS', 'email' => 'equipe@creds.test']);

        $this->filledForm()->call('submit')->assertHasNoErrors();

        Mail::assertSent(SubmissionMail::class, fn (SubmissionMail $mail) => $mail->hasTo('equipe@creds.test')
            && str_contains($mail->mailSubject, 'Amina Mukendi')
            && collect($mail->lines)->contains(fn ($line) => str_contains($line, '/admin/membership-applications/')));
    }

    public function test_application_is_kept_when_the_confirmation_email_fails(): void
    {
        Storage::fake('local');
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP indisponible'));

        $this->filledForm()->call('submit')->assertHasNoErrors();

        $this->assertSame(1, MembershipApplication::count());
    }

    private function filledForm()
    {
        return Livewire::test(AdhesionPage::class)
            ->set('last_name', 'Mukendi')
            ->set('first_name', 'Amina')
            ->set('sex', 'female')
            ->set('birth_date', now()->subYears(30)->toDateString())
            ->set('nationality', 'Congolaise')
            ->set('profession', 'Chercheuse')
            ->set('address', 'Avenue de la Recherche')
            ->set('city', 'Kinshasa')
            ->set('province', 'Kinshasa')
            ->set('country', 'République démocratique du Congo')
            ->set('phone', '+243 000 000 000')
            ->set('email', 'amina@example.test')
            ->set('membership_category', 'effective')
            ->set('expertise_areas', ['scientific_research'])
            ->set('membership_conditions', array_keys(MembershipApplication::MEMBERSHIP_CONDITIONS))
            ->set('financial_commitments', array_keys(MembershipApplication::FINANCIAL_COMMITMENTS))
            ->set('participation', ['researchers'])
            ->set('documents.identity', UploadedFile::fake()->createWithContent('identity.pdf', "%PDF-1.4\nCREDS test document"))
            ->set('documents.cv', UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\nCREDS test document"))
            ->set('documents.photos', [
                UploadedFile::fake()->image('photo.jpg'),
            ])
            ->set('documents.motivation', UploadedFile::fake()->createWithContent('motivation.pdf', "%PDF-1.4\nCREDS test document"))
            ->set('documents.payment_proof', UploadedFile::fake()->createWithContent('payment.pdf', "%PDF-1.4\nCREDS test document"))
            ->set('declaration_accepted', true)
            ->set('declarant_name', 'Amina Mukendi');
    }
}
