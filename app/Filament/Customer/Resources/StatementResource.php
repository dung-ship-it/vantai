<?php

namespace App\Filament\Customer\Resources;

use App\Filament\Customer\Resources\StatementResource\Pages\ListStatements;
use App\Filament\Customer\Resources\StatementResource\Pages\ViewStatement;
use App\Models\Statement;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;

class StatementResource extends Resource
{
    protected static ?string $model = Statement::class;
    protected static ?string $modelLabel = 'Bảng Kê';
    protected static ?string $pluralModelLabel = 'Bảng Kê';
    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string { return 'heroicon-o-document-text'; }
    public static function getNavigationLabel(): string { return 'Bảng Kê'; }

    public static function getEloquentQuery(): Builder
    {
        $customerId = auth()->user()?->customer_id;

        if (!$customerId) {
            return parent::getEloquentQuery()->whereRaw('1 = 0');
        }

        return parent::getEloquentQuery()->where('customer_id', $customerId);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('period_year', 'desc')
            ->columns([
                TextColumn::make('statement_code')
                    ->label('Mã bảng kê')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('period_year')
                    ->label('Kỳ')
                    ->formatStateUsing(fn ($state, $record): string =>
                        'Tháng ' . $record->period_month . '/' . $state
                    )
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Trạng thái')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft'     => 'gray',
                        'sent'      => 'warning',
                        'confirmed' => 'success',
                        'disputed'  => 'danger',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft'     => 'Nháp',
                        'sent'      => 'Đã gửi',
                        'confirmed' => 'Đã xác nhận',
                        'disputed'  => 'Có khiếu nại',
                        default     => $state,
                    }),

                TextColumn::make('total_km')
                    ->label('Tổng km')
                    ->numeric(1)
                    ->suffix(' km')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Tổng tiền')
                    ->money('VND')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'draft'     => 'Nháp',
                        'sent'      => 'Đã gửi',
                        'confirmed' => 'Đã xác nhận',
                        'disputed'  => 'Có khiếu nại',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStatements::route('/'),
            'view'  => ViewStatement::route('/{record}'),
        ];
    }
}
