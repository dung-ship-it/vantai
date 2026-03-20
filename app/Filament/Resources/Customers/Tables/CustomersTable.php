<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer_code')
                    ->label('Mã KH')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('company_name')
                    ->label('Tên công ty')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('short_name')
                    ->label('Tên viết tắt')
                    ->searchable(),

                TextColumn::make('primary_contact_phone')
                    ->label('SĐT')
                    ->searchable(),

                TextColumn::make('payment_terms')
                    ->label('Thanh toán')
                    ->suffix(' ngày'),

                TextColumn::make('trips_count')
                    ->label('Chuyến')
                    ->counts('trips')
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->label('HĐ')
                    ->boolean(),
            ])
            ->filters([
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