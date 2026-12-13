<?php

namespace App\Livewire;

use App\Models\GalleryAlbum;
use App\Models\StaticPage;
use Livewire\Attributes\Url;

class GaleriePage extends NavigationPage
{
    #[Url(as: 'album')]
    public string $album = '';

    public function render()
    {
        $content = StaticPage::contentFor('galerie');
        $albums = GalleryAlbum::published()->orderBy('sort_order')->orderByDesc('album_date')->orderByDesc('id')->get();
        $current = $this->album !== '' ? $albums->firstWhere('slug', $this->album) : null;

        return view('livewire.galerie-page', [
            'c' => $content,
            'albums' => $albums,
            'current' => $current,
        ])->title($content['title'].' - CREDS');
    }
}
