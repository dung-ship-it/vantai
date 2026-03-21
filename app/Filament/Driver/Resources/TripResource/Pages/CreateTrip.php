<?php

namespace App\Filament\Driver\Resources\TripResource\Pages;

use App\Filament\Driver\Resources\TripResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTrip extends CreateRecord
{
    protected static string $resource = TripResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['driver_id'] = auth()->id();
        $data['status']    = 'draft';

        return $data;
    }
}
