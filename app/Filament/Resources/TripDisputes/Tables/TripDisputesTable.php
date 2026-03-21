<?php

namespace App\Filament\Resources\TripDisputes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TripDisputesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('trip.id')
                    ->label('Chuyến xe')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('raisedBy.name')
                    ->label('Người khiếu nại')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('reason')
                    ->label('Lý do')
                    ->limit(50)
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Trạng thái')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open'     => 'warning',
                        'resolved' => 'success',
                        'rejected' => 'danger',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open'     => 'Đang mở',
                        'resolved' => 'Đã giải quyết',
                        'rejected' => 'Từ chối',
                        default    => $state,
                    }),

                TextColumn::make('resolved_at')
                    ->label('Ngày giải quyết')
                    ->dateTime('d/m/Y')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'open'     => 'Đang mở',
                        'resolved' => 'Đã giải quyết',
                        'rejected' => 'Từ chối',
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
