<?php

namespace App\Filament\Resources\MaintenanceLogs\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MaintenanceLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('vehicle.plate_number')
                ->label('Xe'),

            TextEntry::make('type')
                ->label('Loại')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'routine'    => 'success',
                    'repair'     => 'warning',
                    'inspection' => 'info',
                    default      => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'routine'    => 'Định kỳ',
                    'repair'     => 'Sửa chữa',
                    'inspection' => 'Kiểm định',
                    'other'      => 'Khác',
                    default      => $state,
                }),

            TextEntry::make('maintenance_date')
                ->label('Ngày bảo dưỡng')
                ->date('d/m/Y'),

            TextEntry::make('next_maintenance_date')
                ->label('Ngày bảo dưỡng tiếp theo')
                ->date('d/m/Y')
                ->placeholder('-'),

            TextEntry::make('odometer')
                ->label('Số km (ODO)')
                ->suffix(' km')
                ->placeholder('-'),

            TextEntry::make('cost')
                ->label('Chi phí')
                ->money('VND')
                ->placeholder('-'),

            TextEntry::make('garage')
                ->label('Gara / Nơi sửa chữa')
                ->placeholder('-'),

            TextEntry::make('description')
                ->label('Mô tả công việc')
                ->placeholder('-')
                ->columnSpanFull(),

            TextEntry::make('note')
                ->label('Ghi chú')
                ->placeholder('-')
                ->columnSpanFull(),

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
