<?php

namespace App\Filament\Driver\Resources\TripResource\Pages;

use App\Filament\Driver\Resources\TripResource;
use App\Models\Trip;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTrip extends EditRecord
{
    protected static string $resource = TripResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function authorizeAccess(): void
    {
        /** @var Trip $record */
        $record = $this->getRecord();

        abort_unless($record->canBeEditedByDriver(), 403);
    }
}
