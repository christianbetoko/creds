<?php

namespace App\Livewire;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\StaticPage;
use Livewire\Attributes\Url;

class FaqPage extends NavigationPage
{
    #[Url(as: 'categorie')]
    public string $category = '';

    #[Url(as: 'q')]
    public string $search = '';

    public function render()
    {
        $content = StaticPage::contentFor('faq');

        $categories = FaqCategory::where('is_active', true)
            ->whereHas('faqs', fn ($q) => $q->where('is_published', true))
            ->orderBy('sort_order')->orderBy('id')->get();

        $term = trim($this->search);

        $faqs = Faq::published()->with('category')
            ->when($this->category !== '' && ctype_digit($this->category), fn ($q) => $q->where('faq_category_id', (int) $this->category))
            ->when($term !== '', function ($q) use ($term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn ($w) => $w->where('question', 'like', $like)->orWhere('answer', 'like', $like));
            })
            ->orderBy('sort_order')->orderBy('id')
            ->get();

        return view('livewire.faq-page', ['c' => $content, 'categories' => $categories, 'faqs' => $faqs])
            ->title($content['title'].' - CREDS');
    }
}
