<?php

namespace App\Livewire;

use App\Models\Entry;
use Livewire\Component;

class EntryDetailPage extends Component
{
    public Entry $entry;

    public function mount(string $slug): void
    {
        $this->entry = Entry::published()->with('type')->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.entry-detail-page')->title($this->entry->title.' - CREDS');
    }
}
