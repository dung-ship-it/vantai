<?php

namespace App\Filament\Resources\Trips\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TripForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin chuyến')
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

                    Select::make('customer_id')
                        ->label('Khách hàng')
                        ->relationship('customer', 'company_name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    DatePicker::make('trip_date')
                        ->label('Ngày chạy')
                        ->required()
                        ->displayFormat('d/m/Y'),

                    Select::make('status')
                        ->label('Trạng thái')
                        ->options([
                            'draft'     => 'Nháp',
                            'submitted' => 'Chờ duyệt',
                            'approved'  => 'Đã duyệt',
                            'rejected'  => 'Từ chối',
                            'confirmed' => 'KH xác nhận',
                        ])
                        ->default('draft')
                        ->required(),
                ])->columns(2),

            Section::make('Hành trình')
                ->schema([
                    TextInput::make('pickup_location')
                        ->label('Điểm đón')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('dropoff_location')
                        ->label('Điểm trả')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('odometer_start')
                        ->label('ODO đầu (km)')
                        ->numeric()
                        ->required(),

                    TextInput::make('odometer_end')
                        ->label('ODO cuối (km)')
                        ->numeric(),

                    TextInput::make('total_km')
                        ->label('Tổng KM')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('toll_fee')
                        ->label('Phí cầu đường')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),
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