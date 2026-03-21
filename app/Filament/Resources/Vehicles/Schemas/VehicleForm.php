<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin xe')
                ->schema([
                    TextInput::make('plate_number')
                        ->label('Biển số')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(20),

                    Select::make('vehicle_type_id')
                        ->label('Loại xe')
                        ->relationship('vehicleType', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('capacity')
                        ->label('Tải trọng (tấn)')
                        ->numeric()
                        ->step(0.1),

                    TextInput::make('fuel_quota')
                        ->label('Định mức xăng (L/100km)')
                        ->numeric()
                        ->step(0.1),

                    Toggle::make('is_active')
                        ->label('Đang hoạt động')
                        ->default(true),
                ])->columns(2),

            Section::make('Giấy tờ xe')
                ->schema([
                    DatePicker::make('registration_expiry')
                        ->label('Hạn đăng kiểm')
                        ->displayFormat('d/m/Y'),

                    DatePicker::make('insurance_expiry')
                        ->label('Hạn bảo hiểm')
                        ->displayFormat('d/m/Y'),

                    DatePicker::make('road_tax_expiry')
                        ->label('Hạn thuế đường bộ')
                        ->displayFormat('d/m/Y'),

                    DatePicker::make('fire_insurance_expiry')
                        ->label('Hạn bảo hiểm PCCC')
                        ->displayFormat('d/m/Y'),
                ])->columns(2),

            Section::make('Ghi chú')
                ->schema([
                    Textarea::make('note')
                        ->label('Ghi chú')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}