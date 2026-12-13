<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\Project;
use App\Models\StaticPage;
use Livewire\Attributes\Url;

class ProjectsPage extends NavigationPage
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'statut', except: '')]
    public string $status = '';

    #[Url(as: 'programme', except: '')]
    public string $program = '';

    public function updated(): void
    {
        // Les filtres se recalculent dans render().
    }

    public function render()
    {
        $c = StaticPage::contentFor('projets');

        $projects = Project::published()->with('program')
            ->when($this->status !== '' && isset(Project::STATUSES[$this->status]), fn ($q) => $q->where('status', $this->status))
            ->when($this->program !== '', fn ($q) => $q->where('program_id', (int) $this->program))
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.addcslashes(trim($this->search), '%_\\').'%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('summary', 'like', $term)->orWhere('location', 'like', $term));
            })
            ->orderByDesc('is_featured')->latest('start_date')->latest('id')->get();

        return view('livewire.projects-page', [
            'c' => $c,
            'projects' => $projects,
            'programs' => Program::published()->orderBy('sort_order')->get(),
        ])->title($c['title'].' - CREDS');
    }
}
