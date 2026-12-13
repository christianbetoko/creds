<?php

namespace App\Filament\Resources\TrainingTypes\Pages;

use App\Filament\Resources\TrainingTypes\TrainingTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTrainingTypes extends ManageRecords
{
    protected static string $resource = TrainingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
