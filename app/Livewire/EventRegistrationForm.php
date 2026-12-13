<?php

namespace App\Livewire;

use App\Livewire\Concerns\SendsSubmissionMails;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class EventRegistrationForm extends Component
{
    use SendsSubmissionMails;

    public Event $event;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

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
            'message' => 'nullable|string|max:1000',
        ];
    }

    public function submit(): void
    {
        $this->validate();

        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        if (! $this->event->registrationOpen() || $this->event->isFull()) {
            $this->addError('email', __('Les inscriptions sont closes pour cet événement.'));

            return;
        }

        $key = 'event-registration:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        $exists = EventRegistration::where('event_id', $this->event->id)->where('email', $this->email)->exists();

        if ($exists) {
            $this->addError('email', __('Cette adresse e-mail est déjà inscrite à cet événement.'));

            return;
        }

        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'name' => strip_tags($this->name),
            'email' => $this->email,
            'phone' => strip_tags($this->phone) ?: null,
            'organisation' => strip_tags($this->organisation) ?: null,
            'message' => strip_tags($this->message) ?: null,
            'status' => 'pending',
        ]);

        $this->reset('name', 'email', 'phone', 'organisation', 'message', 'website');
        $this->submitted = true;

        $title = $this->event->title;
        $when = $this->event->dateRangeLabel().($this->event->timeLabel() ? ', '.$this->event->timeLabel() : '');
        $where = $this->event->is_online ? __('En ligne') : (string) $this->event->location;

        $this->sendSubmissionMails(
            $registration->email,
            __('Inscription reçue').' - CREDS',
            __('Bonjour :name,', ['name' => $registration->name]),
            array_filter([
                __('Nous avons bien reçu votre inscription à « :title ».', ['title' => $title]),
                __('Date : :date', ['date' => $when]),
                $where !== '' ? __('Lieu : :place', ['place' => $where]) : null,
                __('L’équipe du CREDS vous contactera pour la confirmer.'),
                __('Détails : :url', ['url' => route('events.show', $this->event->slug)]),
            ]),
            'Nouvelle inscription : '.$title,
            'Nouvelle inscription : '.$title,
            array_filter([
                $registration->name.' ('.$registration->email.($registration->phone ? ', '.$registration->phone : '').')',
                $registration->organisation ? 'Organisation : '.$registration->organisation : null,
                $registration->message,
                'À gérer dans l’administration : Inscriptions aux événements.',
            ]),
        );
    }

    public function render()
    {
        return view('livewire.event-registration-form');
    }
}
