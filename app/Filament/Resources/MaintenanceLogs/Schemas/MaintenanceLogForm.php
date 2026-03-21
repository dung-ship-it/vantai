<?php

namespace App\Filament\Resources\MaintenanceLogs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MaintenanceLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin bảo dưỡng')
                ->schema([
                    Select::make('vehicle_id')
                        ->label('Xe')
                        ->relationship('vehicle', 'plate_number')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('type')
                        ->label('Loại')
                        ->options([
                            'routine'     => 'Định kỳ',
                            'repair'      => 'Sửa chữa',
                            'inspection'  => 'Kiểm định',
                            'other'       => 'Khác',
                        ])
                        ->required(),

                    DatePicker::make('maintenance_date')
                        ->label('Ngày bảo dưỡng')
                        ->required()
                        ->displayFormat('d/m/Y'),

                    DatePicker::make('next_maintenance_date')
                        ->label('Ngày bảo dưỡng tiếp theo')
                        ->displayFormat('d/m/Y'),

                    TextInput::make('odometer')
                        ->label('Số km (ODO)')
                        ->numeric()
                        ->suffix('km'),

                    TextInput::make('cost')
                        ->label('Chi phí')
                        ->numeric()
                        ->prefix('₫'),

                    TextInput::make('garage')
                        ->label('Gara / Nơi sửa chữa')
                        ->maxLength(255),
                ])->columns(2),

            Section::make('Mô tả & Ghi chú')
                ->schema([
                    Textarea::make('description')
                        ->label('Mô tả công việc')
                        ->rows(3)
                        ->columnSpanFull(),

                    Textarea::make('note')
                        ->label('Ghi chú')
                        ->rows(2)
                        ->columnSpanFull(),
                ]),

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
