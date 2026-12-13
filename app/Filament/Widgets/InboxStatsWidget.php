<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ArticleComments\ArticleCommentResource;
use App\Filament\Resources\CollaborationRequests\CollaborationRequestResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\EventRegistrations\EventRegistrationResource;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Filament\Resources\OpportunityApplications\OpportunityApplicationResource;
use App\Filament\Resources\TrainingRegistrations\TrainingRegistrationResource;
use App\Filament\Widgets\Concerns\BuildsResourceStats;
use App\Models\ArticleComment;
use App\Models\CollaborationRequest;
use App\Models\ContactMessage;
use App\Models\EventRegistration;
use App\Models\MembershipApplication;
use App\Models\OpportunityApplication;
use App\Models\TrainingRegistration;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

/** Tout ce qui attend une réponse de l'équipe, avec le volume reçu sur 30 jours. */
class InboxStatsWidget extends StatsOverviewWidget
{
    use BuildsResourceStats;

    protected static ?int $sort = 1;

    protected ?string $heading = 'À traiter';

    protected ?string $description = 'Demandes des visiteurs en attente de réponse. Cliquez sur une carte pour ouvrir la liste.';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        return $this->visible([
            $this->pending(ContactMessageResource::class, 'Messages de contact', ContactMessage::query(), fn ($q) => $q->where('status', 'new')),
            $this->pending(MembershipApplicationResource::class, 'Demandes d’adhésion', MembershipApplication::query(), fn ($q) => $q->where('status', 'new')),
            $this->pending(CollaborationRequestResource::class, 'Demandes de collaboration', CollaborationRequest::query(), fn ($q) => $q->where('status', 'pending')),
            $this->pending(OpportunityApplicationResource::class, 'Candidatures', OpportunityApplication::query(), fn ($q) => $q->where('status', 'pending')),
            $this->pending(EventRegistrationResource::class, 'Inscriptions aux événements', EventRegistration::query(), fn ($q) => $q->where('status', 'pending')),
            $this->pending(TrainingRegistrationResource::class, 'Inscriptions aux formations', TrainingRegistration::query(), fn ($q) => $q->where('status', 'pending')),
            $this->pending(ArticleCommentResource::class, 'Commentaires à modérer', ArticleComment::query(), fn ($q) => $q->where('is_approved', false)),
        ]);
    }

    /**
     * @param  class-string  $resource
     * @param  callable(Builder): Builder  $pendingScope
     */
    private function pending(string $resource, string $label, Builder $query, callable $pendingScope): ?Stat
    {
        $pending = $pendingScope(clone $query)->count();
        $stat = $this->resourceStat($resource, $label, $pending);

        if (! $stat) {
            return null;
        }

        $received = (clone $query)->where('created_at', '>=', now()->subDays(30))->count();

        return $stat
            ->description(self::number($received).' reçu'.($received > 1 ? 's' : '').' sur 30 jours')
            ->descriptionIcon($pending > 0 ? 'heroicon-m-bell-alert' : 'heroicon-m-check-circle')
            ->color($pending > 0 ? 'warning' : 'success');
    }
}
