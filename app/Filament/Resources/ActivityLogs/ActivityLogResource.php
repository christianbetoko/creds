<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Filament\Support\Menu;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

/** Journal des modifications (lecture seule, réservé à l'administrateur technique). */
class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|UnitEnum|null $navigationGroup = Menu::PARAMETRES;

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'Journal des modifications';

    protected static ?string $pluralModelLabel = 'Journal des modifications';

    protected static ?string $modelLabel = 'Modification';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Placeholder::make('who')->label('Par')->content(fn (ActivityLog $record) => $record->user_name ?: '—'),
            Placeholder::make('when')->label('Le')->content(fn (ActivityLog $record) => $record->created_at?->format('d/m/Y H:i:s')),
            Placeholder::make('what')->label('Contenu')->content(fn (ActivityLog $record) => $record->subjectLabel().' — '.$record->subject_label.' (#'.$record->subject_id.')'),
            Placeholder::make('action')->label('Action')->content(fn (ActivityLog $record) => ActivityLog::ACTIONS[$record->action] ?? $record->action),
            Placeholder::make('changes')->label('Détail des changements')->columnSpanFull()
                ->content(fn (ActivityLog $record) => new HtmlString(static::changesTable($record))),
        ])->columns(2);
    }

    protected static function changesTable(ActivityLog $record): string
    {
        if (empty($record->changes)) {
            return '<em>Aucun détail.</em>';
        }

        $rows = collect($record->changes)->map(function ($value, $field) use ($record) {
            [$old, $new] = $record->action === 'updated' && is_array($value) && array_key_exists('new', $value)
                ? [$value['old'] ?? '', $value['new'] ?? '']
                : ['', $value];

            $fmt = fn ($v) => e(is_bool($v) ? ($v ? 'oui' : 'non') : (string) ($v ?? '—'));

            return '<tr><td style="padding:6px 10px;font-weight:600;vertical-align:top">'.e($field).'</td>'
                .($record->action === 'updated' ? '<td style="padding:6px 10px;color:#b91c1c;vertical-align:top">'.$fmt($old).'</td>' : '')
                .'<td style="padding:6px 10px;color:#15803d;vertical-align:top">'.$fmt($new).'</td></tr>';
        })->implode('');

        $head = $record->action === 'updated' ? '<th style="text-align:left;padding:6px 10px">Champ</th><th style="text-align:left;padding:6px 10px">Avant</th><th style="text-align:left;padding:6px 10px">Après</th>'
            : '<th style="text-align:left;padding:6px 10px">Champ</th><th style="text-align:left;padding:6px 10px">Valeur</th>';

        return '<table style="width:100%;border-collapse:collapse;font-size:13px"><thead><tr>'.$head.'</tr></thead><tbody>'.$rows.'</tbody></table>';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('user_name')->label('Utilisateur')->searchable()->placeholder('—'),
                TextColumn::make('action')->label('Action')->badge()
                    ->formatStateUsing(fn (string $state) => ActivityLog::ACTIONS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'created' => 'success', 'deleted' => 'danger', default => 'info'
                    }),
                TextColumn::make('subject_type')->label('Type')->formatStateUsing(fn (ActivityLog $record) => $record->subjectLabel()),
                TextColumn::make('subject_label')->label('Contenu')->searchable()->limit(60),
            ])
            ->filters([
                SelectFilter::make('action')->label('Action')->options(ActivityLog::ACTIONS),
                SelectFilter::make('subject_type')->label('Type de contenu')
                    ->options(collect(ActivityLog::SUBJECTS)->mapWithKeys(fn ($label, $name) => ['App\\Models\\'.$name => $label])->all()),
                SelectFilter::make('user_id')->label('Utilisateur')->relationship('user', 'name'),
            ])
            ->recordActions([ViewAction::make()->label('Détail')]);
    }

    public static function getPages(): array
    {
        return ['index' => ListActivityLogs::route('/')];
    }
}
