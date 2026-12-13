<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CollaborationRequests\CollaborationRequestResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\EventRegistrations\EventRegistrationResource;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Filament\Resources\OpportunityApplications\OpportunityApplicationResource;
use App\Filament\Resources\TrainingRegistrations\TrainingRegistrationResource;
use App\Models\CollaborationRequest;
use App\Models\ContactMessage;
use App\Models\EventRegistration;
use App\Models\MembershipApplication;
use App\Models\NewsletterSubscriber;
use App\Models\OpportunityApplication;
use App\Models\TrainingRegistration;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

/** Demandes reçues des visiteurs, mois par mois (seulement les rubriques accessibles au rôle). */
class RequestsChartWidget extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Demandes reçues par mois';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '6';

    /** Libellé => [ressource, modèle, couleur]. */
    private const SERIES = [
        'Messages de contact' => [ContactMessageResource::class, ContactMessage::class, '#f59e0b'],
        'Adhésions' => [MembershipApplicationResource::class, MembershipApplication::class, '#10b981'],
        'Collaborations' => [CollaborationRequestResource::class, CollaborationRequest::class, '#6366f1'],
        'Candidatures' => [OpportunityApplicationResource::class, OpportunityApplication::class, '#ec4899'],
        'Inscriptions événements' => [EventRegistrationResource::class, EventRegistration::class, '#0ea5e9'],
        'Inscriptions formations' => [TrainingRegistrationResource::class, TrainingRegistration::class, '#8b5cf6'],
        'Abonnés newsletter' => [NewsletterSubscriberResource::class, NewsletterSubscriber::class, '#64748b'],
    ];

    public static function canView(): bool
    {
        foreach (self::SERIES as [$resource]) {
            if ($resource::canViewAny()) {
                return true;
            }
        }

        return false;
    }

    protected function getFilters(): ?array
    {
        return ['6' => '6 mois', '12' => '12 mois'];
    }

    protected function getData(): array
    {
        $months = collect(range((int) ($this->filter ?: 6) - 1, 0))
            ->map(fn (int $ago) => now()->startOfMonth()->subMonths($ago));

        $datasets = [];
        foreach (self::SERIES as $label => [$resource, $model, $color]) {
            if (! $resource::canViewAny()) {
                continue;
            }

            $datasets[] = [
                'label' => $label,
                'data' => $months->map(fn (Carbon $month) => $model::whereBetween('created_at', [$month, $month->copy()->endOfMonth()])->count())->all(),
                'backgroundColor' => $color,
                'borderColor' => $color,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $months->map(fn (Carbon $month) => ucfirst($month->locale('fr')->translatedFormat('M Y')))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
