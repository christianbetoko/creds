<?php

namespace App\Livewire;

use App\Models\Opportunity;
use App\Models\OpportunityType;
use App\Models\StaticPage;
use Livewire\Attributes\Url;

class OpportunitiesPage extends NavigationPage
{
    public string $slug = 'bourses';

    #[Url(as: 'q')]
    public string $search = '';

    public function mount(string $slug): void
    {
        parent::mount($slug);
        $this->slug = $slug;
    }

    public function render()
    {
        $content = StaticPage::contentFor($this->slug);
        $typeIds = OpportunityType::where('page', $this->slug)->where('is_active', true)->pluck('id');
        $type = OpportunityType::where('slug', $this->slug)->first();

        $base = Opportunity::published()->whereIn('opportunity_type_id', $typeIds);

        $term = trim($this->search);

        $filtered = (clone $base)->with('type')->when($term !== '', function ($q) use ($term) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
            $q->where(fn ($w) => $w->where('title', 'like', $like)
                ->orWhere('organisation', 'like', $like)
                ->orWhere('summary', 'like', $like)
                ->orWhere('description', 'like', $like));
        });

        return view('livewire.opportunities-page', [
            'c' => $content,
            'type' => $type,
            'open' => (clone $filtered)->open()->orderByDesc('is_featured')->orderBy('deadline')->orderByDesc('id')->get(),
            'closed' => (clone $filtered)->closed()->orderByDesc('deadline')->limit(12)->get(),
            'siblings' => OpportunityType::where('is_active', true)->whereColumn('slug', 'page')->orderBy('sort_order')->get(),
        ])->title($content['title'].' - CREDS');
    }
}
