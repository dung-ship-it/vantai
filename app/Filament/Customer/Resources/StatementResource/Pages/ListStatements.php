<?php

namespace App\Filament\Customer\Resources\StatementResource\Pages;

use App\Filament\Customer\Resources\StatementResource;
use Filament\Resources\Pages\ListRecords;

class ListStatements extends ListRecords
{
    protected static string $resource = StatementResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
