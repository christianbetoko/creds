<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static string|UnitEnum|null $navigationGroup = Menu::MEDIAS;

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'FAQ scientifique';

    protected static ?string $pluralModelLabel = 'FAQ scientifique';

    protected static ?string $modelLabel = 'Question';

    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('question')->label('Question')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('answer')->label('Réponse')->required()->rows(6)->columnSpanFull(),
            Select::make('faq_category_id')->label('Catégorie')
                ->relationship('category', 'name')->native(false)->preload()
                ->createOptionForm([TextInput::make('name')->label('Nom')->required()->maxLength(100)])
                ->helperText('Les catégories se gèrent aussi dans « Catégories de FAQ ».'),
            TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            Toggle::make('is_published')->label('Publiée')->default(true),
        ])->columns(2), 'faqs');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('question')->label('Question')->searchable()->limit(70),
                TextColumn::make('category.name')->label('Catégorie')->badge(),
                TextColumn::make('sort_order')->label('Ordre')->sortable(),
                IconColumn::make('is_published')->label('Publiée')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageFaqs::route('/')];
    }
}
