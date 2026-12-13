<?php

namespace App\Mail;

use App\Models\OpportunityApplication;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OpportunityApplicationMail extends Mailable
{
    use SerializesModels;

    public function __construct(public OpportunityApplication $application, public bool $forTeam = false)
    {
    }

    public function envelope(): Envelope
    {
        $title = $this->application->opportunity?->title;

        return new Envelope(
            subject: $this->forTeam
                ? 'Nouvelle candidature : '.$title
                : __('Candidature reçue').' - CREDS',
            replyTo: $this->forTeam ? [$this->application->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.opportunity-application');
    }
}
