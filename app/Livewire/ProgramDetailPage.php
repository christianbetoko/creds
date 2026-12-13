<?php

namespace App\Livewire;

use App\Models\Program;
use Livewire\Component;

class ProgramDetailPage extends Component
{
    public Program $program;

    public function mount(string $slug): void
    {
        $this->program = Program::published()->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.program-detail-page', [
            'projects' => $this->program->projects()->where('is_published', true)->latest('start_date')->get(),
            'members' => $this->program->members()->where('is_active', true)->orderBy('sort_order')->get(),
            'publications' => $this->program->publications()->where('is_published', true)->with('type')
                ->orderByDesc('year')->orderByDesc('id')->limit(6)->get(),
        ])->title($this->program->title.' - CREDS');
    }
}
