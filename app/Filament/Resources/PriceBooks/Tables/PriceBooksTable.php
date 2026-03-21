<?php

namespace App\Filament\Resources\PriceBooks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PriceBooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('valid_from', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Tên bảng giá')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('customer.company_name')
                    ->label('Khách hàng')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('valid_from')
                    ->label('Từ ngày')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('valid_to')
                    ->label('Đến ngày')
                    ->date('d/m/Y')
                    ->placeholder('Không giới hạn'),

                TextColumn::make('priceRules_count')
                    ->label('Quy tắc')
                    ->counts('priceRules')
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->label('Hoạt động')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Đang áp dụng'),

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
