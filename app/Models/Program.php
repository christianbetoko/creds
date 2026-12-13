<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    use HasUniqueSlug, HasTranslations;

    protected $fillable = [
        'number', 'slug', 'title', 'summary', 'problematic', 'objective', 'themes', 'leader', 'team', 'results',
        'image', 'sort_order', 'is_published',
    ];

    protected $casts = ['is_published' => 'boolean', 'sort_order' => 'integer', 'number' => 'integer'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(TeamMember::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function summaryText(int $limit = 180): string
    {
        return Str::limit(trim(strip_tags((string) $this->summary)), $limit);
    }
}
