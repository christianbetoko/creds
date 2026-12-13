<?php

namespace App\Models;

use App\Support\Locale;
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

    /**
     * Contenu d'une page : valeurs enregistrées, sinon valeurs par défaut de la config.
     * En anglais : version anglaise enregistrée (content.en), sinon traduction du texte
     * par défaut (lang/en.json) tant que le français n'a pas été personnalisé, sinon le français.
     */
    public static function contentFor(string $slug): array
    {
        $saved = static::query()->where('slug', $slug)->value('content');
        $saved = is_string($saved) ? (json_decode($saved, true) ?: []) : ($saved ?: []);
        $english = Locale::translatesContent() ? ($saved['en'] ?? []) : null;

        $content = [];
        foreach (config("static_pages.$slug.fields", []) as $field) {
            $key = $field['key'];
            $value = $saved[$key] ?? null;
            $customized = filled($value);
            $value = $customized ? $value : $field['default'];

            if ($english !== null && $field['type'] !== 'image') {
                if (filled($english[$key] ?? null)) {
                    $value = $english[$key];
                } elseif (! $customized) {
                    $value = Locale::translateArray($value);
                }
            }

            $content[$key] = $value;
        }

        return $content;
    }

    /** URL d'une image : fichier téléversé (disque public) ou image par défaut du thème. */
    public static function imageUrl(?string $value): string
    {
        return str_starts_with((string) $value, 'assets/') ? asset($value) : asset('storage/'.$value);
    }
}
