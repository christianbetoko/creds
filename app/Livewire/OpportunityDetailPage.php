<?php

namespace App\Livewire;

use App\Models\Opportunity;
use Livewire\Component;

class OpportunityDetailPage extends Component
{
    public Opportunity $opportunity;

    public function mount(string $slug): void
    {
        $this->opportunity = Opportunity::published()->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.opportunity-detail-page', [
            'related' => Opportunity::published()->open()
                ->where('id', '!=', $this->opportunity->id)
                ->orderBy('deadline')->limit(3)->get(),
        ])->title($this->opportunity->title.' - CREDS');
    }
}
