<?php

namespace App\Filament\Resources\NewsletterCampaigns;

use App\Filament\Resources\NewsletterCampaigns\Pages\ManageNewsletterCampaigns;
use App\Filament\Support\Menu;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Services\NewsletterSender;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class NewsletterCampaignResource extends Resource
{
    protected static ?string $model = NewsletterCampaign::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static string|UnitEnum|null $navigationGroup = Menu::NEWSLETTER;

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Envois de newsletter';

    protected static ?string $pluralModelLabel = 'Envois de newsletter';

    protected static ?string $modelLabel = 'Envoi de newsletter';

    protected static ?string $recordTitleAttribute = 'subject';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('subject')->label('Objet')->required()->maxLength(255)->columnSpanFull(),
            RichEditor::make('body')->label('Contenu')->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('subject')->label('Objet')->searchable()->limit(60),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'sent' ? 'Envoyée' : 'Brouillon')
                    ->color(fn (string $state) => $state === 'sent' ? 'success' : 'gray'),
                TextColumn::make('recipients_count')->label('Destinataires'),
                TextColumn::make('failed_count')->label('Échecs'),
                TextColumn::make('sent_at')->label('Envoyée le')->dateTime('d/m/Y H:i')->placeholder('—'),
            ])
            ->recordActions([
                Action::make('send')->label('Envoyer')->icon('heroicon-o-paper-airplane')->color('success')
                    ->visible(fn (NewsletterCampaign $record) => ! $record->isSent())
                    ->requiresConfirmation()
                    ->modalHeading('Envoyer la newsletter')
                    ->modalDescription(fn () => 'Elle sera envoyée à '.NewsletterSubscriber::where('status', 'subscribed')->count().' abonné(s). Cette action est irréversible.')
                    ->action(function (NewsletterCampaign $record) {
                        $campaign = app(NewsletterSender::class)->send($record);

                        Notification::make()->success()
                            ->title("Envoyée à {$campaign->recipients_count} abonné(s), {$campaign->failed_count} échec(s).")->send();
                    }),
                EditAction::make()->visible(fn (NewsletterCampaign $record) => ! $record->isSent()),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageNewsletterCampaigns::route('/')];
    }
}
