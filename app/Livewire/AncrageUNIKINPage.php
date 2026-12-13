<?php

namespace App\Livewire;

use App\Models\StaticPage;

class AncrageUNIKINPage extends NavigationPage
{
    public function render()
    {
        $content = StaticPage::contentFor('ancrage-unikin');

        return view('livewire.ancrage-unikin-page', [
            'c' => $content,
            'introImage' => StaticPage::imageUrl($content['intro_image']),
        ])->title($content['title'].' - CREDS');
    }
}
