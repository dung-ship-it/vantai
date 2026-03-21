<?php

namespace App\Filament\Resources\FuelLogs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FuelLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin nhật ký xăng')
                ->schema([
                    Select::make('driver_id')
                        ->label('Lái xe')
                        ->relationship('driver', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('vehicle_id')
                        ->label('Xe')
                        ->relationship('vehicle', 'plate_number')
                        ->searchable()
                        ->preload()
                        ->required(),

                    DatePicker::make('log_date')
                        ->label('Ngày đổ xăng')
                        ->required()
                        ->displayFormat('d/m/Y'),
                ])->columns(2),

            Section::make('Chỉ số & Nhiên liệu')
                ->schema([
                    TextInput::make('km_before')
                        ->label('ODO trước (km)')
                        ->numeric()
                        ->required(),

                    TextInput::make('km_after')
                        ->label('ODO sau (km)')
                        ->numeric(),

                    TextInput::make('liters_filled')
                        ->label('Số lít đổ')
                        ->numeric()
                        ->required()
                        ->suffix('L'),

                    TextInput::make('amount')
                        ->label('Số tiền')
                        ->numeric()
                        ->required()
                        ->prefix('₫'),

                    TextInput::make('actual_consumption')
                        ->label('Mức tiêu thụ thực (L/100km)')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('efficiency_rate')
                        ->label('Hiệu suất (%)')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(false),
                ])->columns(2),

            Section::make('Hóa đơn')
                ->schema([
                    FileUpload::make('receipt_img')
                        ->label('Ảnh hóa đơn')
                        ->image()
                        ->nullable()
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
