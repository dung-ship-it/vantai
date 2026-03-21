<?php

namespace App\Filament\Resources\Payrolls\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PayrollForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin bảng lương')
                ->schema([
                    TextInput::make('payroll_code')
                        ->label('Mã bảng lương')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Tự động tạo'),

                    TextInput::make('period_year')
                        ->label('Năm')
                        ->numeric()
                        ->required()
                        ->default(now()->year)
                        ->minValue(2020)
                        ->maxValue(2099),

                    TextInput::make('period_month')
                        ->label('Tháng')
                        ->numeric()
                        ->required()
                        ->default(now()->month)
                        ->minValue(1)
                        ->maxValue(12),

                    Select::make('status')
                        ->label('Trạng thái')
                        ->options([
                            'draft'     => 'Nháp',
                            'submitted' => 'Chờ duyệt',
                            'approved'  => 'Đã duyệt',
                            'rejected'  => 'Từ chối',
                            'paid'      => 'Đã thanh toán',
                        ])
                        ->default('draft')
                        ->required(),

                    TextInput::make('total_amount')
                        ->label('Tổng chi')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),
                ])->columns(2),

            Section::make('Ghi chú & Lý do từ chối')
                ->schema([
                    Textarea::make('rejection_reason')
                        ->label('Lý do từ chối')
                        ->rows(2)
                        ->columnSpanFull(),

                    Textarea::make('note')
                        ->label('Ghi chú')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
