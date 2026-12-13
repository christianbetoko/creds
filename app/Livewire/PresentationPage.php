<?php

namespace App\Livewire;

use App\Models\Entreprise;
use App\Models\StaticPage;

class PresentationPage extends NavigationPage
{
    public function render()
    {
        $entreprise = Entreprise::query()->first();
        $content = StaticPage::contentFor('presentation');

        return view('livewire.presentation-page', [
            'entreprise' => $entreprise,
            'c' => $content,
            'identityImage' => StaticPage::imageUrl($content['identity_image']),
            'contextImage' => StaticPage::imageUrl($content['context_image']),
            'presentationUrl' => filled($entreprise?->presentation_file)
                ? asset('storage/'.$entreprise->presentation_file)
                : null,
            'values' => $content['values'],
        ])->title($content['title'].' - CREDS');
    }
}
