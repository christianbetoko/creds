<?php

namespace App\Filament\Resources\StaticPages;

use App\Filament\Resources\StaticPages\Pages\EditStaticPage;
use App\Filament\Resources\StaticPages\Pages\ListStaticPages;
use App\Filament\Support\Menu;
use App\Models\StaticPage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class StaticPageResource extends Resource
{
    protected static ?string $model = StaticPage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|UnitEnum|null $navigationGroup = Menu::CREDS;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Pages du site';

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

            $sections = $fields->map(fn ($group, $name) => Section::make($name)
                ->columns(2)
                ->collapsible()
                ->schema($group->map(fn (array $field) => static::component($field))->all()))
                ->values();

            $english = $fields
                ->map(fn ($group) => $group->reject(fn (array $field) => $field['type'] === 'image'))
                ->filter(fn ($group) => $group->isNotEmpty())
                ->map(fn ($group, $name) => Section::make($name)
                    ->columns(2)
                    ->collapsible()
                    ->collapsed()
                    ->schema($group->map(fn (array $field) => static::component($field, 'en'))->all()))
                ->values();

            return [
                Tabs::make('Langues')->tabs([
                    Tab::make('Français')->schema($sections->all()),
                    Tab::make('English')
                        ->icon('heroicon-o-language')
                        ->schema([
                            Text::make('Textes affichés quand le visiteur choisit l’anglais. Un champ vide affiche la traduction par défaut, ou le texte français s’il a été modifié.'),
                            ...$english->all(),
                        ]),
                ])->columnSpanFull(),
            ];
        });
    }

    protected static function component(array $field, string $locale = 'fr')
    {
        $english = $locale === 'en';
        $name = 'content.'.($english ? 'en.' : '').$field['key'];
        $placeholder = $english ? static::englishDefault($field['default']) : $field['default'];

        return match ($field['type']) {
            'textarea' => Textarea::make($name)->label($field['label'])->rows(4)->placeholder($placeholder)->columnSpanFull(),
            'image' => FileUpload::make($name)->label($field['label'])->image()->disk('public')->directory('pages')->imageEditor()->helperText('Laisser vide pour utiliser l’image par défaut.')->columnSpanFull(),
            'repeater' => Repeater::make($name)->label($field['label'])->default($english ? [] : $field['default'])
                ->helperText($english ? 'Vide = liste par défaut traduite (ou liste française si elle a été modifiée).' : null)
                ->schema(array_map(fn (array $item) => ($item['type'] === 'textarea' ? Textarea::make($item['key'])->rows(4) : TextInput::make($item['key']))->label($item['label'])->required($item['required'] ?? false), $field['items']))
                ->columns(2)->reorderable()->addActionLabel('Ajouter')->columnSpanFull(),
            default => TextInput::make($name)->label($field['label'])->placeholder($placeholder)->columnSpanFull(),
        };
    }

    /** Texte par défaut traduit en anglais (lang/en.json), pour l'indication dans le champ. */
    protected static function englishDefault(mixed $default): ?string
    {
        if (! is_string($default) || $default === '') {
            return null;
        }

        $translated = __($default, [], 'en');

        return is_string($translated) ? $translated : $default;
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
