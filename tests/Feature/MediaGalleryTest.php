<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_medias_page_lists_published_and_filters_by_type(): void
    {
        $this->get(route('navigation.medias'))->assertOk()->assertSee('seront publiés prochainement');

        MediaItem::create(['type' => 'communique', 'title' => 'Communiqué Alpha', 'is_published' => true]);
        MediaItem::create(['type' => 'video', 'title' => 'Vidéo Beta', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'is_published' => true]);
        MediaItem::create(['type' => 'video', 'title' => 'Brouillon Gamma', 'is_published' => false]);

        $this->get(route('navigation.medias'))->assertOk()
            ->assertSee('Communiqué Alpha')->assertSee('Vidéo Beta')->assertSee('img.youtube.com/vi/dQw4w9WgXcQ')
            ->assertDontSee('Brouillon Gamma');

        $this->get(route('navigation.medias', ['type' => 'video']))->assertOk()
            ->assertSee('Vidéo Beta')->assertDontSee('Communiqué Alpha');
    }

    public function test_galerie_shows_albums_and_selected_album_photos(): void
    {
        $this->get(route('navigation.galerie'))->assertOk()->assertSee('seront publiés prochainement');

        GalleryAlbum::create(['title' => 'Album Congrès', 'slug' => 'album-congres', 'photos' => ['gallery/photos/a.jpg'], 'is_published' => true]);
        GalleryAlbum::create(['title' => 'Album Caché', 'slug' => 'cache', 'is_published' => false]);

        $this->get(route('navigation.galerie'))->assertOk()->assertSee('Album Congrès')->assertDontSee('Album Caché');
        $this->get(route('navigation.galerie', ['album' => 'album-congres']))->assertOk()
            ->assertSee('gallery/photos/a.jpg');
    }
}
