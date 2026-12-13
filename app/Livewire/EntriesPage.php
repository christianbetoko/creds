<?php

namespace App\Livewire;

use App\Models\Entry;
use App\Models\EntryType;
use App\Models\StaticPage;

class EntriesPage extends NavigationPage
{
    public string $slug = 'etudes';

    public function mount(string $slug): void
    {
        parent::mount($slug);
        $this->slug = $slug;
    }

    // Pages d’une même section (Expertise ou Impact), d’après le fil d’Ariane par défaut.
    private function groupSlugs(): array
    {
        $section = fn (string $slug) => collect(config("entry_pages.{$slug}.fields"))->firstWhere('key', 'breadcrumb_label')['default'] ?? null;
        $mine = $section($this->slug);

        return collect(array_keys(config('entry_pages')))->filter(fn ($s) => $section($s) === $mine)->values()->all();
    }

    public function render()
    {
        $c = StaticPage::contentFor($this->slug);
        $type = EntryType::where('slug', $this->slug)->first();

        $entries = $type
            ? Entry::published()->where('entry_type_id', $type->id)->orderByDesc('is_featured')->latest('happened_at')->latest('id')->get()
            : collect();

        return view('livewire.entries-page', [
            'c' => $c,
            'slug' => $this->slug,
            'entries' => $entries,
            'formKind' => config("entry_pages.{$this->slug}.form_kind"),
            'siblings' => EntryType::where('is_active', true)->whereIn('slug', $this->groupSlugs())->orderBy('sort_order')->get(),
        ])->title($c['title'].' - CREDS');
    }
}
