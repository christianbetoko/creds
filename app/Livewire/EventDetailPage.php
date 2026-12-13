<?php

namespace App\Livewire;

use App\Models\Event;
use Livewire\Component;

class EventDetailPage extends Component
{
    public Event $event;

    public function mount(string $slug): void
    {
        $this->event = Event::published()->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.event-detail-page', [
            'typeModel' => $this->event->type,
            'related' => Event::published()->upcoming()
                ->where('id', '!=', $this->event->id)
                ->orderBy('starts_at')->limit(3)->get(),
        ])->title($this->event->title.' - CREDS');
    }
}
