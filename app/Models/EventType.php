<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventType extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'slug', 'description', 'icon', 'in_conferences', 'sort_order', 'is_active'];

    protected $casts = [
        'in_conferences' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'event_type', 'slug');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
