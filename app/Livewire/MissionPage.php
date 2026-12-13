<?php

namespace App\Livewire;

use App\Models\StaticPage;

class MissionPage extends NavigationPage
{
    public function render()
    {
        $content = StaticPage::contentFor('mission');

        return view('livewire.mission-page', [
            'c' => $content,
            'missionImage' => StaticPage::imageUrl($content['mission_image']),
        ])->title($content['title'].' - CREDS');
    }
}
