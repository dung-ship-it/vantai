<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VehicleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('plate_number'),
                TextEntry::make('vehicle_type_id')
                    ->numeric(),
                TextEntry::make('fuel_quota')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('capacity')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('registration_expiry')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('insurance_expiry')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('road_tax_expiry')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('fire_insurance_expiry')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('note')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('updated_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
