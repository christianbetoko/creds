<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\KeyFigures;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Chiffre clé de l'accueil. Soit calculé depuis les contenus (source), soit saisi à la main :
 * dans ce cas il n'est affiché qu'une fois vérifié (verified_at), avec sa source (source_note).
 */
class Stat extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'source',
        'link',
        'icon',
        'number',
        'source_note',
        'verified_at',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'status' => 'boolean',
            'verified_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Un nombre saisi à la main qui change doit être revérifié avant d'être affiché.
        static::saving(function (Stat $stat) {
            if ($stat->exists && $stat->isDirty('number') && ! $stat->isDirty('verified_at')) {
                $stat->verified_at = null;
            }
        });
    }

    public function isComputed(): bool
    {
        return array_key_exists($this->source, KeyFigures::SOURCES);
    }

    /** Valeur à afficher, ou null si elle n'est pas vérifiée. */
    public function value(): ?int
    {
        if ($this->isComputed()) {
            return KeyFigures::compute($this->source);
        }

        return $this->verified_at ? (int) $this->number : null;
    }

    /** Explication de l'origine du chiffre (affichée dans l'admin). */
    public function origin(): string
    {
        if ($this->isComputed()) {
            return KeyFigures::SOURCES[$this->source][4];
        }

        return $this->verified_at
            ? 'Vérifié le '.$this->verified_at->format('d/m/Y').($this->source_note ? ' — '.$this->source_note : '')
            : 'Non vérifié : ce chiffre n’est pas affiché sur le site.';
    }

    /** Chiffres affichés sur l'accueil : actifs, vérifiés et supérieurs à zéro. */
    public static function forHome(): Collection
    {
        return static::query()
            ->where('status', true)
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->each(fn (Stat $stat) => $stat->setAttribute('display_value', $stat->value()))
            ->filter(fn (Stat $stat) => $stat->display_value > 0)
            ->values();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }
}
