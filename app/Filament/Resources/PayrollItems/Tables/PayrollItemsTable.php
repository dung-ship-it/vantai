<?php

namespace App\Filament\Resources\PayrollItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PayrollItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('payroll.payroll_code')
                    ->label('Bảng lương')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('driver.name')
                    ->label('Lái xe')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total_trips')
                    ->label('Chuyến')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('total_km')
                    ->label('Km')
                    ->numeric(1)
                    ->suffix(' km')
                    ->sortable(),

                TextColumn::make('base_salary')
                    ->label('Lương CB')
                    ->money('VND')
                    ->toggleable(),

                TextColumn::make('net_salary')
                    ->label('Thực lĩnh')
                    ->money('VND')
                    ->sortable()
                    ->weight('bold'),
            ])
            ->filters([
                SelectFilter::make('payroll_id')
                    ->label('Bảng lương')
                    ->relationship('payroll', 'payroll_code'),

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
