<?php

namespace App\Filament\Resources\PartnerCategories;

use App\Filament\Resources\PartnerCategories\Pages\ManagePartnerCategories;
use App\Filament\Resources\PartnerCategories\Schemas\PartnerCategoryForm;
use App\Filament\Resources\PartnerCategories\Tables\PartnerCategoriesTable;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\PartnerCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PartnerCategoryResource extends Resource
{
    protected static ?string $model = PartnerCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 110;

    protected static ?string $navigationLabel = 'Catégories de partenaires';

    protected static ?string $pluralModelLabel = 'Catégories de partenaires';

    protected static ?string $modelLabel = 'Catégorie de partenaires';

    protected static ?string $recordTitleAttribute = 'name';

    // Chaque catégorie correspond à une page du site : pas de création ni de suppression.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append(PartnerCategoryForm::configure($schema), 'partner_categories');
    }

    public static function table(Table $table): Table
    {
        return PartnerCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePartnerCategories::route('/'),
        ];
    }
}
