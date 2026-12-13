<?php

namespace App\Filament\Resources\TeamGroups;

use App\Filament\Resources\TeamGroups\Pages\ManageTeamGroups;
use App\Filament\Resources\TeamGroups\Schemas\TeamGroupForm;
use App\Filament\Resources\TeamGroups\Tables\TeamGroupsTable;
use App\Filament\Support\EnglishTranslation;
use App\Filament\Support\Menu;
use App\Models\TeamGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class TeamGroupResource extends Resource
{
    protected static ?string $model = TeamGroup::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-group';

    protected static string|UnitEnum|null $navigationGroup = Menu::REFERENCES;

    protected static ?int $navigationSort = 100;

    protected static ?string $navigationLabel = 'Groupes de l’équipe';

    protected static ?string $pluralModelLabel = 'Groupes de l’équipe';

    protected static ?string $modelLabel = 'Groupe';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EnglishTranslation::append(TeamGroupForm::configure($schema), 'team_groups');
    }

    public static function table(Table $table): Table
    {
        return TeamGroupsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTeamGroups::route('/'),
        ];
    }
}
