<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Support\Menu;
use App\Models\User;
use App\Support\Roles;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

/** Comptes de l'administration et rôles éditoriaux (réservé à l'administrateur technique). */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = Menu::PARAMETRES;

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Utilisateurs et rôles';

    protected static ?string $pluralModelLabel = 'Utilisateurs et rôles';

    protected static ?string $modelLabel = 'Utilisateur';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nom')->required()->maxLength(120),
            TextInput::make('email')->label('E-mail')->email()->required()->maxLength(120)->unique(ignoreRecord: true),
            Select::make('role')->label('Rôle')->options(Roles::options())->required()->native(false)->default('contributor')
                ->disabled(fn (?User $record) => $record?->is(auth()->user()))->dehydrated()
                ->helperText('Vous ne pouvez pas modifier votre propre rôle.'),
            Toggle::make('is_active')->label('Compte actif')->default(true)->inline(false)
                ->disabled(fn (?User $record) => $record?->is(auth()->user()))->dehydrated(),
            TextInput::make('password')->label('Mot de passe')->password()->revealable()
                ->minLength(10)->maxLength(120)
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Laisser vide pour conserver le mot de passe actuel.' : '10 caractères minimum.'),
            Placeholder::make('roles_help')->label('Droits des rôles')->columnSpanFull()
                ->content(new HtmlString(collect(config('roles.roles'))->map(function (array $r) {
                    $sections = $r['sections'] === '*' ? 'toutes les rubriques' : implode(', ', $r['sections']);

                    return '<strong>'.e($r['label']).'</strong> : '.e($sections)
                        .($r['publish'] ? '' : ' — <em>sans mise en ligne ni suppression (validation requise)</em>');
                })->implode('<br>'))),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('role')->label('Rôle')->badge()
                    ->formatStateUsing(fn (?string $state) => config("roles.roles.$state.label", $state))
                    ->color(fn (?string $state) => $state === 'admin' ? 'danger' : ($state === 'contributor' ? 'gray' : 'info')),
                IconColumn::make('is_active')->label('Actif')->boolean(),
                TextColumn::make('last_login_at')->label('Dernière connexion')->since()->placeholder('Jamais'),
            ])
            ->filters([
                SelectFilter::make('role')->label('Rôle')->options(Roles::options()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user())),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
