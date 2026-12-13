<?php

namespace App\Livewire;

use App\Models\StaticPage;
use App\Models\TeamMember;

class EquipePage extends NavigationPage
{
    public function render()
    {
        $content = StaticPage::contentFor('equipe');

        $members = TeamMember::active()->orderBy('sort_order')->orderBy('id')->get()->groupBy('group');

        return view('livewire.equipe-page', [
            'c' => $content,
            'members' => $members,
        ])->title($content['title'].' - CREDS');
    }
}
