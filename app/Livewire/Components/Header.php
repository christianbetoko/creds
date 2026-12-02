<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Entreprise;
use Carbon\Carbon;
class Header extends Component
{
    public function render()
    {
        Carbon::setLocale('fr');
        $entreprise = Entreprise::first();
        return view('livewire.components.header', compact('entreprise'));
    }
}
