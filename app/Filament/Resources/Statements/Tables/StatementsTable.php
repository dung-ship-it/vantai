<?php

namespace App\Filament\Resources\Statements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StatementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('period_year', 'desc')
            ->columns([
                TextColumn::make('statement_code')
                    ->label('Mã BK')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('customer.short_name')
                    ->label('Khách hàng')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('period_month')
                    ->label('Kỳ')
                    ->formatStateUsing(fn ($record) => 'T' . $record->period_month . '/' . $record->period_year)
                    ->sortable(),

                TextColumn::make('trips_count')
                    ->label('Số chuyến')
                    ->counts('trips')
                    ->sortable(),

                TextColumn::make('total_km')
                    ->label('Tổng KM')
                    ->numeric(2)
                    ->suffix(' km'),

                TextColumn::make('total_amount')
                    ->label('Tổng tiền')
                    ->money('VND')
                    ->sortable(),

                TextColumn::make('status')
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

                TextColumn::make('created_at')
                    ->label('Tạo lúc')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'draft'     => 'Nháp',
                        'sent'      => 'Đã gửi',
                        'confirmed' => 'Đã xác nhận',
                        'locked'    => 'Đã chốt',
                    ]),

                SelectFilter::make('customer_id')
                    ->label('Khách hàng')
                    ->relationship('customer', 'company_name'),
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