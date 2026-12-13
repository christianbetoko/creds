<?php

namespace App\Livewire;

use App\Models\Publication;
use Livewire\Component;

class PublicationDetailPage extends Component
{
    public Publication $publication;

    public function mount(string $slug): void
    {
        $this->publication = Publication::published()->with(['type', 'program', 'members' => fn ($q) => $q->where('is_active', true)])->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.publication-detail-page', [
            'related' => Publication::published()
                ->where('id', '!=', $this->publication->id)
                ->where('publication_type_id', $this->publication->publication_type_id)
                ->orderByDesc('year')->limit(3)->get(),
        ])->title($this->publication->title.' - CREDS');
    }
}
