<?php

namespace App\Livewire;

use App\Livewire\Concerns\SendsSubmissionMails;
use App\Models\Training;
use App\Models\TrainingRegistration;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class TrainingRegistrationForm extends Component
{
    use SendsSubmissionMails;

    public Training $training;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $organisation = '';

    public string $profession = '';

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
            'profession' => 'nullable|string|max:150',
            'message' => 'nullable|string|max:2000',
        ];
    }

    public function submit(): void
    {
        $this->validate();

        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        if (! $this->training->canReceiveRegistrations()) {
            $this->addError('email', __('Les inscriptions sont closes pour cette session.'));

            return;
        }

        $key = 'training-registration:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 8)) {
            $this->addError('email', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        if (TrainingRegistration::where('training_id', $this->training->id)->where('email', $this->email)->exists()) {
            $this->addError('email', __('Une inscription existe déjà avec cette adresse e-mail.'));

            return;
        }

        $registration = TrainingRegistration::create([
            'training_id' => $this->training->id,
            'name' => strip_tags($this->name),
            'email' => $this->email,
            'phone' => strip_tags($this->phone) ?: null,
            'organisation' => strip_tags($this->organisation) ?: null,
            'profession' => strip_tags($this->profession) ?: null,
            'message' => strip_tags($this->message) ?: null,
            'status' => 'pending',
        ]);

        $this->reset('name', 'email', 'phone', 'organisation', 'profession', 'message', 'website');
        $this->submitted = true;

        $title = $this->training->title;

        $this->sendSubmissionMails(
            $registration->email,
            __('Inscription reçue').' - CREDS',
            __('Bonjour :name,', ['name' => $registration->name]),
            [__('Nous avons bien reçu votre inscription à « :title ».', ['title' => $title]), __('L’équipe du CREDS vous contactera pour la confirmer.')],
            'Nouvelle inscription : '.$title,
            'Nouvelle inscription : '.$title,
            array_filter([
                $registration->name.' ('.$registration->email.($registration->phone ? ', '.$registration->phone : '').')',
                $registration->organisation ? 'Organisation : '.$registration->organisation : null,
                $registration->profession ? 'Profession : '.$registration->profession : null,
                $registration->message,
                'À gérer dans l’administration : Inscriptions aux formations.',
            ]),
        );
    }

    public function render()
    {
        return view('livewire.training-registration-form');
    }
}
