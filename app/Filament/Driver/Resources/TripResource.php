<?php

namespace App\Filament\Driver\Resources;

use App\Filament\Driver\Resources\TripResource\Pages\CreateTrip;
use App\Filament\Driver\Resources\TripResource\Pages\EditTrip;
use App\Filament\Driver\Resources\TripResource\Pages\ListTrips;
use App\Filament\Driver\Resources\TripResource\Pages\ViewTrip;
use App\Models\Trip;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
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
        return parent::getEloquentQuery()->where('driver_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin chuyến')
                ->schema([
                    Select::make('vehicle_id')
                        ->label('Xe')
                        ->relationship('vehicle', 'plate_number', fn (Builder $query) => $query->where('is_active', true))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('customer_id')
                        ->label('Khách hàng')
                        ->relationship('customer', 'company_name', fn (Builder $query) => $query->where('is_active', true))
                        ->searchable()
                        ->preload()
                        ->required(),

                    DatePicker::make('trip_date')
                        ->label('Ngày chạy')
                        ->required()
                        ->displayFormat('d/m/Y'),
                ])->columns(2),

            Section::make('Hành trình')
                ->schema([
                    TextInput::make('pickup_location')
                        ->label('Điểm đón')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('dropoff_location')
                        ->label('Điểm trả')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('odometer_start')
                        ->label('ODO đầu (km)')
                        ->numeric()
                        ->required(),

                    TextInput::make('odometer_end')
                        ->label('ODO cuối (km)')
                        ->numeric(),

                    TextInput::make('toll_fee')
                        ->label('Phí cầu đường')
                        ->numeric()
                        ->prefix('₫')
                        ->default(0),
                ])->columns(2),

            Section::make('Ghi chú')
                ->schema([
                    Textarea::make('note')
                        ->label('Ghi chú')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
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

                TextColumn::make('customer.short_name')
                    ->label('Khách hàng'),

                TextColumn::make('pickup_location')
                    ->label('Điểm đón')
                    ->limit(25),

                TextColumn::make('total_km')
                    ->label('KM')
                    ->numeric(1)
                    ->suffix(' km'),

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
                EditAction::make()
                    ->visible(fn (Trip $record): bool => $record->canBeEditedByDriver()),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListTrips::route('/'),
            'create' => CreateTrip::route('/create'),
            'view'   => ViewTrip::route('/{record}'),
            'edit'   => EditTrip::route('/{record}/edit'),
        ];
    }
}
