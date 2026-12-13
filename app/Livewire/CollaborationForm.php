<?php

namespace App\Livewire;

use App\Livewire\Concerns\SendsSubmissionMails;
use App\Models\CollaborationRequest;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class CollaborationForm extends Component
{
    use SendsSubmissionMails;

    public string $kind = 'expertise';

    public string $page = '';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

    public string $subject = '';

    public string $message = '';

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
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|min:10|max:4000',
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
            $this->addError('message', 'Trop de tentatives. Veuillez réessayer dans quelques minutes.');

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

        $this->reset('name', 'email', 'phone', 'organisation', 'subject', 'message', 'website');
        $this->submitted = true;

        $label = $request->kindLabel();

        $this->sendSubmissionMails(
            $request->email,
            $label.' reçue - CREDS',
            'Bonjour '.$request->name.',',
            ['Nous avons bien reçu votre demande ('.mb_strtolower($label).').', 'L’équipe du CREDS l’examinera et vous répondra dans les meilleurs délais.'],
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
