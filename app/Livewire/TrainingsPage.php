<?php

namespace App\Livewire;

use App\Models\StaticPage;
use App\Models\Training;
use App\Models\TrainingType;
use Livewire\Attributes\Url;

class TrainingsPage extends NavigationPage
{
    public string $slug = 'formations';

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function mount(string $slug): void
    {
        parent::mount($slug);
        $this->slug = $slug;
    }

    public function render()
    {
        $c = StaticPage::contentFor($this->slug);
        $type = TrainingType::where('slug', $this->slug)->first();

        $base = fn () => Training::published()->with('type')
            // La page « formations » regroupe tous les types.
            ->when($this->slug !== 'formations' && $type, fn ($q) => $q->where('training_type_id', $type->id))
            ->when($this->slug !== 'formations' && ! $type, fn ($q) => $q->whereRaw('1 = 0'))
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.addcslashes(trim($this->search), '%_\\').'%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)->orWhere('summary', 'like', $term)->orWhere('location', 'like', $term));
            });

        return view('livewire.trainings-page', [
            'c' => $c,
            'slug' => $this->slug,
            'upcoming' => $base()->upcoming()->orderBy('start_date')->get(),
            'past' => $base()->past()->orderByDesc('start_date')->limit(12)->get(),
            'siblings' => TrainingType::where('is_active', true)->orderBy('sort_order')->get(),
        ])->title($c['title'].' - CREDS');
    }
}
