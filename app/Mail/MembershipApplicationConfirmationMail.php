<?php

namespace App\Mail;

use App\Models\MembershipApplication;
use Barryvdh\DomPDF\Facade\Pdf;
use DateTimeInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MembershipApplicationConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly MembershipApplication $application) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Confirmation de votre demande d’adhésion').' - CREDS');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.membership-application-confirmation',
            with: ['trackingNumber' => $this->trackingNumber()],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn (): string => $this->confirmationPdf(),
                'confirmation-'.$this->trackingNumber().'.pdf',
            )->withMime('application/pdf'),
        ];
    }

    public function trackingNumber(): string
    {
        return 'CREDS-ADH-'.str_pad((string) $this->application->getKey(), 6, '0', STR_PAD_LEFT);
    }

    private function confirmationPdf(): string
    {
        $qrCode = QrCode::format('svg')
            ->size(180)
            ->margin(1)
            ->generate($this->trackingNumber());

        $candidateType = (string) $this->application->getAttribute('candidate_type');
        $membershipCategory = (string) $this->application->getAttribute('membership_category');
        $expertiseAreas = $this->application->getAttribute('expertise_areas');
        $createdAt = $this->application->getAttribute('created_at');

        return Pdf::loadView('emails.membership-application-confirmation-pdf', [
            'application' => $this->application,
            'candidateTypeLabel' => __(MembershipApplication::CANDIDATE_TYPES[$candidateType] ?? (string) $candidateType),
            'membershipCategoryLabel' => __(MembershipApplication::MEMBERSHIP_CATEGORIES[$membershipCategory] ?? (string) $membershipCategory),
            'expertiseAreaLabels' => array_map(
                static fn (string $area): string => __(MembershipApplication::EXPERTISE_AREAS[$area] ?? $area),
                \is_array($expertiseAreas) ? $expertiseAreas : [],
            ),
            'createdAt' => $createdAt instanceof DateTimeInterface ? $createdAt->format('d/m/Y à H:i') : null,
            'trackingNumber' => $this->trackingNumber(),
            'qrCodeDataUri' => 'data:image/svg+xml;base64,'.base64_encode((string) $qrCode),
        ])->setPaper('a4')->output();
    }
}
