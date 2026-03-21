<?php

namespace App\Filament\Driver\Resources\FuelLogResource\Pages;

use App\Filament\Driver\Resources\FuelLogResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFuelLog extends CreateRecord
{
    protected static string $resource = FuelLogResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['driver_id'] = auth()->id();

        return $data;
    }
}
