<?php

namespace App\Filament\Resources\PartnershipTypes\Pages;

use App\Filament\Resources\PartnershipTypes\PartnershipTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePartnershipTypes extends ManageRecords
{
    protected static string $resource = PartnershipTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
