<?php

namespace App\Filament\Resources\PayrollItems\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PayrollItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin chi tiết lương')
                ->schema([
                    Select::make('payroll_id')
                        ->label('Bảng lương')
                        ->relationship('payroll', 'payroll_code')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('driver_id')
                        ->label('Lái xe')
                        ->relationship('driver', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('total_trips')
                        ->label('Tổng chuyến')
                        ->numeric()
                        ->default(0),

                    TextInput::make('total_km')
                        ->label('Tổng km')
                        ->numeric()
                        ->suffix('km')
                        ->default(0),
                ])->columns(2),

            Section::make('Các khoản lương')
                ->schema([
                    TextInput::make('base_salary')
                        ->label('Lương cơ bản')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),

                    TextInput::make('fuel_bonus')
                        ->label('Thưởng xăng')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),

                    TextInput::make('kpi_bonus')
                        ->label('Thưởng KPI')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),

                    TextInput::make('deduction')
                        ->label('Khấu trừ')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),

                    TextInput::make('net_salary')
                        ->label('Thực lĩnh')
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
