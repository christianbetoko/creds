<?php

namespace App\Livewire;

use App\Models\Entreprise;

class PresentationPage extends NavigationPage
{
    public function render()
    {
        return view('livewire.presentation-page', [
            'entreprise' => Entreprise::query()->first(),
            'page' => $this->page,
        ])->title($this->page['title'].' - CREDS');
    }
}
