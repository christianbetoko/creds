<?php

namespace App\Livewire;

use App\Mail\MessageConfirmationMail;
use App\Mail\MessageToCredsMail;
use App\Models\ContactMessage;
use App\Models\Entreprise;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactPage extends Component
{
    #[Validate('required|string|max:255')]
    public $first_name;

    #[Validate('required|string|max:255')]
    public $last_name;

    #[Validate('required|email|max:255')]
    public $email;

    #[Validate('required|string|max:255')]
    public $message;

    #[Validate('required|boolean|accepted')]
    public $terms = false;

    // Champ piège pour les robots : doit rester vide.
    public string $website = '';

    public function envoyer()
    {

        $this->validate();

        if ($this->website !== '') {
            $this->reset(['first_name', 'last_name', 'email', 'message', 'terms', 'website']);
            LivewireAlert::title(__('Message envoyé !'))->success()->show();

            return;
        }

        $key = 'contact-message:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('message', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        // Enregistrer le message dans la base de données
        $message = ContactMessage::create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'message' => $this->message,
            'status' => 'new', // Ajouter le statut "new" pour les nouveaux messages

        ]);
        $entreprise = Entreprise::first();

        // --- ENVOI DE L'EMAIL AVEC LA CARTE PDF EN PIÈCE JOINTE ---
        try {
            Mail::to($message->email)->send(new MessageConfirmationMail($message));
        } catch (\Exception $e) {
            // Optionnel : Tu peux logger l'erreur si la configuration SMTP échoue temporairement
            \Log::error("Échec d'envoi de l'email de confirmation : ".$e->getMessage());
        }
        if (filled($entreprise?->email)) {
            try {
                Mail::to($entreprise->email)->send(new MessageToCredsMail($message));
            } catch (\Exception $e) {
                \Log::error("Échec d'envoi de l'email à l'UPAC : ".$e->getMessage());
            }
        } else {
            \Log::warning('Aucune adresse email d’entreprise configurée pour recevoir le message de contact.');
        }
        // Afficher un message de succès
        // $this->alert('success', 'Votre message a été envoyé avec succès !');
        LivewireAlert::title(__('Message envoyé !'))
            ->success()
            ->show();
        // Réinitialiser les champs du formulaire
        $this->reset(['first_name', 'last_name', 'email', 'message', 'terms']);
    }

    public function render()
    {
        $entreprise = Entreprise::first();

        return view('livewire.contact-page', compact('entreprise'))->title(__('Contact').' - CREDS');
    }
}
