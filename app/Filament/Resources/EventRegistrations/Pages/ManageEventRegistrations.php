<?php

namespace App\Filament\Resources\EventRegistrations\Pages;

use App\Filament\Resources\EventRegistrations\EventRegistrationResource;
use Filament\Resources\Pages\ManageRecords;

class ManageEventRegistrations extends ManageRecords
{
    protected static string $resource = EventRegistrationResource::class;
}
