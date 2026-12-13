<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Opportunity extends Model
{
    use HasTranslations;

    protected $fillable = [
        'opportunity_type_id', 'title', 'slug', 'organisation', 'location', 'summary', 'description', 'eligibility',
        'how_to_apply', 'deadline', 'apply_url', 'apply_email', 'accepts_applications', 'file', 'image', 'is_featured', 'is_published',
    ];

    protected $casts = [
        'accepts_applications' => 'boolean',
        'deadline' => 'date',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Opportunity $o) {
            if (! $o->slug) {
                $base = Str::slug($o->title) ?: 'opportunite';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $o->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $o->slug = $slug;
            }
        });
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(OpportunityType::class, 'opportunity_type_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', now()->toDateString()));
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->whereNotNull('deadline')->whereDate('deadline', '<', now()->toDateString());
    }

    public function applications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(OpportunityApplication::class);
    }

    public function canReceiveApplications(): bool
    {
        return $this->is_published && $this->accepts_applications && ! $this->isClosed();
    }

    public function isClosed(): bool
    {
        return $this->deadline !== null && $this->deadline->lt(now()->startOfDay());
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function fileUrl(): ?string
    {
        return $this->file ? asset('storage/'.$this->file) : null;
    }

    public function summaryText(int $limit = 200): string
    {
        return Str::limit(trim(strip_tags($this->summary ?: (string) $this->description)), $limit);
    }
}
