<?php

namespace App\Filament\Resources\Statements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StatementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin bảng kê')
                    ->schema([
                        TextEntry::make('statement_code')
                            ->label('Mã bảng kê')
                            ->weight('bold'),

                        TextEntry::make('customer.company_name')
                            ->label('Khách hàng'),

                        TextEntry::make('period_month')
                            ->label('Kỳ')
                            ->formatStateUsing(fn ($record) => 'Tháng ' . $record->period_month . '/' . $record->period_year),

                        TextEntry::make('status')
                            ->label('Trạng thái')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'draft'     => 'gray',
                                'sent'      => 'warning',
                                'confirmed' => 'info',
                                'locked'    => 'success',
                                default     => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'draft'     => 'Nháp',
                                'sent'      => 'Đã gửi',
                                'confirmed' => 'Đã xác nhận',
                                'locked'    => 'Đã chốt',
                                default     => $state,
                            }),
                    ])->columns(4),

                Section::make('Tổng hợp')
                    ->schema([
                        TextEntry::make('total_km')
                            ->label('Tổng KM')
                            ->numeric(2)
                            ->suffix(' km'),

                        TextEntry::make('total_amount')
                            ->label('Tổng tiền')
                            ->money('VND'),

                        TextEntry::make('note')
                            ->label('Ghi chú')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Xác nhận & Chốt')
                    ->schema([
                        TextEntry::make('createdBy.name')
                            ->label('Người tạo')
                            ->placeholder('-'),

                        TextEntry::make('created_at')
                            ->label('Ngày tạo')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),

                        TextEntry::make('confirmedBy.name')
                            ->label('Người xác nhận')
                            ->placeholder('-'),

                        TextEntry::make('confirmed_at')
                            ->label('Ngày xác nhận')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),

                        TextEntry::make('lockedBy.name')
                            ->label('Người chốt')
                            ->placeholder('-'),

                        TextEntry::make('locked_at')
                            ->label('Ngày chốt')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('-'),
                    ])->columns(2),
            ]);
    }
}
