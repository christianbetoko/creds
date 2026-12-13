<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Filament\Resources\ContactMessages\Tables\ContactMessagesTable;
use App\Filament\Support\Menu;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Messages de contact';

    protected static ?string $modelLabel = 'message de contact';

    protected static ?string $pluralModelLabel = 'messages de contact';

    public static function getNavigationBadge(): ?string
    {
        $new = ContactMessage::where('status', 'new')->count();

        return $new > 0 ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Coordonnées du visiteur')
                    ->schema([
                        TextEntry::make('first_name')->label('Prénom'),
                        TextEntry::make('last_name')->label('Nom'),
                        TextEntry::make('email')->label('Adresse e-mail')->copyable(),
                        TextEntry::make('created_at')->label('Reçu le')->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),
                Section::make('Message reçu')
                    ->schema([
                        TextEntry::make('message')
                            ->label('Contenu')
                            ->columnSpanFull(),
                    ]),
                Section::make('Suivi')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Statut')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'new' => 'Nouveau',
                                'read' => 'Lu',
                                'resolved' => 'Traité',
                                default => $state,
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return ContactMessagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactMessages::route('/'),
        ];
    }
}
