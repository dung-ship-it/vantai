<?php

namespace App\Filament\Driver\Resources\FuelLogResource\Pages;

use App\Filament\Driver\Resources\FuelLogResource;
use Filament\Resources\Pages\ViewRecord;

class ViewFuelLog extends ViewRecord
{
    protected static string $resource = FuelLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
