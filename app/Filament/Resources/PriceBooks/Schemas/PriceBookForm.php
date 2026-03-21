<?php

namespace App\Filament\Resources\PriceBooks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PriceBookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin bảng giá')
                ->schema([
                    Select::make('customer_id')
                        ->label('Khách hàng')
                        ->relationship('customer', 'company_name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    TextInput::make('name')
                        ->label('Tên bảng giá')
                        ->required()
                        ->maxLength(255),

                    DatePicker::make('valid_from')
                        ->label('Hiệu lực từ')
                        ->required()
                        ->displayFormat('d/m/Y'),

                    DatePicker::make('valid_to')
                        ->label('Hiệu lực đến')
                        ->displayFormat('d/m/Y'),

                    Toggle::make('is_active')
                        ->label('Đang áp dụng')
                        ->default(true),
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
