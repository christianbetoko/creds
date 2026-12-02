<?php

namespace App\Livewire;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Slide;
use App\Models\Stat;
use Carbon\Carbon;
#[Title('Accueil - CREDS')]

class HomePage extends Component
{
    public function render()
    {
         Carbon::setLocale('fr');
        $slides = Slide::where('status', true)->get();
        $stats = Stat::where('status', true)->get();
        return view('livewire.home-page', compact('slides', 'stats'));
    }
}
