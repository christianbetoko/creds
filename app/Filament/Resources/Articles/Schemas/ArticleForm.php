<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\Resources\ArticleCategories\Schemas\ArticleCategoryForm;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Contenu')
                ->schema([
                    TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                            if (blank($get('slug'))) {
                                $set('slug', Str::slug((string) $state));
                            }
                        }),

                    TextInput::make('slug')
                        ->label('Adresse (slug)')
                        ->required()
                        ->maxLength(255)
                        ->alphaDash()
                        ->unique(ignoreRecord: true),

                    Select::make('article_category_id')
                        ->label('Rubrique')
                        ->relationship('category', 'name', fn ($query) => $query->ordered())
                        ->required()
                        ->native(false)
                        ->searchable()
                        ->preload()
                        ->createOptionForm(ArticleCategoryForm::fields()),

                    TextInput::make('author')
                        ->label('Auteur / Source')
                        ->maxLength(255),

                    Textarea::make('excerpt')
                        ->label('Résumé')
                        ->maxLength(500)
                        ->rows(3)
                        ->columnSpanFull(),

                    RichEditor::make('content')
                        ->label('Texte complet')
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Médias')
                ->schema([
                    FileUpload::make('image')
                        ->label('Image à la une')
                        ->image()
                        ->disk('public')
                        ->directory('articles')
                        ->imageEditor(),

                    TextInput::make('video_url')
                        ->label('Lien vidéo / podcast (URL)')
                        ->url()
                        ->maxLength(255),
                ])->columns(2),

            Section::make('Publication')
                ->schema([
                    Toggle::make('is_published')
                        ->label('Publié')
                        ->default(false),

                    Toggle::make('is_featured')
                        ->label('À la une'),

                    DateTimePicker::make('published_at')
                        ->label('Date de publication')
                        ->default(now()),
                ])->columns(3),
        ]);
    }
}
