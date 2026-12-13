<?php

namespace App\Filament\Resources\MediaItems;

use App\Filament\Resources\MediaItems\Pages\ManageMediaItems;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Filament\Support\UploadTypes;
use App\Models\MediaItem;
use App\Models\MediaType;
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
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class MediaItemResource extends Resource
{
    protected static ?string $model = MediaItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-film';

    protected static string|UnitEnum|null $navigationGroup = Menu::MEDIAS;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Médias';

    protected static ?string $pluralModelLabel = 'Médias';

    protected static ?string $modelLabel = 'Média';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            Select::make('type')
                ->label('Type')
                ->options(collect(MediaType::map())->map(fn ($t) => $t[0])->all())
                ->required()->native(false),
            TextInput::make('title')->label('Titre')->required()->maxLength(255),
            TextInput::make('source')->label('Source / média')->maxLength(255),
            DatePicker::make('published_at')->label('Date')->default(now()),
            Textarea::make('summary')->label('Résumé')->rows(3)->maxLength(500)->columnSpanFull(),
            TextInput::make('url')
                ->label('Lien (YouTube, podcast, article…)')
                ->helperText('Un lien YouTube génère automatiquement la miniature et un lecteur intégré.')
                ->url()->maxLength(255),
            FileUpload::make('file')->acceptedFileTypes(UploadTypes::PDF)->label('Document (PDF)')->disk('public')->directory('media-files'),
            FileUpload::make('image')->label('Visuel')->image()->disk('public')->directory('media')->imageEditor(),
            Toggle::make('is_featured')->label('À la une'),
            Toggle::make('is_published')->label('Publié')->default(false),
        ])->columns(2), 'media_items');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('image')->label('Visuel')->disk('public'),
                TextColumn::make('title')->label('Titre')->searchable()->limit(60),
                TextColumn::make('type')->label('Type')->badge()
                    ->formatStateUsing(fn (string $state) => MediaType::map()[$state][0] ?? $state),
                TextColumn::make('published_at')->label('Date')->date('d/m/Y')->sortable(),
                IconColumn::make('is_featured')->label('Une')->boolean(),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Type')
                    ->options(collect(MediaType::map())->map(fn ($t) => $t[0])->all()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMediaItems::route('/')];
    }
}
