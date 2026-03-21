<?php

namespace App\Filament\Resources\PriceRules\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PriceRuleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('priceBook.name')
                ->label('Bảng giá'),

            TextEntry::make('vehicle.plate_number')
                ->label('Xe')
                ->placeholder('-'),

            TextEntry::make('pricing_mode')
                ->label('Hình thức tính giá')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'combo'    => 'info',
                    'standard' => 'success',
                    default    => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'combo'    => 'Combo',
                    'standard' => 'Standard',
                    default    => $state,
                }),

            TextEntry::make('combo_monthly_price')
                ->label('Giá khoán tháng')
                ->money('VND')
                ->placeholder('-'),

            TextEntry::make('combo_km_limit')
                ->label('Giới hạn km/tháng')
                ->suffix(' km')
                ->placeholder('-'),

            TextEntry::make('over_km_price')
                ->label('Giá vượt km')
                ->money('VND')
                ->placeholder('-'),

            TextEntry::make('standard_price_per_km')
                ->label('Giá theo km')
                ->money('VND')
                ->placeholder('-'),

            IconEntry::make('toll_included')
                ->label('Bao gồm phí cầu đường')
                ->boolean(),

            TextEntry::make('night_surcharge')
                ->label('Phụ thu ban đêm')
                ->suffix('%')
                ->placeholder('-'),

            TextEntry::make('holiday_surcharge')
                ->label('Phụ thu ngày lễ')
                ->suffix('%')
                ->placeholder('-'),

            TextEntry::make('waiting_fee_per_hour')
                ->label('Phí chờ/giờ')
                ->money('VND')
                ->placeholder('-'),

            TextEntry::make('note')
                ->label('Ghi chú')
                ->placeholder('-')
                ->columnSpanFull(),

            TextEntry::make('created_at')
                ->label('Ngày tạo')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('updated_at')
                ->label('Cập nhật lần cuối')
                ->dateTime()
                ->placeholder('-'),
        ]);
    }
}
