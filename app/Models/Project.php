<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasUniqueSlug, HasTranslations;

    public const STATUSES = [
        'ongoing' => 'En cours',
        'completed' => 'Terminé',
        'upcoming' => 'À venir',
    ];

    protected $fillable = [
        'program_id', 'title', 'slug', 'status', 'summary', 'context', 'objectives', 'methodology', 'location',
        'start_date', 'end_date', 'team', 'partners', 'funding', 'results', 'impact', 'image',
        'is_featured', 'is_published',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(TeamMember::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function statusLabel(): string
    {
        return __(self::STATUSES[$this->status] ?? (string) $this->status);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function summaryText(int $limit = 180): string
    {
        return Str::limit(trim(strip_tags((string) ($this->summary ?: $this->context))), $limit);
    }

    public function period(): ?string
    {
        if (! $this->start_date && ! $this->end_date) {
            return null;
        }

        return trim(($this->start_date?->translatedFormat('F Y') ?? '…').' – '.($this->end_date?->translatedFormat('F Y') ?? '…'));
    }
}
