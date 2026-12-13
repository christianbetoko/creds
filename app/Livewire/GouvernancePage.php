<?php

namespace App\Livewire;

use App\Models\StaticPage;

class GouvernancePage extends NavigationPage
{
    public function render()
    {
        $content = StaticPage::contentFor('gouvernance');

        return view('livewire.gouvernance-page', [
            'c' => $content,
            'introImage' => StaticPage::imageUrl($content['intro_image']),
            'orgImage' => StaticPage::imageUrl($content['org_image']),
        ])->title($content['title'].' - CREDS');
    }
}
