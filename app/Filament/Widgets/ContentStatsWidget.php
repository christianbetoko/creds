<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Entries\EntryResource;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\MediaItems\MediaItemResource;
use App\Filament\Resources\Opportunities\OpportunityResource;
use App\Filament\Resources\Partners\PartnerResource;
use App\Filament\Resources\Programs\ProgramResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Publications\PublicationResource;
use App\Filament\Resources\ResourceDocuments\ResourceDocumentResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Filament\Resources\Trainings\TrainingResource;
use App\Filament\Widgets\Concerns\BuildsResourceStats;
use App\Models\Article;
use App\Models\Entry;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use App\Models\Opportunity;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResourceDocument;
use App\Models\TeamMember;
use App\Models\Training;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

/** Contenus du site : ce qui est en ligne, les brouillons et ce qui arrive. */
class ContentStatsWidget extends StatsOverviewWidget
{
    use BuildsResourceStats;

    protected static ?int $sort = 5;

    protected ?string $heading = 'Contenus du site';

    protected ?string $description = 'Nombre de fiches en ligne dans chaque rubrique.';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $today = now()->toDateString();

        return $this->visible([
            $this->published(ArticleResource::class, 'Actualités', Article::class)
                ?->description($this->drafts(Article::class).' · '.self::number(Article::where('is_published', true)->where('published_at', '>=', now()->subDays(30))->count()).' ce mois'),
            $this->published(EventResource::class, 'Événements', Event::class)
                ?->description(self::number(Event::where('is_published', true)->where('starts_at', '>=', now())->count()).' à venir · '.$this->drafts(Event::class)),
            $this->published(TrainingResource::class, 'Formations', Training::class)
                ?->description(self::number(Training::where('is_published', true)->whereDate('start_date', '>=', $today)->count()).' à venir · '.$this->drafts(Training::class)),
            $this->published(OpportunityResource::class, 'Opportunités', Opportunity::class)
                ?->description(self::number(Opportunity::where('is_published', true)->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', $today))->count()).' ouvertes · '.$this->drafts(Opportunity::class)),
            $this->published(PublicationResource::class, 'Publications', Publication::class)
                ?->description(self::number((int) Publication::sum('downloads')).' téléchargements · '.$this->drafts(Publication::class)),
            $this->published(ProgramResource::class, 'Programmes scientifiques', Program::class)
                ?->description($this->drafts(Program::class)),
            $this->published(ProjectResource::class, 'Projets de recherche', Project::class)
                ?->description($this->drafts(Project::class)),
            $this->published(EntryResource::class, 'Réalisations', Entry::class)
                ?->description($this->drafts(Entry::class)),
            $this->published(ResourceDocumentResource::class, 'Bibliothèque', ResourceDocument::class)
                ?->description(self::number((int) ResourceDocument::sum('downloads')).' téléchargements · '.$this->drafts(ResourceDocument::class)),
            $this->published(MediaItemResource::class, 'Médias', MediaItem::class)
                ?->description(self::number(GalleryAlbum::where('is_published', true)->count()).' albums photo en ligne'),
            $this->active(TeamMemberResource::class, 'Membres de l’équipe', TeamMember::class),
            $this->active(PartnerResource::class, 'Partenaires', Partner::class),
        ]);
    }

    /** @param  class-string<Model>  $model */
    private function published(string $resource, string $label, string $model): ?Stat
    {
        return $this->resourceStat($resource, $label, $model::where('is_published', true)->count())
            ?->color('primary');
    }

    /** @param  class-string<Model>  $model */
    private function active(string $resource, string $label, string $model): ?Stat
    {
        $inactive = $model::where('is_active', false)->count();

        return $this->resourceStat($resource, $label, $model::where('is_active', true)->count())
            ?->description($inactive ? self::number($inactive).' masqué'.($inactive > 1 ? 's' : '') : 'Tous visibles')
            ->color('primary');
    }

    /** @param  class-string<Model>  $model */
    private function drafts(string $model): string
    {
        $drafts = $model::where('is_published', false)->count();

        return $drafts ? self::number($drafts).' brouillon'.($drafts > 1 ? 's' : '') : 'aucun brouillon';
    }
}
