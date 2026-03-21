<?php

namespace App\Filament\Resources\PriceBooks\Pages;

use App\Filament\Resources\PriceBooks\PriceBookResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPriceBook extends ViewRecord
{
    protected static string $resource = PriceBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
