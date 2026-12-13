<?php

namespace App\Livewire;

use App\Mail\OpportunityApplicationMail;
use App\Models\Entreprise;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\WithFileUploads;

class OpportunityApplicationForm extends Component
{
    use WithFileUploads;

    public Opportunity $opportunity;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

    public string $message = '';

    public $cv = null;

    public $document = null;

    // Champ piège pour les robots : doit rester vide.
    public string $website = '';

    public bool $submitted = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:40',
            'organisation' => 'nullable|string|max:200',
            'message' => 'nullable|string|max:3000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ];
    }

    public function submit(): void
    {
        $this->validate();

        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        if (! $this->opportunity->canReceiveApplications()) {
            $this->addError('email', __('Les candidatures sont closes pour cette opportunité.'));

            return;
        }

        $key = 'opportunity-application:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        if (OpportunityApplication::where('opportunity_id', $this->opportunity->id)->where('email', $this->email)->exists()) {
            $this->addError('email', __('Une candidature a déjà été envoyée avec cette adresse e-mail.'));

            return;
        }

        $dir = 'opportunity-applications/'.$this->opportunity->id;

        $application = OpportunityApplication::create([
            'opportunity_id' => $this->opportunity->id,
            'name' => strip_tags($this->name),
            'email' => $this->email,
            'phone' => strip_tags($this->phone) ?: null,
            'organisation' => strip_tags($this->organisation) ?: null,
            'message' => strip_tags($this->message) ?: null,
            'cv_path' => $this->cv->store($dir, 'local'),
            'cv_name' => $this->cv->getClientOriginalName(),
            'document_path' => $this->document?->store($dir, 'local'),
            'document_name' => $this->document?->getClientOriginalName(),
            'status' => 'pending',
        ]);

        $this->reset('name', 'email', 'phone', 'organisation', 'message', 'cv', 'document', 'website');
        $this->submitted = true;

        $this->sendMails($application);
    }

    private function sendMails(OpportunityApplication $application): void
    {
        try {
            Mail::to($application->email)->send(new OpportunityApplicationMail($application));
        } catch (\Throwable $e) {
            Log::error('Échec de l’e-mail de confirmation de candidature : '.$e->getMessage());
        }

        $team = Entreprise::first()?->email;

        if (filled($team)) {
            try {
                Mail::to($team)->send(new OpportunityApplicationMail($application, true));
            } catch (\Throwable $e) {
                Log::error('Échec de la notification de candidature : '.$e->getMessage());
            }
        } else {
            Log::warning('Aucune adresse e-mail d’entreprise configurée pour recevoir les candidatures.');
        }
    }

    public function render()
    {
        return view('livewire.opportunity-application-form');
    }
}
