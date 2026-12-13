<?php

namespace App\Filament\Resources\MembershipApplications;

use App\Filament\Resources\MembershipApplications\Pages\EditMembershipApplication;
use App\Filament\Resources\MembershipApplications\Pages\ListMembershipApplications;
use App\Filament\Resources\MembershipApplications\Pages\ViewMembershipApplication;
use App\Filament\Resources\MembershipApplications\Schemas\MembershipApplicationForm;
use App\Filament\Resources\MembershipApplications\Tables\MembershipApplicationsTable;
use App\Filament\Support\Menu;
use App\Models\MembershipApplication;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

class MembershipApplicationResource extends Resource
{
    protected static ?string $model = MembershipApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup = Menu::DEMANDES;

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Demandes d’adhésion';

    protected static ?string $modelLabel = 'demande d’adhésion';

    protected static ?string $pluralModelLabel = 'demandes d’adhésion';

    public static function getNavigationBadge(): ?string
    {
        $new = MembershipApplication::where('status', 'new')->count();

        return $new > 0 ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return MembershipApplicationForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identification du candidat')
                    ->schema([
                        TextEntry::make('candidate_type')
                            ->label('Type de candidature')
                            ->formatStateUsing(fn (string $state): string => MembershipApplication::CANDIDATE_TYPES[$state] ?? $state),
                        TextEntry::make('full_name')->label('Nom complet'),
                        TextEntry::make('post_name')->label('Postnom'),
                        TextEntry::make('sex')
                            ->label('Sexe')
                            ->formatStateUsing(fn (string $state): string => ['female' => 'Féminin', 'male' => 'Masculin'][$state] ?? $state),
                        TextEntry::make('birth_date')->label('Date de naissance')->date('d/m/Y'),
                        TextEntry::make('nationality')->label('Nationalité'),
                        TextEntry::make('profession')->label('Profession'),
                        TextEntry::make('institution')->label('Institution'),
                        TextEntry::make('function')->label('Fonction'),
                        TextEntry::make('organization_name')->label('Personne morale')->placeholder('Personne physique'),
                        TextEntry::make('acronym')->label('Sigle'),
                        TextEntry::make('legal_status')->label('Statut juridique'),
                        TextEntry::make('registration_number')->label('Numéro d’enregistrement'),
                        TextEntry::make('address')->label('Adresse'),
                        TextEntry::make('city')->label('Ville'),
                        TextEntry::make('province')->label('Province'),
                        TextEntry::make('country')->label('Pays'),
                        TextEntry::make('phone')->label('Téléphone'),
                        TextEntry::make('email')->label('Courriel')->copyable(),
                        TextEntry::make('website')->label('Site web'),
                    ])
                    ->columns(2),
                Section::make('Adhésion et contribution')
                    ->schema([
                        TextEntry::make('membership_category')
                            ->label('Catégorie souhaitée')
                            ->formatStateUsing(fn (string $state): string => MembershipApplication::MEMBERSHIP_CATEGORIES[$state] ?? $state),
                        TextEntry::make('expertise_areas')
                            ->label('Domaines d’intérêt ou d’expertise')
                            ->state(fn (MembershipApplication $record): string => collect($record->expertise_areas ?? [])
                                ->map(fn (string $value): string => MembershipApplication::EXPERTISE_AREAS[$value] ?? $value)
                                ->when($record->getAttribute('other_expertise'), fn ($areas) => $areas->push('Autre : '.$record->getAttribute('other_expertise')))
                                ->implode(', '))
                            ->columnSpanFull(),
                        TextEntry::make('membership_conditions')
                            ->label('Conditions d’adhésion')
                            ->state(fn (MembershipApplication $record): string => collect($record->membership_conditions ?? [])
                                ->map(fn (string $value): string => MembershipApplication::MEMBERSHIP_CONDITIONS[$value] ?? $value)
                                ->implode("\n"))
                            ->columnSpanFull(),
                        TextEntry::make('financial_commitments')
                            ->label('Engagement financier')
                            ->state(fn (MembershipApplication $record): string => collect($record->financial_commitments ?? [])
                                ->map(fn (string $value): string => MembershipApplication::FINANCIAL_COMMITMENTS[$value] ?? $value)
                                ->implode("\n"))
                            ->columnSpanFull(),
                        TextEntry::make('participation')
                            ->label('Participation aux organes')
                            ->state(fn (MembershipApplication $record): string => collect($record->participation ?? [])
                                ->map(fn (string $value): string => MembershipApplication::PARTICIPATION_ORGANS[$value] ?? $value)
                                ->implode("\n"))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Pièces justificatives')
                    ->schema([
                        TextEntry::make('documents')
                            ->label('Fichiers joints')
                            ->state(fn (MembershipApplication $record): HtmlString => new HtmlString(
                                collect($record->documents ?? [])
                                    ->values()
                                    ->map(fn (array $document, int $index): string => \sprintf(
                                        '<a href="%s">%s</a>',
                                        e(route('admin.membership-applications.documents.download', [
                                            'application' => $record,
                                            'document' => $index,
                                        ])),
                                        e(implode(' — ', array_filter([
                                            MembershipApplication::DOCUMENT_LABELS[$document['type'] ?? ''] ?? null,
                                            $document['name'] ?? 'Télécharger la pièce jointe',
                                        ]))),
                                    ))
                                    ->implode('<br>') ?: 'Aucune pièce jointe',
                            ))
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Section::make('Déclaration')
                    ->schema([
                        TextEntry::make('declarant_name')->label('Déclarant'),
                        TextEntry::make('declared_at')->label('Date de déclaration')->date('d/m/Y'),
                        TextEntry::make('declaration_accepted')
                            ->label('Déclaration acceptée')
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Oui' : 'Non'),
                        TextEntry::make('created_at')->label('Demande reçue le')->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),
                Section::make('Suivi administratif')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Statut')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'new' => 'Nouvelle',
                                'reviewing' => 'En cours d’examen',
                                'approved' => 'Acceptée',
                                'rejected' => 'Refusée',
                                default => $state,
                            }),
                        TextEntry::make('admin_notes')->label('Notes internes')->placeholder('Aucune note'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return MembershipApplicationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembershipApplications::route('/'),
            'view' => ViewMembershipApplication::route('/{record}'),
            'edit' => EditMembershipApplication::route('/{record}/edit'),
        ];
    }
}
