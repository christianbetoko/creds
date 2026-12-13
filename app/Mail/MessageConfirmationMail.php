<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ContactMessage;
class MessageConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;
public $contactMessage;
    /**
     * Create a new message instance.
     */
    public function __construct(ContactMessage $message)
    {
        $this->contactMessage = $message;
        // Mail en file d'attente : on garde la langue du visiteur au moment de l'envoi du formulaire.
        $this->locale(app()->getLocale());
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Confirmation de votre message').' - CREDS',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.message-confirmation-mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
