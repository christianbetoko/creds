<?php

namespace App\Livewire;

use App\Models\StaticPage;

class HistoriquePage extends NavigationPage
{
    public function render()
    {
        $content = StaticPage::contentFor('historique');

        return view('livewire.historique-page', [
            'c' => $content,
            'introImage' => StaticPage::imageUrl($content['intro_image']),
        ])->title($content['title'].' - CREDS');
    }
}
