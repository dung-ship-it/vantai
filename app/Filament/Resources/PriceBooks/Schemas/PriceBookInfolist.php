<?php

namespace App\Filament\Resources\PriceBooks\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PriceBookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('customer.company_name')
                ->label('Khách hàng'),

            TextEntry::make('name')
                ->label('Tên bảng giá'),

            TextEntry::make('valid_from')
                ->label('Hiệu lực từ')
                ->date('d/m/Y'),

            TextEntry::make('valid_to')
                ->label('Hiệu lực đến')
                ->date('d/m/Y')
                ->placeholder('-'),

            IconEntry::make('is_active')
                ->label('Đang áp dụng')
                ->boolean(),

            TextEntry::make('note')
                ->label('Ghi chú')
                ->placeholder('-')
                ->columnSpanFull(),

            TextEntry::make('created_by')
                ->label('Người tạo')
                ->numeric()
                ->placeholder('-'),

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
