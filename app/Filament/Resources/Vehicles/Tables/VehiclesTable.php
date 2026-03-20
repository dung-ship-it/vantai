<?php

namespace App\Filament\Resources\Vehicles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class VehiclesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('plate_number')
                    ->label('Biển số')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('vehicleType.name')
                    ->label('Loại xe')
                    ->badge()
                    ->sortable(),

                TextColumn::make('fuel_quota')
                    ->label('ĐM xăng')
                    ->suffix(' L/100km')
                    ->sortable(),

                TextColumn::make('registration_expiry')
                    ->label('Hạn đăng kiểm')
                    ->date('d/m/Y')
                    ->color(fn ($record) => $record?->registration_expiry?->isPast() ? 'danger'
                        : ($record?->registration_expiry?->diffInDays() < 30 ? 'warning' : 'success')),

                TextColumn::make('insurance_expiry')
                    ->label('Hạn bảo hiểm')
                    ->date('d/m/Y')
                    ->color(fn ($record) => $record?->insurance_expiry?->isPast() ? 'danger'
                        : ($record?->insurance_expiry?->diffInDays() < 30 ? 'warning' : 'success')),

                IconColumn::make('is_active')
                    ->label('HĐ')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('vehicle_type_id')
                    ->label('Loại xe')
                    ->relationship('vehicleType', 'name'),

                TernaryFilter::make('is_active')->label('Hoạt động'),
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