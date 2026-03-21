<?php

namespace App\Filament\Customer\Resources;

use App\Filament\Customer\Resources\TripResource\Pages\ListTrips;
use App\Filament\Customer\Resources\TripResource\Pages\ViewTrip;
use App\Models\Trip;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;
    protected static ?string $modelLabel = 'Chuyến Xe';
    protected static ?string $pluralModelLabel = 'Chuyến Xe';
    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string { return 'heroicon-o-map'; }
    public static function getNavigationLabel(): string { return 'Chuyến Xe'; }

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
            ->defaultSort('trip_date', 'desc')
            ->columns([
                TextColumn::make('trip_date')
                    ->label('Ngày')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('vehicle.plate_number')
                    ->label('Xe')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('pickup_location')
                    ->label('Điểm đón')
                    ->limit(30),

                TextColumn::make('dropoff_location')
                    ->label('Điểm trả')
                    ->limit(30),

                TextColumn::make('total_km')
                    ->label('KM')
                    ->numeric(1)
                    ->suffix(' km')
                    ->sortable(),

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
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrips::route('/'),
            'view'  => ViewTrip::route('/{record}'),
        ];
    }
}
