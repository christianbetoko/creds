<?php

namespace App\Filament\Support;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

/**
 * Section « Version anglaise » ajoutée aux formulaires : un champ « {champ}_en »
 * par champ déclaré dans config/translatable.php. Vide = le texte français est affiché.
 */
class EnglishTranslation
{
    private const LABELS = [
        'title' => 'Titre',
        'name' => 'Nom',
        'label' => 'Libellé',
        'excerpt' => 'Résumé',
        'summary' => 'Résumé',
        'content' => 'Texte complet',
        'body' => 'Texte',
        'description' => 'Description',
        'location' => 'Lieu',
        'beneficiaries' => 'Bénéficiaires',
        'person_role' => 'Fonction de la personne',
        'question' => 'Question',
        'answer' => 'Réponse',
        'eligibility' => 'Éligibilité',
        'how_to_apply' => 'Comment postuler',
        'country' => 'Pays',
        'problematic' => 'Problématique',
        'results' => 'Résultats',
        'funding' => 'Financement',
        'context' => 'Contexte',
        'objectives' => 'Objectifs',
        'methodology' => 'Méthodologie',
        'impact' => 'Impact',
        'keywords' => 'Mots-clés',
        'abstract' => 'Résumé',
        'role' => 'Fonction',
        'grade' => 'Grade',
        'expertise' => 'Expertise',
        'qualification' => 'Qualifications',
        'bio' => 'Biographie',
        'duration' => 'Durée',
        'fee' => 'Frais',
        'audience' => 'Public cible',
        'prerequisites' => 'Prérequis',
        'program' => 'Programme',
    ];

    /** Ajoute la section anglaise à la fin d'un formulaire existant, sans évaluer ses composants trop tôt. */
    public static function append(Schema $schema, string $table): Schema
    {
        $original = (fn () => $this->components)->call($schema);

        return $schema->components(fn () => [
            ...Arr::wrap($schema->evaluate($original)),
            static::section($table),
        ]);
    }

    public static function section(string $table): Section
    {
        $fields = config("translatable.$table", []);

        return Section::make('Version anglaise')
            ->description('Textes affichés quand le visiteur choisit l’anglais. Un champ laissé vide affiche le texte français.')
            ->icon('heroicon-o-language')
            ->collapsible()
            ->collapsed()
            ->columns(2)
            ->schema(collect($fields)->map(fn (string $type, string $field) => static::component($field, $type))->values()->all())
            ->columnSpanFull();
    }

    private static function component(string $field, string $type)
    {
        $name = $field.'_en';
        $label = (self::LABELS[$field] ?? ucfirst(str_replace('_', ' ', $field))).' (EN)';

        return match ($type) {
            'textarea' => Textarea::make($name)->label($label)->rows(4)->columnSpanFull(),
            'rich' => RichEditor::make($name)->label($label)->columnSpanFull(),
            'repeater' => static::repeater($field, $name, $label),
            default => TextInput::make($name)->label($label)->maxLength(255)->columnSpanFull(),
        };
    }

    private static function repeater(string $field, string $name, string $label): Repeater
    {
        $schema = match ($field) {
            'program' => [
                TextInput::make('time')->label('Time'),
                TextInput::make('title')->label('Title')->required(),
                TextInput::make('speaker')->label('Speaker'),
            ],
            default => [TextInput::make('value')->label($label)],
        };

        return Repeater::make($name)
            ->label($label)
            ->helperText('Reprendre les lignes du programme français, traduites. Vide = programme français affiché.')
            ->schema($schema)
            ->columns(count($schema))
            ->collapsible()
            ->reorderable()
            ->defaultItems(0)
            ->itemLabel(fn (array $state) => $state['title'] ?? null)
            ->columnSpanFull();
    }
}
