<?php

namespace App\Filament\Resources\MaintenanceLogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MaintenanceLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('maintenance_date', 'desc')
            ->columns([
                TextColumn::make('maintenance_date')
                    ->label('Ngày')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('vehicle.plate_number')
                    ->label('Xe')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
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

                TextColumn::make('garage')
                    ->label('Gara')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('odometer')
                    ->label('ODO (km)')
                    ->numeric()
                    ->suffix(' km')
                    ->placeholder('-'),

                TextColumn::make('cost')
                    ->label('Chi phí')
                    ->money('VND')
                    ->sortable(),

                TextColumn::make('next_maintenance_date')
                    ->label('Bảo dưỡng tiếp theo')
                    ->date('d/m/Y')
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Loại')
                    ->options([
                        'routine'    => 'Định kỳ',
                        'repair'     => 'Sửa chữa',
                        'inspection' => 'Kiểm định',
                        'other'      => 'Khác',
                    ]),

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
