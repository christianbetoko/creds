<?php

namespace App\Filament\Resources\CollaborationRequests;

use App\Filament\Resources\CollaborationRequests\Pages\ManageCollaborationRequests;
use App\Filament\Support\Menu;
use App\Models\CollaborationRequest;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

class CollaborationRequestResource extends Resource
{
    protected static ?string $model = CollaborationRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-hand-raised';

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Demandes de collaboration';

    protected static ?string $pluralModelLabel = 'Demandes de collaboration';

    protected static ?string $modelLabel = 'Demande';

    public static function getNavigationBadge(): ?string
    {
        $pending = CollaborationRequest::where('status', 'pending')->count();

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
            TextInput::make('subject')->label('Objet')->disabled()->dehydrated(false)->columnSpanFull(),
            Textarea::make('message')->label('Message')->rows(6)->disabled()->dehydrated(false)->columnSpanFull(),
            Placeholder::make('attachment')->label('Pièce jointe')
                ->content(fn (?CollaborationRequest $record) => $record?->attachment_path
                    ? new HtmlString('<a href="'.e(route('admin.collaboration-requests.file', $record)).'" class="text-primary-600 underline">'.e($record->attachment_name ?: 'Télécharger').'</a>')
                    : 'Aucune')
                ->columnSpanFull(),
            Select::make('status')->label('Statut')->options(CollaborationRequest::STATUSES)->required(),
            Textarea::make('admin_note')->label('Note interne')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('kind')->label('Type')->badge()
                    ->formatStateUsing(fn (string $state) => CollaborationRequest::KINDS[$state] ?? $state),
                TextColumn::make('page')->label('Page')->color('gray'),
                IconColumn::make('has_attachment')->label('PJ')
                    ->state(fn (CollaborationRequest $r) => filled($r->attachment_path))->boolean()
                    ->trueIcon('heroicon-o-paper-clip')->falseIcon('heroicon-o-minus'),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => CollaborationRequest::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'done' => 'success',
                        'in_progress' => 'info',
                        'archived' => 'gray',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('kind')->label('Type')->options(CollaborationRequest::KINDS),
                SelectFilter::make('status')->label('Statut')->options(CollaborationRequest::STATUSES),
            ])
            ->recordActions([EditAction::make()->label('Examiner'), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCollaborationRequests::route('/')];
    }
}
