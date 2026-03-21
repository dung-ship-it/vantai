<?php

namespace App\Filament\Resources\TripDisputes\Pages;

use App\Filament\Resources\TripDisputes\TripDisputeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTripDisputes extends ListRecords
{
    protected static string $resource = TripDisputeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
