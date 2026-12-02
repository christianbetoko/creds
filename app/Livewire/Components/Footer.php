<?php

namespace App\Livewire\Components;

use App\Models\Entreprise;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        $entreprise = Entreprise::query()->first();

        return view('livewire.components.footer', compact('entreprise'));
    }
}
