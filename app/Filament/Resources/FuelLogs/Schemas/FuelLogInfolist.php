<?php

namespace App\Filament\Resources\FuelLogs\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FuelLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('driver.name')
                ->label('Lái xe'),

            TextEntry::make('vehicle.plate_number')
                ->label('Xe'),

            TextEntry::make('log_date')
                ->label('Ngày đổ xăng')
                ->date('d/m/Y'),

            TextEntry::make('km_before')
                ->label('ODO trước (km)')
                ->numeric(),

            TextEntry::make('km_after')
                ->label('ODO sau (km)')
                ->numeric()
                ->placeholder('-'),

            TextEntry::make('liters_filled')
                ->label('Số lít đổ')
                ->suffix(' L')
                ->numeric(),

            TextEntry::make('amount')
                ->label('Số tiền')
                ->money('VND'),

            TextEntry::make('actual_consumption')
                ->label('Mức tiêu thụ thực (L/100km)')
                ->numeric(2)
                ->placeholder('-'),

            TextEntry::make('efficiency_rate')
                ->label('Hiệu suất (%)')
                ->numeric(1)
                ->suffix('%')
                ->placeholder('-'),

            ImageEntry::make('receipt_img')
                ->label('Ảnh hóa đơn')
                ->columnSpanFull()
                ->placeholder('-'),

            TextEntry::make('created_at')
                ->label('Ngày tạo')
                ->dateTime(),

            TextEntry::make('updated_at')
                ->label('Cập nhật lần cuối')
                ->dateTime(),
        ]);
    }
}
