<?php

namespace App\Livewire;

use App\Mail\SubmissionMail;
use App\Models\NewsletterSubscriber;
use App\Models\StaticPage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class NewsletterPage extends NavigationPage
{
    public string $name = '';

    public string $email = '';

    // Champ piège pour les robots : doit rester vide.
    public string $website = '';

    public bool $submitted = false;

    public function subscribe(): void
    {
        $this->validate([
            'name' => 'nullable|string|max:150',
            'email' => 'required|email|max:150',
        ]);

        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        $key = 'newsletter:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', __('Trop de tentatives. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => mb_strtolower($this->email)]);

        if (! $subscriber->exists) {
            $subscriber->unsubscribe_token = Str::random(40);
        }

        $subscriber->name = strip_tags($this->name) ?: $subscriber->name;
        $subscriber->status = 'subscribed';
        $subscriber->unsubscribed_at = null;
        $subscriber->save();

        $this->reset('name', 'email', 'website');
        $this->submitted = true;

        try {
            Mail::to($subscriber->email)->send(new SubmissionMail(
                __('Abonnement à la newsletter').' - CREDS',
                __('Bonjour,'),
                [
                    __('Votre abonnement à la newsletter du CREDS est bien enregistré.'),
                    __('Vous pouvez vous désabonner à tout moment : :url', ['url' => route('newsletter.unsubscribe', $subscriber->unsubscribe_token)]),
                ],
            ));
        } catch (\Throwable $e) {
            Log::error('Échec de la confirmation newsletter : '.$e->getMessage());
        }
    }

    public function render()
    {
        $content = StaticPage::contentFor('newsletter');

        return view('livewire.newsletter-page', ['c' => $content])
            ->title($content['title'].' - CREDS');
    }
}
