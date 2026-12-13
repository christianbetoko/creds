<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Models\EventType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Événement')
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

                    Select::make('event_type')
                        ->label('Type d’événement')
                        ->options(fn () => EventType::orderBy('sort_order')->pluck('name', 'slug'))
                        ->required()
                        ->native(false)
                        ->searchable(),

                    FileUpload::make('image')
                        ->label('Visuel')
                        ->image()
                        ->disk('public')
                        ->directory('events')
                        ->imageEditor(),

                    Textarea::make('summary')
                        ->label('Résumé (affiché sur les cartes et pour le partage)')
                        ->maxLength(300)
                        ->rows(3)
                        ->columnSpanFull(),

                    RichEditor::make('description')
                        ->label('Description complète')
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Date et lieu')
                ->schema([
                    DateTimePicker::make('starts_at')->label('Début')->required()->seconds(false),
                    DateTimePicker::make('ends_at')->label('Fin')->seconds(false)->afterOrEqual('starts_at'),
                    Toggle::make('is_online')->label('Événement en ligne')->live(),
                    TextInput::make('location')->label('Lieu')->maxLength(255),
                    TextInput::make('online_url')
                        ->label('Lien de connexion')
                        ->url()
                        ->maxLength(255)
                        ->visible(fn (Get $get) => (bool) $get('is_online')),
                ])->columns(2),

            Section::make('Intervenants et programme')
                ->schema([
                    Repeater::make('speakers')
                        ->label('Intervenants')
                        ->schema([
                            TextInput::make('name')->label('Nom')->required(),
                            TextInput::make('role')->label('Fonction / institution'),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->reorderable()
                        ->itemLabel(fn (array $state) => $state['name'] ?? null)
                        ->columnSpanFull(),

                    Repeater::make('program')
                        ->label('Programme')
                        ->schema([
                            TextInput::make('time')->label('Horaire'),
                            TextInput::make('title')->label('Intitulé')->required(),
                            TextInput::make('speaker')->label('Intervenant'),
                        ])
                        ->columns(3)
                        ->collapsible()
                        ->reorderable()
                        ->itemLabel(fn (array $state) => $state['title'] ?? null)
                        ->columnSpanFull(),
                ]),

            Section::make('Inscription')
                ->schema([
                    Toggle::make('registration_enabled')->label('Inscriptions ouvertes')->default(true),
                    DateTimePicker::make('registration_deadline')->label('Date limite')->seconds(false),
                    TextInput::make('capacity')->label('Capacité (places)')->numeric()->minValue(1),
                    TextInput::make('registration_url')
                        ->label('Lien d’inscription externe (facultatif)')
                        ->helperText('Si renseigné, le bouton redirige vers ce lien au lieu du formulaire intégré.')
                        ->url()
                        ->maxLength(255),
                ])->columns(2),

            Section::make('Publication')
                ->schema([
                    Toggle::make('is_published')->label('Publié')->default(false),
                    Toggle::make('is_featured')->label('À la une'),
                ])->columns(2),
        ]);
    }
}
