<?php

namespace App\Filament\Resources\PriceRules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PriceRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('priceBook.name')
                    ->label('Bảng giá')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vehicle.plate_number')
                    ->label('Xe')
                    ->badge()
                    ->color('gray')
                    ->placeholder('Tất cả xe'),

                TextColumn::make('pricing_mode')
                    ->label('Hình thức')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'combo'    => 'info',
                        'standard' => 'success',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'combo'    => 'Combo',
                        'standard' => 'Standard',
                        default    => $state,
                    }),

                TextColumn::make('combo_monthly_price')
                    ->label('Khoán tháng')
                    ->money('VND')
                    ->placeholder('-'),

                TextColumn::make('standard_price_per_km')
                    ->label('Giá/km')
                    ->money('VND')
                    ->placeholder('-'),

                IconColumn::make('toll_included')
                    ->label('Bao cầu đường')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('pricing_mode')
                    ->label('Hình thức tính giá')
                    ->options([
                        'combo'    => 'Combo',
                        'standard' => 'Standard',
                    ]),

                SelectFilter::make('price_book_id')
                    ->label('Bảng giá')
                    ->relationship('priceBook', 'name'),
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
