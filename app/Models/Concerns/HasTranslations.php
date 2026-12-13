<?php

namespace App\Models\Concerns;

use App\Support\Locale;

/**
 * Affiche la version anglaise d'un champ ({champ}_en) sur le site public en anglais.
 * Les champs concernés sont déclarés dans config/translatable.php.
 * Repli sur le français quand la traduction est vide ; jamais de substitution dans l'admin.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        foreach ($this->translatableFields() as $field => $type) {
            $this->fillable[] = $field.'_en';

            if ($type === 'repeater') {
                $this->casts[$field.'_en'] = 'array';
            }
        }
    }

    /** @return array<string, string> champ => type */
    public function translatableFields(): array
    {
        return config('translatable.'.$this->getTable(), []);
    }

    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        if (Locale::translatesContent() && array_key_exists($key, $this->translatableFields())) {
            $english = parent::getAttributeValue($key.'_en');

            if (filled($english)) {
                return $english;
            }
        }

        return $value;
    }

    /** Valeur dans une langue précise, sans tenir compte de la langue courante. */
    public function translation(string $field, string $locale): mixed
    {
        return $locale === 'en'
            ? (parent::getAttributeValue($field.'_en') ?: parent::getAttributeValue($field))
            : parent::getAttributeValue($field);
    }
}
