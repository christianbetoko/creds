<?php

namespace App\Filament\Resources\OpportunityApplications;

use App\Filament\Resources\OpportunityApplications\Pages\ManageOpportunityApplications;
use App\Filament\Support\Menu;
use App\Models\OpportunityApplication;
use BackedEnum;
use Filament\Actions\Action;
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

class OpportunityApplicationResource extends Resource
{
    protected static ?string $model = OpportunityApplication::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'Candidatures aux opportunités';

    protected static ?string $pluralModelLabel = 'Candidatures';

    protected static ?string $modelLabel = 'Candidature';

    public static function getNavigationBadge(): ?string
    {
        $pending = OpportunityApplication::where('status', 'pending')->count();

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
            Textarea::make('message')->label('Message / lettre de motivation')->rows(6)->disabled()->dehydrated(false)->columnSpanFull(),
            Select::make('status')->label('Statut')->options(OpportunityApplication::STATUSES)->required(),
            Textarea::make('admin_note')->label('Note interne')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Candidat')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable()->copyable(),
                TextColumn::make('opportunity.title')->label('Opportunité')->limit(40)->sortable(),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => OpportunityApplication::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'shortlisted' => 'info',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('opportunity_id')->label('Opportunité')->relationship('opportunity', 'title'),
                SelectFilter::make('status')->label('Statut')->options(OpportunityApplication::STATUSES),
            ])
            ->recordActions([
                Action::make('cv')->label('CV')->icon('heroicon-o-document-arrow-down')
                    ->visible(fn (OpportunityApplication $r) => (bool) $r->cv_path)
                    ->url(fn (OpportunityApplication $r) => route('admin.opportunity-applications.file', [$r, 'cv'])),
                Action::make('document')->label('Document')->icon('heroicon-o-paper-clip')
                    ->visible(fn (OpportunityApplication $r) => (bool) $r->document_path)
                    ->url(fn (OpportunityApplication $r) => route('admin.opportunity-applications.file', [$r, 'document'])),
                EditAction::make()->label('Examiner'),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageOpportunityApplications::route('/')];
    }
}
