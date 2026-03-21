<?php

namespace App\Filament\Resources\Payrolls\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PayrollInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('payroll_code')
                ->label('Mã bảng lương'),

            TextEntry::make('period_year')
                ->label('Năm'),

            TextEntry::make('period_month')
                ->label('Tháng'),

            TextEntry::make('status')
                ->label('Trạng thái')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'draft'     => 'gray',
                    'submitted' => 'warning',
                    'approved'  => 'success',
                    'rejected'  => 'danger',
                    'paid'      => 'info',
                    default     => 'gray',
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'draft'     => 'Nháp',
                    'submitted' => 'Chờ duyệt',
                    'approved'  => 'Đã duyệt',
                    'rejected'  => 'Từ chối',
                    'paid'      => 'Đã thanh toán',
                    default     => $state,
                }),

            TextEntry::make('total_amount')
                ->label('Tổng chi')
                ->money('VND'),

            TextEntry::make('submitted_at')
                ->label('Ngày nộp')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('approved_at')
                ->label('Ngày duyệt')
                ->dateTime()
                ->placeholder('-'),

            TextEntry::make('rejection_reason')
                ->label('Lý do từ chối')
                ->placeholder('-')
                ->columnSpanFull(),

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
