<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;

class ActualiteDetailPage extends Component
{
    public Article $article;

    public function mount(string $slug): void
    {
        $this->article = Article::published()->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.actualite-detail-page', [
            ...ActualitesSidebar::data($this->article),
        ])->title($this->article->title.' - CREDS');
    }
}
