<?php

namespace Tests\Feature;

use App\Filament\Resources\MembershipApplications\Pages\EditMembershipApplication;
use App\Filament\Resources\MembershipApplications\Pages\ViewMembershipApplication;
use App\Models\MembershipApplication;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MembershipApplicationResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_administration_can_read_and_process_an_application(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create());

        $application = MembershipApplication::create([
            'candidate_type' => 'individual',
            'full_name' => 'Amina Mukendi',
            'first_name' => 'Amina',
            'sex' => 'female',
            'birth_date' => '1995-01-01',
            'nationality' => 'Congolaise',
            'profession' => 'Chercheuse',
            'address' => 'Avenue de la Recherche',
            'city' => 'Kinshasa',
            'province' => 'Kinshasa',
            'country' => 'RDC',
            'phone' => '+243 000 000 000',
            'email' => 'amina@example.test',
            'membership_category' => 'effective',
            'expertise_areas' => ['scientific_research'],
            'membership_conditions' => array_keys(MembershipApplication::MEMBERSHIP_CONDITIONS),
            'financial_commitments' => array_keys(MembershipApplication::FINANCIAL_COMMITMENTS),
            'participation' => ['researchers'],
            'declaration_accepted' => true,
            'declarant_name' => 'Amina Mukendi',
            'declared_at' => now()->toDateString(),
            'status' => 'new',
        ]);

        Livewire::test(ViewMembershipApplication::class, ['record' => $application->getKey()])
            ->assertSee('Amina Mukendi')
            ->assertSee('Recherche scientifique')
            ->assertSee('amina@example.test');

        Livewire::test(EditMembershipApplication::class, ['record' => $application->getKey()])
            ->assertSchemaStateSet(['status' => 'new'])
            ->fillForm([
                'status' => 'reviewing',
                'admin_notes' => 'Dossier en cours d’examen.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('membership_applications', [
            'id' => $application->getKey(),
            'status' => 'reviewing',
            'admin_notes' => 'Dossier en cours d’examen.',
        ]);
    }

    public function test_application_documents_are_private_and_downloadable_by_administration(): void
    {
        Storage::fake('local');

        $application = MembershipApplication::create([
            'candidate_type' => 'individual',
            'full_name' => 'Amina Mukendi',
            'first_name' => 'Amina',
            'sex' => 'female',
            'birth_date' => '1995-01-01',
            'nationality' => 'Congolaise',
            'profession' => 'Chercheuse',
            'address' => 'Avenue de la Recherche',
            'city' => 'Kinshasa',
            'province' => 'Kinshasa',
            'country' => 'RDC',
            'phone' => '+243 000 000 000',
            'email' => 'amina@example.test',
            'membership_category' => 'effective',
            'expertise_areas' => ['scientific_research'],
            'membership_conditions' => array_keys(MembershipApplication::MEMBERSHIP_CONDITIONS),
            'financial_commitments' => array_keys(MembershipApplication::FINANCIAL_COMMITMENTS),
            'participation' => ['researchers'],
            'documents' => [],
            'declaration_accepted' => true,
            'declarant_name' => 'Amina Mukendi',
            'declared_at' => now()->toDateString(),
            'status' => 'new',
        ]);
        $path = "membership-applications/{$application->getKey()}/statuts.pdf";
        Storage::disk('local')->put($path, "%PDF-1.4\nCREDS test document");
        $application->update([
            'documents' => [['path' => $path, 'name' => 'statuts.pdf']],
        ]);

        $url = route('admin.membership-applications.documents.download', [
            'application' => $application->getKey(),
            'document' => 0,
        ]);

        $this->get($url)->assertRedirect(route('filament.admin.auth.login'));

        $this->actingAs(User::factory()->create())
            ->get($url)
            ->assertOk()
            ->assertHeader('content-disposition', 'attachment; filename=statuts.pdf');
    }
}
