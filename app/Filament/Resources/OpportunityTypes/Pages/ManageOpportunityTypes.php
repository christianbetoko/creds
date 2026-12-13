<?php

namespace App\Filament\Resources\OpportunityTypes\Pages;

use App\Filament\Resources\OpportunityTypes\OpportunityTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageOpportunityTypes extends ManageRecords
{
    protected static string $resource = OpportunityTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
