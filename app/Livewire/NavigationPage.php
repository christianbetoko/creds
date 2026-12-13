<?php

namespace App\Livewire;

use Livewire\Component;

class NavigationPage extends Component
{
    public array $page;

    public function mount(string $slug): void
    {
        $page = config("navigation.{$slug}");

        abort_unless(\is_array($page), 404);

        $this->page = \App\Support\Locale::translateArray($page);
    }

    public function render()
    {
        return view('livewire.navigation-page')
            ->title($this->page['title'].' - CREDS');
    }
}
