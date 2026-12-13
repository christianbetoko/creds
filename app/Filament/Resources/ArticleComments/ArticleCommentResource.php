<?php

namespace App\Filament\Resources\ArticleComments;

use App\Filament\Resources\ArticleComments\Pages\ManageArticleComments;
use App\Filament\Support\Menu;
use App\Models\ArticleComment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

class ArticleCommentResource extends Resource
{
    protected static ?string $model = ArticleComment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 70;

    protected static ?string $navigationLabel = 'Commentaires des actualités';

    protected static ?string $pluralModelLabel = 'Commentaires des actualités';

    protected static ?string $modelLabel = 'Commentaire';

    public static function getNavigationBadge(): ?string
    {
        $pending = ArticleComment::where('is_approved', false)->count();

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
            TextInput::make('author_name')->label('Nom')->required()->maxLength(100),
            TextInput::make('author_email')->label('E-mail')->email()->required()->maxLength(150),
            Textarea::make('body')->label('Commentaire')->required()->rows(6)->columnSpanFull(),
            Toggle::make('is_approved')->label('Approuvé (visible sur le site)'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('article'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('author_name')->label('Auteur')->searchable(),
                TextColumn::make('author_email')->label('E-mail')->toggleable(),
                TextColumn::make('body')->label('Commentaire')->limit(80)->wrap(),
                TextColumn::make('article.title')->label('Actualité')->limit(40),
                TextColumn::make('created_at')->label('Reçu le')->dateTime('d/m/Y H:i')->sortable(),
                IconColumn::make('is_approved')->label('Approuvé')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_approved')
                    ->label('Statut')
                    ->trueLabel('Approuvés')
                    ->falseLabel('En attente')
                    ->default(false),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approuver')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (ArticleComment $record) => ! $record->is_approved)
                    ->action(fn (ArticleComment $record) => $record->update(['is_approved' => true, 'approved_at' => now()])),
                Action::make('unapprove')
                    ->label('Retirer')
                    ->icon('heroicon-o-eye-slash')
                    ->color('gray')
                    ->visible(fn (ArticleComment $record) => $record->is_approved)
                    ->action(fn (ArticleComment $record) => $record->update(['is_approved' => false, 'approved_at' => null])),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approveSelected')
                        ->label('Approuver la sélection')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn (Collection $records) => $records->each->update(['is_approved' => true, 'approved_at' => now()]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageArticleComments::route('/'),
        ];
    }
}
