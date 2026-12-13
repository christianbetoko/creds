<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\EventType;
use App\Models\StaticPage;
use Carbon\Carbon;
use Livewire\Attributes\Url;

class EventsPage extends NavigationPage
{
    public string $slug = '';

    #[Url(as: 'type')]
    public string $type = '';

    public string $month = '';

    public function mount(string $slug): void
    {
        parent::mount($slug);

        $this->slug = $slug;
        $this->month = now()->format('Y-m');
    }

    public function shiftMonth(int $delta): void
    {
        $this->month = $this->monthDate()->addMonths($delta)->format('Y-m');
    }

    public function today(): void
    {
        $this->month = now()->format('Y-m');
    }

    private function monthDate(): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', $this->month.'-01')->startOfMonth();
    }

    private function types()
    {
        $query = EventType::active()->orderBy('sort_order')->orderBy('id');

        return match ($this->slug) {
            'conferences' => $query->where('in_conferences', true)->get(),
            'congres' => $query->where('slug', 'congres')->get(),
            default => $query->get(),
        };
    }

    public function render()
    {
        $content = StaticPage::contentFor($this->slug);
        $types = $this->types();
        $slugs = $types->pluck('slug')->all();
        $selected = in_array($this->type, $slugs, true) ? [$this->type] : $slugs;

        $base = fn () => Event::published()->whereIn('event_type', $selected);

        $upcoming = $base()->upcoming()->orderBy('starts_at')->get();
        $past = $base()->past()->orderByDesc('starts_at')->limit(12)->get();

        $start = $this->monthDate();
        $monthEvents = $base()
            ->whereBetween('starts_at', [$start->copy()->startOfMonth(), $start->copy()->endOfMonth()])
            ->orderBy('starts_at')->get()
            ->groupBy(fn (Event $e) => $e->starts_at->format('Y-m-d'));

        return view('livewire.events-page', [
            'c' => $content,
            'types' => $types,
            'typeMap' => $types->keyBy('slug'),
            'upcoming' => $upcoming,
            'next' => $upcoming->first(),
            'past' => $past,
            'monthStart' => $start,
            'monthEvents' => $monthEvents,
        ])->title($content['title'].' - CREDS');
    }
}
