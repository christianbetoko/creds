<?php

namespace App\Filament\Resources\Programs;

use App\Filament\Resources\Programs\Pages\ManagePrograms;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\Program;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-beaker';

    protected static string|UnitEnum|null $navigationGroup = Menu::RECHERCHE;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Programmes scientifiques';

    protected static ?string $pluralModelLabel = 'Programmes scientifiques';

    protected static ?string $modelLabel = 'Programme';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('number')->label('Numéro')->numeric()->required(),
            TextInput::make('title')->label('Titre')->required()->maxLength(255),
            TextInput::make('leader')->label('Responsable')->maxLength(255),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Textarea::make('summary')->label('Résumé')->rows(3)->columnSpanFull(),
            Textarea::make('problematic')->label('Contexte / problématique')->rows(4)->columnSpanFull(),
            Textarea::make('objective')->label('Objectif général')->rows(2)->columnSpanFull(),
            Textarea::make('themes')->label('Thématiques prioritaires (une par ligne)')->rows(6)->columnSpanFull(),
            Textarea::make('team')->label('Équipe (un nom par ligne)')->rows(4)->columnSpanFull(),
            Textarea::make('results')->label('Résultats attendus (un par ligne)')->rows(4)->columnSpanFull(),
            FileUpload::make('image')->label('Image')->image()->disk('public')->directory('programs')->imageEditor(),
            Toggle::make('is_published')->label('Publié')->default(true),
        ])->columns(2), 'programs');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('number')->label('N°')->sortable(),
                TextColumn::make('title')->label('Titre')->searchable()->limit(70),
                TextColumn::make('leader')->label('Responsable')->toggleable(),
                TextColumn::make('projects_count')->label('Projets')->counts('projects'),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePrograms::route('/')];
    }
}
