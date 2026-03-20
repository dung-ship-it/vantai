<?php

namespace App\Filament\Resources\Trips\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TripsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('trip_date', 'desc')
            ->columns([
                TextColumn::make('trip_date')
                    ->label('Ngày')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('driver.name')
                    ->label('Lái xe')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle.plate_number')
                    ->label('Xe')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('customer.short_name')
                    ->label('Khách hàng')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pickup_location')
                    ->label('Điểm đón')
                    ->limit(30)
                    ->toggleable(),

                TextColumn::make('total_km')
                    ->label('KM')
                    ->numeric(1)
                    ->suffix(' km')
                    ->sortable(),

                TextColumn::make('toll_fee')
                    ->label('Cầu đường')
                    ->money('VND')
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Trạng thái')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft'     => 'gray',
                        'submitted' => 'warning',
                        'approved'  => 'info',
                        'rejected'  => 'danger',
                        'confirmed' => 'success',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft'     => 'Nháp',
                        'submitted' => 'Chờ duyệt',
                        'approved'  => 'Đã duyệt',
                        'rejected'  => 'Từ chối',
                        'confirmed' => 'KH xác nhận',
                        default     => $state,
                    }),

                IconColumn::make('is_billed')
                    ->label('Đã xuất BK')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'draft'     => 'Nháp',
                        'submitted' => 'Chờ duyệt',
                        'approved'  => 'Đã duyệt',
                        'rejected'  => 'Từ chối',
                        'confirmed' => 'KH xác nhận',
                    ]),

                SelectFilter::make('customer_id')
                    ->label('Khách hàng')
                    ->relationship('customer', 'company_name'),

                SelectFilter::make('driver_id')
                    ->label('Lái xe')
                    ->relationship('driver', 'name'),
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