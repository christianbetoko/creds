<?php

namespace App\Filament\Resources\TrainingRegistrations;

use App\Filament\Resources\TrainingRegistrations\Pages\ManageTrainingRegistrations;
use App\Filament\Support\Menu;
use App\Models\TrainingRegistration;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TrainingRegistrationResource extends Resource
{
    protected static ?string $model = TrainingRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 60;

    protected static ?string $navigationLabel = 'Inscriptions aux formations';

    protected static ?string $pluralModelLabel = 'Inscriptions aux formations';

    protected static ?string $modelLabel = 'Inscription';

    public static function getNavigationBadge(): ?string
    {
        $pending = TrainingRegistration::where('status', 'pending')->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nom')->disabled()->dehydrated(false),
            TextInput::make('email')->label('E-mail')->disabled()->dehydrated(false),
            TextInput::make('phone')->label('Téléphone')->disabled()->dehydrated(false),
            TextInput::make('organisation')->label('Organisation')->disabled()->dehydrated(false),
            TextInput::make('profession')->label('Profession')->disabled()->dehydrated(false),
            Textarea::make('message')->label('Message')->rows(4)->disabled()->dehydrated(false)->columnSpanFull(),
            Select::make('status')->label('Statut')->options(TrainingRegistration::STATUSES)->required(),
            Textarea::make('admin_note')->label('Note interne')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Participant')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('training.title')->label('Formation')->limit(40)->sortable(),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => TrainingRegistration::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'confirmed' => 'success',
                        'declined' => 'danger',
                        'waitlist' => 'info',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('training_id')->label('Formation')->relationship('training', 'title'),
                SelectFilter::make('status')->label('Statut')->options(TrainingRegistration::STATUSES),
            ])
            ->recordActions([EditAction::make()->label('Examiner'), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTrainingRegistrations::route('/')];
    }
}
