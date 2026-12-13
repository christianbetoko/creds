<?php

namespace App\Filament\Resources\StaticPages;

use App\Filament\Resources\StaticPages\Pages\EditStaticPage;
use App\Filament\Resources\StaticPages\Pages\ListStaticPages;
use App\Models\StaticPage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class StaticPageResource extends Resource
{
    protected static ?string $model = StaticPage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?int $navigationSort = 30;

    protected static ?string $pluralModelLabel = 'Pages statiques';

    protected static ?string $modelLabel = 'Page statique';

    protected static ?string $recordTitleAttribute = 'title';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(function (?StaticPage $record): array {
            $fields = collect(config("static_pages.{$record?->slug}.fields", []))->groupBy('group');

            return $fields->map(fn ($group, $name) => Section::make($name)
                ->columns(2)
                ->collapsible()
                ->schema($group->map(fn (array $field) => static::component($field))->all()))
                ->values()
                ->all();
        });
    }

    protected static function component(array $field)
    {
        $name = 'content.'.$field['key'];

        return match ($field['type']) {
            'textarea' => Textarea::make($name)->label($field['label'])->rows(4)->placeholder($field['default'])->columnSpanFull(),
            'image' => FileUpload::make($name)->label($field['label'])->image()->disk('public')->directory('pages')->imageEditor()->helperText('Laisser vide pour utiliser l’image par défaut.')->columnSpanFull(),
            'repeater' => Repeater::make($name)->label($field['label'])->default($field['default'])
                ->schema(array_map(fn (array $item) => ($item['type'] === 'textarea' ? Textarea::make($item['key'])->rows(4) : TextInput::make($item['key']))->label($item['label'])->required($item['required'] ?? false), $field['items']))
                ->columns(2)->reorderable()->addActionLabel('Ajouter')->columnSpanFull(),
            default => TextInput::make($name)->label($field['label'])->placeholder($field['default'])->columnSpanFull(),
        };
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Page')->searchable(),
                TextColumn::make('slug')->label('Adresse')->prefix('/'),
                TextColumn::make('updated_at')->label('Dernière modification')->since(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStaticPages::route('/'),
            'edit' => EditStaticPage::route('/{record}/edit'),
        ];
    }
}
