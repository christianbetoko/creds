<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name', 'acronym', 'category', 'partnership_type', 'country', 'description',
        'website', 'logo', 'logo_authorized', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'logo_authorized' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Le logo n'est publié qu'avec l'autorisation du partenaire (cahier des charges, PAGE 27).
    public function logoUrl(): ?string
    {
        return $this->logo_authorized && filled($this->logo) ? asset('storage/'.$this->logo) : null;
    }

    public function initials(): string
    {
        $label = filled($this->acronym) ? $this->acronym : $this->name;

        return mb_strtoupper(mb_substr(trim((string) $label), 0, 3));
    }
}
