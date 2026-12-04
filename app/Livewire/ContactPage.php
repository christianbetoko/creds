<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Entreprise;
use Carbon\Carbon;

#[Title('Contact - CREDS')]

class ContactPage extends Component
{
    public function render()
    {
         Carbon::setLocale('fr');
        $entreprise = Entreprise::first();
        return view('livewire.contact-page', compact('entreprise'));
    }
}
