<?php

namespace App\Livewire;

use App\Models\StaticPage;

class VisionPage extends NavigationPage
{
    public function render()
    {
        $content = StaticPage::contentFor('vision');

        return view('livewire.vision-page', [
            'c' => $content,
            'visionImage' => StaticPage::imageUrl($content['vision_image']),
        ])->title($content['title'].' - CREDS');
    }
}
