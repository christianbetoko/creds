<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Entreprise;
class Header extends Component
{
    public function render()
    {
        $entreprise = Entreprise::first();
        return view('livewire.components.header', compact('entreprise'));
    }
}
