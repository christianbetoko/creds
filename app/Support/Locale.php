<?php

namespace App\Support;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\App;

class Locale
{
    public const SUPPORTED = ['fr', 'en'];

    public static function isEnglish(): bool
    {
        return App::getLocale() === 'en';
    }

    /** Vrai sur le site public en anglais : l'admin édite toujours la version française des champs. */
    public static function translatesContent(): bool
    {
        if (! static::isEnglish()) {
            return false;
        }

        if (App::runningInConsole() && ! App::runningUnitTests()) {
            return false;
        }

        if (class_exists(Filament::class) && Filament::isServing()) {
            return false;
        }

        return ! request()->is('admin', 'admin/*');
    }

    /**
     * Traduit récursivement les textes d'un tableau (config des pages, valeurs par défaut)
     * via lang/{locale}.json. Les chaînes sans traduction restent inchangées.
     */
    public static function translateArray(mixed $value): mixed
    {
        if (App::getLocale() === config('app.fallback_locale', 'fr')) {
            return $value;
        }

        if (is_string($value)) {
            $translated = $value === '' ? $value : __($value);

            return is_string($translated) ? $translated : $value;
        }

        if (is_array($value)) {
            return array_map(fn ($item) => static::translateArray($item), $value);
        }

        return $value;
    }
}
