<?php

namespace App\Filament\Driver\Resources\TripResource\Pages;

use App\Filament\Driver\Resources\TripResource;
use Filament\Resources\Pages\ViewRecord;

class ViewTrip extends ViewRecord
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
