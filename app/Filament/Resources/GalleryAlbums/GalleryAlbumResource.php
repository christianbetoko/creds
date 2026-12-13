<?php

namespace App\Filament\Resources\GalleryAlbums;

use App\Filament\Resources\GalleryAlbums\Pages\ManageGalleryAlbums;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\GalleryAlbum;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class GalleryAlbumResource extends Resource
{
    protected static ?string $model = GalleryAlbum::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    protected static string|UnitEnum|null $navigationGroup = Menu::MEDIAS;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Galerie (albums)';

    protected static ?string $pluralModelLabel = 'Galerie (albums)';

    protected static ?string $modelLabel = 'Album';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append($schema->components([
            TextInput::make('title')
                ->label('Titre')->required()->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                    if (blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')->label('Adresse (slug)')->required()->alphaDash()->maxLength(255)->unique(ignoreRecord: true),
            DatePicker::make('album_date')->label('Date de l’album'),
            Toggle::make('is_published')->label('Publié')->default(false),
            Textarea::make('description')->label('Description')->rows(3)->columnSpanFull(),
            FileUpload::make('cover')->label('Couverture (par défaut : 1re photo)')->image()->disk('public')->directory('gallery/covers'),
            FileUpload::make('photos')
                ->label('Photos')
                ->image()
                ->multiple()
                ->reorderable()
                ->appendFiles()
                ->disk('public')
                ->directory('gallery/photos')
                ->columnSpanFull(),
            Repeater::make('videos')
                ->label('Vidéos')
                ->schema([
                    TextInput::make('title')->label('Titre'),
                    TextInput::make('url')->label('Lien YouTube')->url()->required(),
                ])
                ->columns(2)
                ->collapsible()
                ->columnSpanFull(),
        ])->columns(2), 'gallery_albums');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('cover')->label('Couverture')->disk('public'),
                TextColumn::make('title')->label('Titre')->searchable(),
                TextColumn::make('album_date')->label('Date')->date('d/m/Y'),
                TextColumn::make('photos')->label('Photos')->formatStateUsing(fn ($state, GalleryAlbum $r) => count($r->photos ?? [])),
                IconColumn::make('is_published')->label('Publié')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageGalleryAlbums::route('/')];
    }
}
