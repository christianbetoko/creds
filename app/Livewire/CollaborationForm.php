<?php

namespace App\Livewire;

use App\Livewire\Concerns\SendsSubmissionMails;
use App\Models\CollaborationRequest;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\WithFileUploads;

class CollaborationForm extends Component
{
    use SendsSubmissionMails;
    use WithFileUploads;

    public string $kind = 'expertise';

    public string $page = '';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

    public string $subject = '';

    public string $message = '';

    /** Pièce jointe facultative (manuscrit, note de projet…). */
    public $attachment = null;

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
            'message' => 'required|string|min:10|max:4000',
            'subject' => $this->kind === 'article' ? 'required|string|max:200' : 'nullable|string|max:200',
            'attachment' => in_array($this->kind, CollaborationRequest::WITH_ATTACHMENT, true)
                ? 'nullable|file|max:10240|mimes:pdf,doc,docx,odt'
                : 'prohibited',
        ];
    }

    public function submit(): void
    {
        $this->validate();

        if ($this->website !== '' || ! array_key_exists($this->kind, CollaborationRequest::KINDS)) {
            $this->submitted = true;

            return;
        }

        $key = 'collaboration-request:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('message', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        $request = CollaborationRequest::create([
            'kind' => $this->kind,
            'name' => strip_tags($this->name),
            'email' => $this->email,
            'phone' => strip_tags($this->phone) ?: null,
            'organisation' => strip_tags($this->organisation) ?: null,
            'subject' => strip_tags($this->subject) ?: null,
            'message' => strip_tags($this->message),
            'page' => $this->page ?: null,
            'status' => 'pending',
        ]);

        // Pièce jointe : stockée hors de l'espace public, téléchargeable depuis l'administration uniquement.
        if ($this->attachment) {
            $request->update([
                'attachment_path' => $this->attachment->store('collaboration-requests/'.$request->id, 'local'),
                'attachment_name' => mb_substr(basename($this->attachment->getClientOriginalName()), 0, 200),
            ]);
        }

        $this->reset('name', 'email', 'phone', 'organisation', 'subject', 'message', 'website', 'attachment');
        $this->submitted = true;

        $label = $request->kindLabel();

        $this->sendSubmissionMails(
            $request->email,
            __(':label reçue', ['label' => $label]).' - CREDS',
            __('Bonjour :name,', ['name' => $request->name]),
            [__('Nous avons bien reçu votre demande (:label).', ['label' => mb_strtolower($label)]), __('L’équipe du CREDS l’examinera et vous répondra dans les meilleurs délais.')],
            $label.' : '.($request->subject ?: $request->name),
            $label,
            array_filter([
                $request->name.' ('.$request->email.($request->phone ? ', '.$request->phone : '').')',
                $request->organisation ? 'Organisation : '.$request->organisation : null,
                $request->subject ? 'Objet : '.$request->subject : null,
                $request->message,
                'À traiter dans l’administration : Demandes de collaboration.',
            ]),
        );
    }

    public function render()
    {
        return view('livewire.collaboration-form');
    }
}
