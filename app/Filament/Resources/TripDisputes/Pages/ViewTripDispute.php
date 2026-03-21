<?php

namespace App\Filament\Resources\TripDisputes\Pages;

use App\Filament\Resources\TripDisputes\TripDisputeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTripDispute extends ViewRecord
{
    protected static string $resource = TripDisputeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
