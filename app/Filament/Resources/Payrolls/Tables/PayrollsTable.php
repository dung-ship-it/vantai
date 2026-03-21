<?php

namespace App\Filament\Resources\Payrolls\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PayrollsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('period_year', 'desc')
            ->columns([
                TextColumn::make('payroll_code')
                    ->label('Mã bảng lương')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('period_year')
                    ->label('Năm')
                    ->sortable(),

                TextColumn::make('period_month')
                    ->label('Tháng')
                    ->sortable()
                    ->formatStateUsing(fn (int $state): string => 'Tháng ' . $state),

                TextColumn::make('status')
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

                TextColumn::make('total_amount')
                    ->label('Tổng chi')
                    ->money('VND')
                    ->sortable(),

                TextColumn::make('items_count')
                    ->label('Nhân sự')
                    ->counts('items')
                    ->badge()
                    ->color('info'),

                TextColumn::make('approved_at')
                    ->label('Ngày duyệt')
                    ->dateTime('d/m/Y')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'draft'     => 'Nháp',
                        'submitted' => 'Chờ duyệt',
                        'approved'  => 'Đã duyệt',
                        'rejected'  => 'Từ chối',
                        'paid'      => 'Đã thanh toán',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
