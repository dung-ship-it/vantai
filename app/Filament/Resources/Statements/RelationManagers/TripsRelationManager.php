<?php

namespace App\Filament\Resources\Statements\RelationManagers;

use App\Models\Trip;
use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TripsRelationManager extends RelationManager
{
    protected static string $relationship = 'trips';

    protected static ?string $title = 'Danh sách chuyến xe';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('trip_date')
                    ->label('Ngày')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('driver.name')
                    ->label('Lái xe')
                    ->searchable(),

                TextColumn::make('vehicle.plate_number')
                    ->label('Biển số xe')
                    ->searchable(),

                TextColumn::make('vehicle.capacity')
                    ->label('Tải trọng (tấn)')
                    ->numeric(2),

                TextColumn::make('customer.company_name')
                    ->label('Khách hàng')
                    ->searchable(),

                TextColumn::make('pickup_location')
                    ->label('Điểm đón')
                    ->limit(30)
                    ->searchable(),

                TextColumn::make('dropoff_location')
                    ->label('Điểm đến')
                    ->limit(30)
                    ->searchable(),

                TextColumn::make('odometer_start')
                    ->label('ODO đầu (km)')
                    ->numeric(),

                TextColumn::make('odometer_end')
                    ->label('ODO cuối (km)')
                    ->numeric(),

                TextColumn::make('total_km')
                    ->label('Tổng KM')
                    ->numeric(2)
                    ->suffix(' km'),

                TextColumn::make('toll_fee')
                    ->label('Vé cầu đường')
                    ->money('VND'),

                TextColumn::make('note')
                    ->label('Ghi chú')
                    ->limit(30)
                    ->placeholder('-'),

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
                        'confirmed' => 'Hoàn thành',
                        default     => $state,
                    }),

                TextColumn::make('confirmedBy.name')
                    ->label('KH duyệt')
                    ->placeholder('-')
                    ->description(fn (Trip $record): string => $record->confirmed_at ? $record->confirmed_at->format('d/m/Y H:i') : ''),
            ])
            ->defaultSort('trip_date', 'desc')
            ->headerActions([
                AttachAction::make()
                    ->label('Gán chuyến vào bảng kê')
                    ->recordTitle(fn (Trip $record): string => $record->trip_date?->format('d/m/Y') . ' - ' . ($record->vehicle?->plate_number ?? '') . ' - ' . ($record->customer?->company_name ?? ''))
                    ->recordSelectSearchColumns(['pickup_location', 'dropoff_location'])
                    ->preloadRecordSelect()
                    ->after(function (): void {
                        $this->recalculateTotals();
                    }),
            ])
            ->recordActions([
                DetachAction::make()
                    ->label('Bỏ khỏi bảng kê')
                    ->after(function (): void {
                        $this->recalculateTotals();
                    }),
            ])
            ->toolbarActions([
                \Filament\Actions\BulkActionGroup::make([
                    DetachBulkAction::make()
                        ->label('Bỏ khỏi bảng kê')
                        ->after(function (): void {
                            $this->recalculateTotals();
                        }),
                ]),
            ]);
    }

    protected function recalculateTotals(): void
    {
        $statement = $this->getOwnerRecord();
        $trips = $statement->trips;

        $statement->update([
            'total_km' => $trips->sum('total_km'),
        ]);
    }
}
