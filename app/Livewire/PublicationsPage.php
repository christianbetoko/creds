<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\Publication;
use App\Models\PublicationType;
use App\Models\StaticPage;
use App\Models\TeamMember;
use Livewire\Attributes\Url;

class PublicationsPage extends NavigationPage
{
    public string $slug = 'articles';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'annee')]
    public string $year = '';

    #[Url(as: 'programme')]
    public string $program = '';

    #[Url(as: 'auteur')]
    public string $author = '';

    public function mount(string $slug): void
    {
        parent::mount($slug);
        $this->slug = $slug;
    }

    public function render()
    {
        $content = StaticPage::contentFor($this->slug);
        $typeIds = PublicationType::where('page', $this->slug)->where('is_active', true)->pluck('id');
        $type = PublicationType::where('slug', $this->slug)->first();

        $base = Publication::published()->whereIn('publication_type_id', $typeIds);

        $years = (clone $base)->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year');
        $term = trim($this->search);

        $items = (clone $base)
            ->with(['type', 'program'])
            ->when($this->year !== '' && ctype_digit($this->year), fn ($q) => $q->where('year', (int) $this->year))
            ->when($this->program !== '' && ctype_digit($this->program), fn ($q) => $q->where('program_id', (int) $this->program))
            ->when($this->author !== '' && ctype_digit($this->author), fn ($q) => $q->whereHas('members', fn ($m) => $m->whereKey((int) $this->author)))
            ->when($term !== '', function ($q) use ($term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn ($w) => $w->where('title', 'like', $like)
                    ->orWhere('authors', 'like', $like)
                    ->orWhere('keywords', 'like', $like)
                    ->orWhere('abstract', 'like', $like));
            })
            ->orderByDesc('is_featured')->orderByDesc('year')->orderByDesc('id')
            ->get();

        return view('livewire.publications-page', [
            'c' => $content,
            'type' => $type,
            'years' => $years,
            // Filtres programme et auteur (PAGE 41) : seulement les valeurs ayant des publications dans cette rubrique.
            'programs' => Program::published()->whereIn('id', (clone $base)->whereNotNull('program_id')->select('program_id'))
                ->orderBy('number')->get(['id', 'number', 'title']),
            'authors' => TeamMember::active()->whereHas('publications', fn ($q) => $q->whereIn('publications.id', (clone $base)->select('publications.id')))
                ->orderBy('name')->get(['id', 'name']),
            'items' => $items,
            'siblings' => PublicationType::where('is_active', true)->whereColumn('slug', 'page')->orderBy('sort_order')->get(),
        ])->title($content['title'].' - CREDS');
    }
}
