<?php

namespace App\Livewire;

use App\Models\DocumentType;
use App\Models\ResourceDocument;
use App\Models\StaticPage;
use Livewire\Attributes\Url;

class ResourcesPage extends NavigationPage
{
    public const SLUGS = ['bibliotheque', 'documents', 'rapports-annuels', 'donnees'];

    public string $slug = 'bibliotheque';

    public function mount(string $slug): void
    {
        parent::mount($slug);
        $this->slug = in_array($slug, self::SLUGS, true) ? $slug : 'bibliotheque';
    }

    #[Url(as: 'type')]
    public string $type = '';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'annee')]
    public string $year = '';

    public function render()
    {
        $slug = $this->slug;
        $content = StaticPage::contentFor($slug);

        $typeRows = DocumentType::where('is_active', true)
            ->when($slug !== 'bibliotheque', fn ($q) => $q->where('section', $slug))
            ->orderBy('sort_order')->orderBy('id')->get();
        $scope = $slug === 'bibliotheque' ? null : $typeRows->pluck('slug')->all();
        $types = $typeRows->mapWithKeys(fn ($t) => [$t->slug => [$t->name, $t->icon]])->all();

        $base = ResourceDocument::published()->when($scope !== null, fn ($q) => $q->whereIn('type', $scope));
        $years = (clone $base)->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');

        $term = trim($this->search);

        $items = (clone $base)
            ->when(array_key_exists($this->type, $types), fn ($q) => $q->where('type', $this->type))
            ->when($this->year !== '' && ctype_digit($this->year), fn ($q) => $q->where('year', (int) $this->year))
            ->when($term !== '', function ($q) use ($term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn ($w) => $w->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('author', 'like', $like));
            })
            ->orderByDesc('is_featured')->orderByDesc('year')->orderByDesc('id')
            ->get();

        return view('livewire.resources-page', [
            'c' => $content,
            'types' => $types,
            'years' => $years,
            'items' => $items,
            'showTypes' => count($types) > 1,
        ])->title($content['title'].' - CREDS');
    }
}
