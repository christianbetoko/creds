<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Entry extends Model
{
    use HasUniqueSlug, HasTranslations;

    protected $fillable = [
        'entry_type_id', 'title', 'slug', 'summary', 'body', 'location', 'beneficiaries', 'communities_count', 'happened_at',
        'person', 'person_role', 'image', 'file', 'url', 'is_featured', 'is_published',
    ];

    protected $casts = [
        'happened_at' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(EntryType::class, 'entry_type_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function fileUrl(): ?string
    {
        return $this->file ? asset('storage/'.$this->file) : null;
    }

    public function summaryText(int $limit = 170): string
    {
        return Str::limit(trim(strip_tags((string) ($this->summary ?: $this->body))), $limit);
    }
}
