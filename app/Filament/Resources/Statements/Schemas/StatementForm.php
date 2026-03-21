<?php

namespace App\Filament\Resources\Statements\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StatementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin bảng kê')
                ->schema([
                    Select::make('customer_id')
                        ->label('Khách hàng')
                        ->relationship('customer', 'company_name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('statement_code')
                        ->label('Mã bảng kê')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Tự động tạo'),

                    TextInput::make('period_year')
                        ->label('Năm')
                        ->numeric()
                        ->required()
                        ->default(now()->year),

                    Select::make('period_month')
                        ->label('Tháng')
                        ->options(collect(range(1, 12))->mapWithKeys(fn ($m) => [$m => 'Tháng ' . $m]))
                        ->required()
                        ->default(now()->month),

                    Select::make('status')
                        ->label('Trạng thái')
                        ->options([
                            'draft'     => 'Nháp',
                            'sent'      => 'Đã gửi',
                            'confirmed' => 'Đã xác nhận',
                            'locked'    => 'Đã chốt',
                        ])
                        ->default('draft')
                        ->required(),
                ])->columns(2),

            Section::make('Tổng hợp')
                ->schema([
                    TextInput::make('total_km')
                        ->label('Tổng KM')
                        ->numeric()
                        ->disabled()
                        ->suffix(' km'),

                    TextInput::make('total_amount')
                        ->label('Tổng tiền')
                        ->numeric()
                        ->disabled()
                        ->prefix('₫'),

                    Textarea::make('note')
                        ->label('Ghi chú')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }
}