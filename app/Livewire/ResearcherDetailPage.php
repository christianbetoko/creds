<?php

namespace App\Livewire;

use App\Models\TeamGroup;
use App\Models\TeamMember;
use Livewire\Component;

/** Fiche individuelle d'un chercheur / membre (cahier des charges, PAGE 12). */
class ResearcherDetailPage extends Component
{
    public TeamMember $member;

    public function mount(string $slug): void
    {
        $this->member = TeamMember::active()->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        $m = $this->member;

        return view('livewire.researcher-detail-page', [
            'groupName' => TeamGroup::where('slug', $m->group)->value('name'),
            'programs' => $m->programs()->where('is_published', true)->orderBy('number')->get(),
            'projects' => $m->projects()->where('is_published', true)->latest('start_date')->get(),
            'publications' => $m->publications()->where('is_published', true)->with('type')
                ->orderByDesc('year')->orderByDesc('published_at')->get(),
        ])->title($m->name.' - CREDS');
    }
}
