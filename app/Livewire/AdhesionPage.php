<?php

namespace App\Livewire;

use App\Mail\MembershipApplicationConfirmationMail;
use App\Mail\SubmissionMail;
use App\Models\Entreprise;
use App\Models\MembershipApplication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;
use Throwable;

class AdhesionPage extends Component
{
    use WithFileUploads;

    public string $candidate_type = 'individual';

    public string $last_name = '';

    public string $post_name = '';

    public string $first_name = '';

    public string $sex = '';

    public string $birth_date = '';

    public string $nationality = '';

    public string $profession = '';

    public string $institution = '';

    public string $function = '';

    public string $organization_name = '';

    public string $acronym = '';

    public string $legal_status = '';

    public string $registration_number = '';

    public string $address = '';

    public string $city = '';

    public string $province = '';

    public string $country = '';

    public string $phone = '';

    public string $email = '';

    public string $website = '';

    // Champ piège pour les robots : doit rester vide (« website » est un vrai champ ici).
    public string $fax = '';

    public string $membership_category = '';

    public array $expertise_areas = [];

    public string $other_expertise = '';

    public array $membership_conditions = [];

    public array $financial_commitments = [];

    public array $participation = [];

    public array $documents = [];

    public bool $declaration_accepted = false;

    public string $declarant_name = '';

    public string $declared_at = '';

    public function mount(): void
    {
        $this->declared_at = now()->toDateString();
    }

    public function updatedCandidateType(): void
    {
        $this->membership_category = '';
    }

    protected function rules(): array
    {
        $membershipCategories = $this->candidate_type === 'organization'
            ? MembershipApplication::ORGANIZATION_MEMBERSHIP_CATEGORIES
            : array_keys(MembershipApplication::MEMBERSHIP_CATEGORIES);

        return [
            'candidate_type' => ['required', Rule::in(array_keys(MembershipApplication::CANDIDATE_TYPES))],
            'last_name' => ['required', 'string', 'max:255'],
            'post_name' => ['nullable', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'sex' => ['required', Rule::in(['female', 'male'])],
            'birth_date' => ['required', 'date', 'before_or_equal:'.now()->subYears(18)->toDateString()],
            'nationality' => ['required', 'string', 'max:150'],
            'profession' => ['required', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'function' => ['nullable', 'string', 'max:255'],
            'organization_name' => ['nullable', 'required_if:candidate_type,organization', 'string', 'max:255'],
            'acronym' => ['nullable', 'string', 'max:100'],
            'legal_status' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:150'],
            'province' => ['required', 'string', 'max:150'],
            'country' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'membership_category' => ['required', Rule::in($membershipCategories)],
            'expertise_areas' => ['required', 'array', 'min:1'],
            'expertise_areas.*' => ['distinct', Rule::in(array_keys(MembershipApplication::EXPERTISE_AREAS))],
            'other_expertise' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn (): bool => \in_array('other', $this->expertise_areas, true)),
            ],
            'membership_conditions' => ['required', 'array', 'size:'.\count(MembershipApplication::MEMBERSHIP_CONDITIONS)],
            'membership_conditions.*' => ['distinct', Rule::in(array_keys(MembershipApplication::MEMBERSHIP_CONDITIONS))],
            'financial_commitments' => ['required', 'array', 'size:'.\count(MembershipApplication::FINANCIAL_COMMITMENTS)],
            'financial_commitments.*' => ['distinct', Rule::in(array_keys(MembershipApplication::FINANCIAL_COMMITMENTS))],
            'participation' => ['nullable', 'array'],
            'participation.*' => ['distinct', Rule::in(array_keys(MembershipApplication::PARTICIPATION_ORGANS))],
            'documents' => ['required', 'array:identity,cv,photos,motivation,payment_proof'],
            'documents.identity' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'documents.cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'documents.photos' => ['required', 'array', 'min:1', 'max:2'],
            'documents.photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'documents.motivation' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'documents.payment_proof' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'declaration_accepted' => ['accepted'],
            'declarant_name' => ['required', 'string', 'max:255'],
            'declared_at' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    protected function messages(): array
    {
        return [
            'organization_name.required_if' => __('Le nom de l’organisation est obligatoire pour une candidature institutionnelle.'),
            'birth_date.before_or_equal' => __('Le candidat doit être âgé d’au moins 18 ans.'),
            'other_expertise.required' => __('Précisez le domaine d’expertise indiqué comme autre.'),
            'documents.identity.required' => __('La photocopie de la pièce d’identité est obligatoire.'),
            'documents.cv.required' => __('Le CV actualisé est obligatoire.'),
            'documents.photos.min' => __('Veuillez joindre au moins une photo passeport.'),
            'documents.photos.max' => __('Vous pouvez joindre au maximum deux photos passeport.'),
            'documents.motivation.required' => __('La lettre de motivation est obligatoire.'),
            'documents.payment_proof.required' => __('La preuve de paiement des frais d’affiliation est obligatoire.'),
            'declaration_accepted.accepted' => __('Vous devez accepter la déclaration pour envoyer votre demande.'),
            'declared_at.before_or_equal' => __('La date de déclaration ne peut pas être dans le futur.'),
        ];
    }

    public function submit(): void
    {
        if ($this->fax !== '') {
            return;
        }

        // Chaque demande stocke jusqu'à ~50 Mo de pièces et génère un PDF : on limite les envois.
        $key = 'membership-application:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('email', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        try {
            $validated = $this->validate();
        } catch (ValidationException $exception) {
            // Le formulaire est long : la page fait défiler le candidat jusqu'au premier champ à corriger.
            $this->dispatch('membership-form-invalid');

            throw $exception;
        }

        RateLimiter::hit($key, 3600);
        $storedPaths = [];

        try {
            $application = DB::transaction(function () use ($validated, &$storedPaths): MembershipApplication {
                $application = MembershipApplication::create([
                    'candidate_type' => $validated['candidate_type'],
                    'full_name' => trim(implode(' ', array_filter([
                        $validated['first_name'],
                        $validated['post_name'],
                        $validated['last_name'],
                    ]))),
                    'post_name' => $validated['post_name'] ?: null,
                    'first_name' => $validated['first_name'],
                    'sex' => $validated['sex'],
                    'birth_date' => $validated['birth_date'],
                    'nationality' => $validated['nationality'],
                    'profession' => $validated['profession'],
                    'institution' => $validated['institution'] ?: null,
                    'function' => $validated['function'] ?: null,
                    'organization_name' => $validated['organization_name'] ?: null,
                    'acronym' => $validated['acronym'] ?: null,
                    'legal_status' => $validated['legal_status'] ?: null,
                    'registration_number' => $validated['registration_number'] ?: null,
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                    'country' => $validated['country'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'website' => $validated['website'] ?: null,
                    'membership_category' => $validated['membership_category'],
                    'expertise_areas' => $validated['expertise_areas'],
                    'other_expertise' => $validated['other_expertise'] ?: null,
                    'membership_conditions' => $validated['membership_conditions'],
                    'financial_commitments' => $validated['financial_commitments'],
                    'participation' => $validated['participation'],
                    'declaration_accepted' => true,
                    'declarant_name' => $validated['declarant_name'],
                    'declared_at' => $validated['declared_at'],
                    'status' => 'new',
                ]);

                $documents = [];
                $applicationDirectory = 'membership-applications/'.(string) $application->getKey();

                foreach ($validated['documents'] as $type => $uploads) {
                    foreach (\is_array($uploads) ? $uploads : [$uploads] as $document) {
                        $path = $document->store($applicationDirectory, 'local');

                        if (! \is_string($path)) {
                            throw new RuntimeException(__('Impossible d’enregistrer une pièce jointe.'));
                        }

                        $storedPaths[] = $path;
                        $documents[] = [
                            'type' => $type,
                            'path' => $path,
                            'name' => $document->getClientOriginalName(),
                        ];
                    }
                }

                $application->update(['documents' => $documents]);

                return $application;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        // La demande est enregistrée : un problème d'envoi d'e-mail ne doit pas faire croire au candidat
        // que son dossier a échoué (sinon il le renvoie et crée des doublons).
        try {
            Mail::to($application->email)->send(new MembershipApplicationConfirmationMail($application));
        } catch (Throwable $exception) {
            Log::error('Échec de l’e-mail de confirmation d’adhésion #'.$application->getKey().' : '.$exception->getMessage());
        }

        $this->notifyCreds($application);

        $this->reset();
        $this->declared_at = now()->toDateString();

        LivewireAlert::title(__('Votre demande d’adhésion a bien été enregistrée et un courriel de confirmation vous a été envoyé.'))
            ->success()
            ->show();

        session()->flash('success', __('Votre demande d’adhésion a bien été enregistrée et un courriel de confirmation vous a été envoyé.'));
    }

    /** Prévient l'équipe du CREDS (adresse des « Informations du CREDS ») qu'une demande est arrivée. */
    private function notifyCreds(MembershipApplication $application): void
    {
        $recipient = Entreprise::query()->value('email');

        if (blank($recipient)) {
            Log::warning('Aucune adresse e-mail du CREDS configurée : demande d’adhésion #'.$application->getKey().' non signalée.');

            return;
        }

        $name = $application->candidate_type === 'organization' && filled($application->organization_name)
            ? $application->organization_name.' (représentée par '.$application->full_name.')'
            : $application->full_name;

        try {
            Mail::to($recipient)->send(new SubmissionMail(
                'Nouvelle demande d’adhésion - '.$name,
                'Nouvelle demande d’adhésion reçue',
                [
                    'Candidat : '.$name,
                    'Type : '.(MembershipApplication::CANDIDATE_TYPES[$application->candidate_type] ?? $application->candidate_type),
                    'Catégorie : '.(MembershipApplication::MEMBERSHIP_CATEGORIES[$application->membership_category] ?? $application->membership_category),
                    'E-mail : '.$application->email,
                    'Téléphone : '.$application->phone,
                    'Ville : '.$application->city.', '.$application->country,
                    'Dossier complet et pièces jointes dans l’administration : '.url('/admin/membership-applications/'.$application->getKey()),
                ],
                $application->email,
            ));
        } catch (Throwable $exception) {
            Log::error('Échec de la notification d’adhésion #'.$application->getKey().' au CREDS : '.$exception->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.adhesion-page')->title(__('Adhésion').' - CREDS');
    }
}
