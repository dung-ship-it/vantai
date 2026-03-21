<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin công ty')
                ->schema([
                    TextInput::make('company_name')
                        ->label('Tên công ty')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('short_name')
                        ->label('Tên viết tắt')
                        ->maxLength(50),

                    TextInput::make('customer_code')
                        ->label('Mã KH')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Tự động tạo'),

                    TextInput::make('tax_code')
                        ->label('Mã số thuế')
                        ->maxLength(20),

                    Textarea::make('legal_address')
                        ->label('Địa chỉ pháp lý')
                        ->rows(2),

                    Textarea::make('invoice_address')
                        ->label('Địa chỉ xuất hóa đơn')
                        ->rows(2),
                ])->columns(2),

            Section::make('Người đại diện')
                ->schema([
                    TextInput::make('legal_representative')
                        ->label('Người đại diện pháp luật')
                        ->maxLength(100),

                    TextInput::make('representative_title')
                        ->label('Chức danh')
                        ->maxLength(100),

                    TextInput::make('primary_contact_name')
                        ->label('Người liên hệ chính')
                        ->maxLength(100),

                    TextInput::make('primary_contact_phone')
                        ->label('SĐT liên hệ')
                        ->tel()
                        ->maxLength(20),

                    TextInput::make('primary_contact_email')
                        ->label('Email liên hệ')
                        ->email()
                        ->maxLength(100),
                ])->columns(2),

            Section::make('Ngân hàng & Thanh toán')
                ->schema([
                    TextInput::make('bank_name')
                        ->label('Tên ngân hàng')
                        ->maxLength(100),

                    TextInput::make('bank_account_number')
                        ->label('Số tài khoản')
                        ->maxLength(50),

                    TextInput::make('bank_branch')
                        ->label('Chi nhánh')
                        ->maxLength(100),

                    TextInput::make('payment_terms')
                        ->label('Điều khoản thanh toán (ngày)')
                        ->numeric()
                        ->default(30),

                    Select::make('billing_cycle')
                        ->label('Chu kỳ xuất bảng kê')
                        ->options([
                            'monthly' => 'Hàng tháng',
                            'weekly'  => 'Hàng tuần',
                        ])
                        ->default('monthly'),

                    TextInput::make('billing_day')
                        ->label('Ngày chốt (trong tháng)')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(31)
                        ->default(25),
                ])->columns(2),

            Section::make('Khác')
                ->schema([
                    Toggle::make('is_active')
                        ->label('Đang hoạt động')
                        ->default(true),

                    Textarea::make('note')
                        ->label('Ghi chú')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}