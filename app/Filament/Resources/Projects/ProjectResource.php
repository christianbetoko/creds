<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\Program;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-light-bulb';

    protected static string|UnitEnum|null $navigationGroup = Menu::RECHERCHE;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Projets de recherche';

    protected static ?string $pluralModelLabel = 'Projets de recherche';

    protected static ?string $modelLabel = 'Projet';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('title')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
            Select::make('program_id')->label('Programme')
                ->options(fn () => Program::orderBy('sort_order')->pluck('title', 'id')->all())->native(false),
            Select::make('members')->label('Chercheurs du CREDS')
                ->relationship('members', 'name')->multiple()->searchable()->preload()
                ->helperText('Affichés avec leur fiche sur la page du projet.'),
            Select::make('status')->label('Statut')->options(Project::STATUSES)->default('ongoing')->required()->native(false),
            TextInput::make('location')->label('Localisation')->maxLength(255),
            TextInput::make('funding')->label('Financement')->maxLength(255),
            DatePicker::make('start_date')->label('Début'),
            DatePicker::make('end_date')->label('Fin'),
            Textarea::make('summary')->label('Résumé')->rows(3)->columnSpanFull(),
            Textarea::make('context')->label('Contexte')->rows(4)->columnSpanFull(),
            Textarea::make('objectives')->label('Objectifs')->rows(4)->columnSpanFull(),
            Textarea::make('methodology')->label('Méthodologie')->rows(4)->columnSpanFull(),
            Textarea::make('team')->label('Équipe')->rows(3)->columnSpanFull(),
            Textarea::make('partners')->label('Partenaires')->rows(3)->columnSpanFull(),
            Textarea::make('results')->label('Résultats')->rows(4)->columnSpanFull(),
            Textarea::make('impact')->label('Impact')->rows(4)->columnSpanFull(),
            FileUpload::make('image')->label('Image')->image()->disk('public')->directory('projects')->imageEditor(),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'projects');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('program.number')->label('Programme')->prefix('P'),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => Project::STATUSES[$state] ?? $state),
                IconColumn::make('is_featured')->label('Une')->boolean(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Statut')->options(Project::STATUSES),
                SelectFilter::make('program_id')->label('Programme')->relationship('program', 'title'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProjects::route('/')];
    }
}
