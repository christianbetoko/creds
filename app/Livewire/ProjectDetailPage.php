<?php

namespace App\Livewire;

use App\Models\Project;
use Livewire\Component;

class ProjectDetailPage extends Component
{
    public Project $project;

    public function mount(string $slug): void
    {
        $this->project = Project::published()->with('program')->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.project-detail-page')->title($this->project->title.' - CREDS');
    }
}
