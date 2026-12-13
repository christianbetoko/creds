<?php

namespace App\Livewire\Concerns;

use App\Mail\SubmissionMail;
use App\Models\Entreprise;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

trait SendsSubmissionMails
{
    /**
     * Envoie la confirmation au visiteur puis la notification à l'équipe ;
     * un échec d'envoi est journalisé sans bloquer l'enregistrement.
     *
     * @param  array<int, string>  $visitorLines
     * @param  array<int, string>  $teamLines
     */
    protected function sendSubmissionMails(string $visitorEmail, string $visitorSubject, string $visitorHeading, array $visitorLines, string $teamSubject, string $teamHeading, array $teamLines): void
    {
        try {
            Mail::to($visitorEmail)->send(new SubmissionMail($visitorSubject, $visitorHeading, $visitorLines));
        } catch (\Throwable $e) {
            Log::error('Échec de l’e-mail de confirmation : '.$e->getMessage());
        }

        $team = Entreprise::first()?->email;

        if (! filled($team)) {
            Log::warning('Aucune adresse e-mail d’entreprise configurée pour recevoir les notifications.');

            return;
        }

        try {
            Mail::to($team)->send(new SubmissionMail($teamSubject, $teamHeading, $teamLines, $visitorEmail));
        } catch (\Throwable $e) {
            Log::error('Échec de la notification à l’équipe : '.$e->getMessage());
        }
    }
}
