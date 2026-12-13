<?php

namespace App\Filament\Resources\EntryTypes\Pages;

use App\Filament\Resources\EntryTypes\EntryTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageEntryTypes extends ManageRecords
{
    protected static string $resource = EntryTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
