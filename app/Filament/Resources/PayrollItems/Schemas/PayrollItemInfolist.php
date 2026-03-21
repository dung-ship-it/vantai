<?php

namespace App\Filament\Resources\PayrollItems\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PayrollItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('payroll.payroll_code')
                ->label('Bảng lương'),

            TextEntry::make('driver.name')
                ->label('Lái xe'),

            TextEntry::make('total_trips')
                ->label('Tổng chuyến')
                ->numeric(),

            TextEntry::make('total_km')
                ->label('Tổng km')
                ->suffix(' km')
                ->numeric(),

            TextEntry::make('base_salary')
                ->label('Lương cơ bản')
                ->money('VND'),

            TextEntry::make('fuel_bonus')
                ->label('Thưởng xăng')
                ->money('VND'),

            TextEntry::make('kpi_bonus')
                ->label('Thưởng KPI')
                ->money('VND'),

            TextEntry::make('deduction')
                ->label('Khấu trừ')
                ->money('VND'),

            TextEntry::make('net_salary')
                ->label('Thực lĩnh')
                ->money('VND'),

            TextEntry::make('note')
                ->label('Ghi chú')
                ->placeholder('-')
                ->columnSpanFull(),

            TextEntry::make('created_at')
                ->label('Ngày tạo')
                ->dateTime(),

            TextEntry::make('updated_at')
                ->label('Cập nhật lần cuối')
                ->dateTime(),
        ]);
    }
}
