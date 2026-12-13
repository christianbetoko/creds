<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryAlbum extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'slug', 'description', 'cover', 'album_date', 'photos', 'videos', 'sort_order', 'is_published',
    ];

    protected $casts = [
        'album_date' => 'date',
        'photos' => 'array',
        'videos' => 'array',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function photoUrls(): array
    {
        return collect($this->photos ?? [])->map(fn ($p) => asset('storage/'.$p))->all();
    }

    public function coverUrl(): ?string
    {
        $path = $this->cover ?: ($this->photos[0] ?? null);

        return $path ? asset('storage/'.$path) : null;
    }

    public function mediaCount(): int
    {
        return count($this->photos ?? []) + count($this->videos ?? []);
    }

    public static function youtubeId(?string $url): ?string
    {
        if ($url && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $url, $m)) {
            return $m[1];
        }

        return null;
    }
}
