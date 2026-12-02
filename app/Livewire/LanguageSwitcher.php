<?php

namespace App\Livewire;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class LanguageSwitcher extends Component
{
    public string $locale;

    public function mount(): void
    {
        $this->locale = App::getLocale();
    }

    public function setLanguage(string $lang): void
    {
        if (! in_array($lang, ['fr', 'en'], true)) {
            return;
        }

        Session::put('locale', $lang);
        App::setLocale($lang);
        $this->locale = $lang;

        $this->redirect(url()->previous() ?: '/');
    }

    public function render()
    {
        $this->locale = App::getLocale();

        return view('livewire.language-switcher');
    }
}