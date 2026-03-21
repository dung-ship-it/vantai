<?php

namespace App\Filament\Resources\PriceRules\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PriceRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin quy tắc')
                ->schema([
                    Select::make('price_book_id')
                        ->label('Bảng giá')
                        ->relationship('priceBook', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('vehicle_id')
                        ->label('Xe')
                        ->relationship('vehicle', 'plate_number')
                        ->searchable()
                        ->preload(),

                    Select::make('pricing_mode')
                        ->label('Hình thức tính giá')
                        ->options([
                            'combo'    => 'Combo (khoán tháng)',
                            'standard' => 'Standard (theo km)',
                        ])
                        ->required()
                        ->reactive(),
                ])->columns(2),

            Section::make('Combo (khoán tháng)')
                ->schema([
                    TextInput::make('combo_monthly_price')
                        ->label('Giá khoán tháng')
                        ->numeric()
                        ->prefix('₫'),

                    TextInput::make('combo_km_limit')
                        ->label('Giới hạn km/tháng')
                        ->numeric()
                        ->suffix('km'),

                    TextInput::make('over_km_price')
                        ->label('Giá vượt km')
                        ->numeric()
                        ->prefix('₫')
                        ->suffix('/km'),
                ])->columns(2)
                ->visible(fn ($get) => $get('pricing_mode') === 'combo'),

            Section::make('Standard (theo km)')
                ->schema([
                    TextInput::make('standard_price_per_km')
                        ->label('Giá theo km')
                        ->numeric()
                        ->prefix('₫')
                        ->suffix('/km'),
                ])->columns(2)
                ->visible(fn ($get) => $get('pricing_mode') === 'standard'),

            Section::make('Phụ phí')
                ->schema([
                    Toggle::make('toll_included')
                        ->label('Đã bao gồm phí cầu đường')
                        ->default(false),

                    TextInput::make('night_surcharge')
                        ->label('Phụ thu ban đêm (%)')
                        ->numeric()
                        ->suffix('%')
                        ->default(0),

                    TextInput::make('holiday_surcharge')
                        ->label('Phụ thu ngày lễ (%)')
                        ->numeric()
                        ->suffix('%')
                        ->default(0),

                    TextInput::make('waiting_fee_per_hour')
                        ->label('Phí chờ/giờ')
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
