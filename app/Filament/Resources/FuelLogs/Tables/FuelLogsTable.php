<?php

namespace App\Filament\Resources\FuelLogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FuelLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('log_date', 'desc')
            ->columns([
                TextColumn::make('log_date')
                    ->label('Ngày đổ')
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

                TextColumn::make('km_before')
                    ->label('ODO trước')
                    ->numeric()
                    ->suffix(' km'),

                TextColumn::make('liters_filled')
                    ->label('Số lít')
                    ->numeric(1)
                    ->suffix(' L')
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('Số tiền')
                    ->money('VND')
                    ->sortable(),

                TextColumn::make('actual_consumption')
                    ->label('Tiêu thụ (L/100km)')
                    ->numeric(2)
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('efficiency_rate')
                    ->label('Hiệu suất (%)')
                    ->numeric(1)
                    ->suffix('%')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('driver_id')
                    ->label('Lái xe')
                    ->relationship('driver', 'name'),

                SelectFilter::make('vehicle_id')
                    ->label('Xe')
                    ->relationship('vehicle', 'plate_number'),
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
