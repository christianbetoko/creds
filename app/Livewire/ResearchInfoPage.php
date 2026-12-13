<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\StaticPage;

class ResearchInfoPage extends NavigationPage
{
    public string $slug = 'axes-recherche';

    public function mount(string $slug): void
    {
        parent::mount($slug);
        $this->slug = $slug;
    }

    public function render()
    {
        $content = StaticPage::contentFor($this->slug);

        return view('livewire.research-info-page', [
            'c' => $content,
            'programs' => $this->slug === 'equipes-recherche' ? Program::published()->orderBy('sort_order')->get() : collect(),
        ])->title($content['title'].' - CREDS');
    }
}
