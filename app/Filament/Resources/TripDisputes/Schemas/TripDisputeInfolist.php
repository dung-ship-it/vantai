<?php

namespace App\Filament\Resources\TripDisputes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TripDisputeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('trip.id')
                ->label('Chuyến xe'),

            TextEntry::make('raisedBy.name')
                ->label('Người khiếu nại'),

            TextEntry::make('status')
                ->label('Trạng thái')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'open'     => 'warning',
                    'resolved' => 'success',
                    'rejected' => 'danger',
                    default    => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'open'     => 'Đang mở',
                    'resolved' => 'Đã giải quyết',
                    'rejected' => 'Từ chối',
                    default    => $state,
                }),

            TextEntry::make('reason')
                ->label('Lý do khiếu nại')
                ->columnSpanFull(),

            TextEntry::make('resolvedBy.name')
                ->label('Người giải quyết')
                ->placeholder('-'),

            TextEntry::make('resolved_at')
                ->label('Ngày giải quyết')
                ->dateTime('d/m/Y H:i')
                ->placeholder('-'),

            TextEntry::make('resolution')
                ->label('Kết quả xử lý')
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
