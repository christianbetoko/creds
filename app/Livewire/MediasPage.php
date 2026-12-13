<?php

namespace App\Livewire;

use App\Models\MediaItem;
use App\Models\MediaType;
use App\Models\StaticPage;
use Livewire\Attributes\Url;

class MediasPage extends NavigationPage
{
    #[Url(as: 'type')]
    public string $type = '';

    public function render()
    {
        $content = StaticPage::contentFor('medias');
        $types = MediaType::map(true);
        $selected = array_key_exists($this->type, $types) ? $this->type : null;

        $items = MediaItem::published()
            ->when($selected, fn ($q) => $q->where('type', $selected))
            ->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id')
            ->get();

        return view('livewire.medias-page', [
            'c' => $content,
            'types' => $types,
            'items' => $items,
        ])->title($content['title'].' - CREDS');
    }
}
