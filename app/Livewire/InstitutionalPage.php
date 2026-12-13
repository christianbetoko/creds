<?php

namespace App\Livewire;

use App\Models\DocumentType;
use App\Models\Entry;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResourceDocument;
use App\Models\StaticPage;
use App\Models\TeamMember;
use App\Models\Training;
use App\Models\TrainingRegistration;
use Livewire\Component;

/**
 * Pages institutionnelles complémentaires (config/institutional_pages.php) :
 * Pertinence pour la RDC, Conseil scientifique, Impact, Mobilisation des ressources, Rapport annuel.
 */
class InstitutionalPage extends Component
{
    public const PAGES = ['pertinence-rdc', 'programme-action', 'conseil-scientifique', 'impact', 'mobilisation-ressources', 'rapport-annuel'];

    public string $slug = '';

    public function mount(string $slug): void
    {
        abort_unless(in_array($slug, self::PAGES, true), 404);

        $this->slug = $slug;
    }

    public function render()
    {
        $c = StaticPage::contentFor($this->slug);

        $data = match ($this->slug) {
            'conseil-scientifique' => [
                'members' => TeamMember::active()->where('group', 'conseil_scientifique')->orderBy('sort_order')->get(),
            ],
            'impact' => [
                'live' => $this->liveIndicators(),
                'stories' => Entry::published()->whereHas('type', fn ($q) => $q->where('slug', 'histoires-impact'))
                    ->latest('happened_at')->limit(3)->get(),
                'report' => $this->annualReports()->first(),
            ],
            'mobilisation-ressources' => [
                'calls' => Opportunity::published()->open()
                    ->whereHas('type', fn ($q) => $q->where('slug', 'appels-projets'))
                    ->orderBy('deadline')->limit(6)->get(),
            ],
            'rapport-annuel' => [
                'reports' => $this->annualReports(),
            ],
            default => [],
        };

        return view('livewire.institutional.'.$this->slug, ['c' => $c] + $data)
            ->title($c['title'].' - CREDS');
    }

    /** Documents classés dans la section « Rapports annuels » de la bibliothèque. */
    private function annualReports()
    {
        $types = DocumentType::where('section', 'rapports-annuels')->pluck('slug');

        return ResourceDocument::published()->whereIn('type', $types)
            ->orderByDesc('year')->orderByDesc('id')->get();
    }

    /** Indicateurs calculés à partir des contenus publiés (PAGE 40). */
    private function liveIndicators(): array
    {
        $impactTypes = ['recherche-action', 'savoirs-endogenes', 'sensibilisation', 'politiques-publiques', 'histoires-impact'];

        return [
            ['ri-book-open-line', Publication::published()->count(), __('Publications'), route('navigation.articles')],
            ['ri-flask-line', Project::published()->count(), __('Projets de recherche'), route('navigation.projets')],
            ['ri-user-star-line', TeamMember::active()->where('group', 'chercheur')->count(), __('Chercheurs'), route('navigation.chercheurs')],
            ['ri-graduation-cap-line', Training::published()->count(), __('Formations proposées'), route('navigation.formations')],
            ['ri-user-add-line', TrainingRegistration::count(), __('Inscriptions aux formations'), null],
            ['ri-calendar-event-line', Event::published()->past()->count(), __('Événements organisés'), route('navigation.agenda')],
            ['ri-community-line', Entry::published()->whereHas('type', fn ($q) => $q->whereIn('slug', $impactTypes))->count(), __('Actions communautaires et d’impact'), route('navigation.recherche-action')],
            ['ri-shake-hands-line', Partner::active()->count(), __('Partenaires'), route('universites')],
        ];
    }
}
