<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\StaticPage;

class ProgramsPage extends NavigationPage
{
    public function render()
    {
        $c = StaticPage::contentFor('programmes');

        return view('livewire.programs-page', [
            'c' => $c,
            'programs' => Program::published()->withCount(['projects' => fn ($q) => $q->where('is_published', true)])
                ->orderBy('sort_order')->orderBy('number')->get(),
        ])->title($c['title'].' - CREDS');
    }
}
