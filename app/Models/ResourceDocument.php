<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ResourceDocument extends Model
{
    use HasTranslations;

    /** @return array<string, array{0: string, 1: string}> slug => [libellé, icône] */
    public static function types(): array
    {
        return DocumentType::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
            ->mapWithKeys(fn ($t) => [$t->slug => [$t->name, $t->icon]])->all();
    }

    public function documentType(): ?DocumentType
    {
        return DocumentType::where('slug', $this->type)->first();
    }

    protected $fillable = [
        'type', 'title', 'description', 'author', 'year', 'file', 'url', 'cover',
        'is_featured', 'is_published', 'downloads',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'year' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function typeLabel(): string
    {
        return $this->documentType()?->name ?? $this->type;
    }

    public function typeIcon(): string
    {
        return $this->documentType()?->icon ?? 'ri-file-line';
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? asset('storage/'.$this->cover) : null;
    }

    public function fileUrl(): ?string
    {
        return $this->file ? asset('storage/'.$this->file) : null;
    }

    public function isReadable(): bool
    {
        return $this->file && strtolower(pathinfo($this->file, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function targetUrl(): ?string
    {
        return $this->fileUrl() ?: $this->url;
    }
}
