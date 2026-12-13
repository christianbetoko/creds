<?php

namespace App\Livewire;

use App\Models\StaticPage;
use App\Models\TeamMember;
use Livewire\Attributes\Url;

class ResearchersPage extends NavigationPage
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function render()
    {
        $c = StaticPage::contentFor('chercheurs');

        $members = TeamMember::active()->where('group', 'chercheur')
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.addcslashes(trim($this->search), '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('expertise', 'like', $term)->orWhere('institution', 'like', $term)->orWhere('grade', 'like', $term)->orWhere('qualification', 'like', $term));
            })
            ->orderBy('sort_order')->orderBy('id')->get();

        return view('livewire.researchers-page', ['c' => $c, 'members' => $members])->title($c['title'].' - CREDS');
    }
}
