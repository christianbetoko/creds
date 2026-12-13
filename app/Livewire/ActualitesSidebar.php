<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\ArticleCategory;

class ActualitesSidebar
{
    public static function data(?Article $except = null): array
    {
        $categories = ArticleCategory::active()->ordered()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->get()
            ->filter(fn (ArticleCategory $c) => $c->articles_count > 0)
            ->map(fn (ArticleCategory $c) => ['category' => $c, 'total' => $c->articles_count]);

        $recent = Article::published()
            ->when($except, fn ($q) => $q->whereKeyNot($except->getKey()))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return ['categories' => $categories, 'recent' => $recent];
    }
}
