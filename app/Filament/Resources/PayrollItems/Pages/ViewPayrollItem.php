<?php

namespace App\Filament\Resources\PayrollItems\Pages;

use App\Filament\Resources\PayrollItems\PayrollItemResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPayrollItem extends ViewRecord
{
    protected static string $resource = PayrollItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
