<?php

namespace App\Livewire;

use App\Models\Training;
use Livewire\Component;

class TrainingDetailPage extends Component
{
    public Training $training;

    public function mount(string $slug): void
    {
        $this->training = Training::published()->with('type')->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.training-detail-page')->title($this->training->title.' - CREDS');
    }
}
