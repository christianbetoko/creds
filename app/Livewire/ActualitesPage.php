<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\ArticleCategory;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ActualitesPage extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $category = $this->category !== ''
            ? ArticleCategory::active()->where('slug', $this->category)->first()
            : null;
        $search = trim($this->search);

        $articles = Article::published()
            ->with('category')
            ->when($category, fn ($q) => $q->where('article_category_id', $category->id))
            ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                $term = '%'.addcslashes($search, '%_\\').'%';
                $q->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('content', 'like', $term);
            }))
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('livewire.actualites-page', [
            'articles' => $articles,
            'activeCategory' => $category,
            ...ActualitesSidebar::data(),
        ])->title(__('Actualités & Médias').' - CREDS');
    }
}
