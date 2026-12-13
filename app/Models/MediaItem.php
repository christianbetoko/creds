<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MediaItem extends Model
{
    use HasTranslations;

    protected $fillable = [
        'type', 'title', 'summary', 'source', 'url', 'file', 'image',
        'published_at', 'is_featured', 'is_published',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function typeLabel(): string
    {
        return MediaType::map()[$this->type][0] ?? $this->type;
    }

    public function typeIcon(): string
    {
        return MediaType::map()[$this->type][1] ?? 'ri-file-line';
    }

    public function imageUrl(): ?string
    {
        if ($this->image) {
            return asset('storage/'.$this->image);
        }

        return $this->youtubeId() ? 'https://img.youtube.com/vi/'.$this->youtubeId().'/hqdefault.jpg' : null;
    }

    public function fileUrl(): ?string
    {
        return $this->file ? asset('storage/'.$this->file) : null;
    }

    public function youtubeId(): ?string
    {
        if ($this->url && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([\w-]{11})~', $this->url, $m)) {
            return $m[1];
        }

        return null;
    }

    public function targetUrl(): ?string
    {
        return $this->url ?: $this->fileUrl();
    }
}
