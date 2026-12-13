<?php

namespace App\Filament\Resources\Trainings;

use App\Filament\Resources\Trainings\Pages\ManageTrainings;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Filament\Support\UploadTypes;
use App\Models\Training;
use App\Models\TrainingType;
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

class TrainingResource extends Resource
{
    protected static ?string $model = Training::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static string|UnitEnum|null $navigationGroup = Menu::FORMATIONS;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Formations';

    protected static ?string $pluralModelLabel = 'Formations';

    protected static ?string $modelLabel = 'Formation';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('title')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
            Select::make('training_type_id')->label('Type')
                ->options(fn () => TrainingType::orderBy('sort_order')->pluck('name', 'id')->all())
                ->required()->native(false)
                ->helperText('Le type détermine la page où la session apparaît (gérez-les dans « Types de formations »).'),
            Select::make('format')->label('Format')->options(Training::FORMATS)->native(false),
            DatePicker::make('start_date')->label('Début'),
            DatePicker::make('end_date')->label('Fin'),
            DatePicker::make('registration_deadline')->label('Inscriptions jusqu’au'),
            TextInput::make('duration')->label('Durée')->maxLength(100),
            TextInput::make('location')->label('Lieu')->maxLength(255),
            TextInput::make('trainer')->label('Intervenant(s)')->maxLength(255),
            TextInput::make('fee')->label('Frais')->maxLength(100),
            TextInput::make('seats')->label('Nombre de places')->numeric()->minValue(1)
                ->helperText('Vide = illimité.'),
            TextInput::make('trained_count')->label('Personnes effectivement formées')->numeric()->integer()->minValue(0)
                ->helperText('À remplir après la session, avec un chiffre vérifié (feuille de présence…). Alimente le chiffre clé « Personnes formées » de l’accueil.'),
            TextInput::make('registration_url')->label('Lien d’inscription externe')->url()->maxLength(255)
                ->helperText('Si renseigné, remplace le formulaire du site.'),
            Textarea::make('summary')->label('Résumé')->rows(3)->columnSpanFull(),
            Textarea::make('description')->label('Description')->rows(5)->columnSpanFull(),
            Textarea::make('objectives')->label('Objectifs')->rows(4)->columnSpanFull(),
            Textarea::make('audience')->label('Public cible')->rows(3)->columnSpanFull(),
            Textarea::make('prerequisites')->label('Prérequis')->rows(3)->columnSpanFull(),
            FileUpload::make('file')->acceptedFileTypes(UploadTypes::DOCUMENTS)->label('Programme (PDF…)')->disk('public')->directory('trainings')->maxSize(20480),
            FileUpload::make('image')->label('Image')->image()->disk('public')->directory('training-images')->imageEditor(),
            Toggle::make('accepts_registrations')->label('Recevoir les inscriptions sur le site')->default(true),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'trainings');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_date', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type.name')->label('Type')->badge(),
                TextColumn::make('start_date')->label('Début')->date('d/m/Y')->sortable(),
                TextColumn::make('registrations_count')->label('Inscrits')->counts('registrations'),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('training_type_id')->label('Type')
                    ->options(fn () => TrainingType::orderBy('sort_order')->pluck('name', 'id')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTrainings::route('/')];
    }
}
