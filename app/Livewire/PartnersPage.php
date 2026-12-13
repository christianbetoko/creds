<?php

namespace App\Livewire;

use App\Models\Partner;
use App\Models\PartnerCategory;
use App\Models\PartnershipType;
use App\Models\StaticPage;

class PartnersPage extends NavigationPage
{
    public string $slug = '';

    public function mount(string $slug): void
    {
        parent::mount($slug);

        $this->slug = $slug;
    }

    public function render()
    {
        $content = StaticPage::contentFor($this->slug);

        return view('livewire.partners-page', [
            'c' => $content,
            'category' => PartnerCategory::where('slug', $this->slug)->first(),
            'categories' => PartnerCategory::active()->orderBy('sort_order')->orderBy('id')->get(),
            'types' => PartnershipType::active()->orderBy('sort_order')->orderBy('id')->get(),
            'partners' => Partner::active()->where('category', $this->slug)->orderBy('sort_order')->orderBy('id')->get(),
        ])->title($content['title'].' - CREDS');
    }
}
