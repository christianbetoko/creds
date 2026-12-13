<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Publication extends Model
{
    protected $fillable = [
        'publication_type_id', 'title', 'slug', 'authors', 'year', 'published_at', 'abstract', 'keywords',
        'source', 'programme', 'doi', 'identifier', 'file', 'url', 'cover', 'is_featured', 'is_published', 'downloads',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'year' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Publication $p) {
            if (! $p->slug) {
                $base = Str::slug($p->title) ?: 'publication';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $p->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $p->slug = $slug;
            }
        });
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(PublicationType::class, 'publication_type_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function keywordList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->keywords))));
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? asset('storage/'.$this->cover) : null;
    }

    public function isReadable(): bool
    {
        return $this->file && strtolower(pathinfo($this->file, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function doiUrl(): ?string
    {
        if (! $this->doi) {
            return null;
        }

        return str_starts_with($this->doi, 'http') ? $this->doi : 'https://doi.org/'.$this->doi;
    }

    public function citation(): string
    {
        return trim(collect([
            $this->authors,
            $this->year ? '('.$this->year.')' : null,
            $this->title.'.',
            $this->source ? $this->source.'.' : null,
            $this->doi ? 'DOI : '.$this->doi : null,
        ])->filter()->implode(' '));
    }
}
