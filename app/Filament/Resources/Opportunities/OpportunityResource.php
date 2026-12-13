<?php

namespace App\Filament\Resources\Opportunities;

use App\Filament\Resources\Opportunities\Pages\ManageOpportunities;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Filament\Support\UploadTypes;
use App\Models\Opportunity;
use App\Models\OpportunityType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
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

class OpportunityResource extends Resource
{
    protected static ?string $model = Opportunity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static string|UnitEnum|null $navigationGroup = Menu::FORMATIONS;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Opportunités & carrières';

    protected static ?string $pluralModelLabel = 'Opportunités & carrières';

    protected static ?string $modelLabel = 'Opportunité';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Select::make('opportunity_type_id')->label('Type')
                ->options(fn () => OpportunityType::orderBy('sort_order')->pluck('name', 'id')->all())
                ->required()->native(false)
                ->helperText('Le type détermine la page où l’opportunité apparaît (gérez-les dans « Types d’opportunités »).'),
            TextInput::make('title')->label('Titre')->required()->maxLength(255),
            TextInput::make('organisation')->label('Organisation')->maxLength(255),
            TextInput::make('location')->label('Lieu')->maxLength(255),
            DatePicker::make('deadline')->label('Date limite')->helperText('Vide = sans date limite (toujours ouvert).'),
            Textarea::make('summary')->label('Résumé')->rows(3)->maxLength(500)->columnSpanFull(),
            RichEditor::make('description')->label('Description')->columnSpanFull(),
            Textarea::make('eligibility')->label('Conditions d’éligibilité')->rows(4)->columnSpanFull(),
            Textarea::make('how_to_apply')->label('Comment postuler')->rows(4)->columnSpanFull(),
            TextInput::make('apply_url')->label('Lien de candidature')->url()->maxLength(255),
            TextInput::make('apply_email')->label('E-mail de candidature')->email()->maxLength(255),
            Toggle::make('accepts_applications')->label('Recevoir les candidatures sur le site')->default(true)
                ->helperText('Affiche le formulaire de candidature (CV + lettre) ; les dossiers sont visibles dans « Candidatures ».'),
            FileUpload::make('file')->acceptedFileTypes(UploadTypes::DOCUMENTS)->label('Document de l’appel (PDF…)')->disk('public')->directory('opportunities')->maxSize(20480),
            FileUpload::make('image')->label('Image')->image()->disk('public')->directory('opportunity-images')->imageEditor(),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'opportunities');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('deadline', 'desc')
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type.name')->label('Type')->badge(),
                TextColumn::make('organisation')->label('Organisation')->toggleable(),
                TextColumn::make('deadline')->label('Date limite')->date('d/m/Y')->sortable(),
                IconColumn::make('is_featured')->label('Une')->boolean(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('opportunity_type_id')->label('Type')
                    ->options(fn () => OpportunityType::orderBy('sort_order')->pluck('name', 'id')->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageOpportunities::route('/')];
    }
}
