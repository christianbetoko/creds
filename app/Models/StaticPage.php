<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    protected $fillable = ['slug', 'title', 'content'];

    protected function casts(): array
    {
        return ['content' => 'array'];
    }

    /** Crée les pages déclarées dans la config sans toucher à l'existant. */
    public static function syncFromConfig(): void
    {
        foreach (config('static_pages', []) as $slug => $definition) {
            static::query()->firstOrCreate(['slug' => $slug], ['title' => $definition['title'], 'content' => []]);
        }
    }

    /** Contenu d'une page : valeurs enregistrées, sinon valeurs par défaut de la config. */
    public static function contentFor(string $slug): array
    {
        $saved = static::query()->where('slug', $slug)->value('content');
        $saved = is_string($saved) ? (json_decode($saved, true) ?: []) : ($saved ?: []);

        $content = [];
        foreach (config("static_pages.$slug.fields", []) as $field) {
            $value = $saved[$field['key']] ?? null;
            $content[$field['key']] = filled($value) ? $value : $field['default'];
        }

        return $content;
    }

    /** URL d'une image : fichier téléversé (disque public) ou image par défaut du thème. */
    public static function imageUrl(?string $value): string
    {
        return str_starts_with((string) $value, 'assets/') ? asset($value) : asset('storage/'.$value);
    }
}
