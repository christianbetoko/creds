<?php

namespace App\Filament\Resources\ResourceDocuments\Pages;

use App\Filament\Resources\ResourceDocuments\ResourceDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageResourceDocuments extends ManageRecords
{
    protected static string $resource = ResourceDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
