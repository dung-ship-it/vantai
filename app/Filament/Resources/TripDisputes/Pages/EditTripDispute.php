<?php

namespace App\Filament\Resources\TripDisputes\Pages;

use App\Filament\Resources\TripDisputes\TripDisputeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTripDispute extends EditRecord
{
    protected static string $resource = TripDisputeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
