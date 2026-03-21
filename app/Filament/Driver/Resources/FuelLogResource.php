<?php

namespace App\Filament\Driver\Resources;

use App\Filament\Driver\Resources\FuelLogResource\Pages\CreateFuelLog;
use App\Filament\Driver\Resources\FuelLogResource\Pages\ListFuelLogs;
use App\Filament\Driver\Resources\FuelLogResource\Pages\ViewFuelLog;
use App\Models\FuelLog;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Builder;

class FuelLogResource extends Resource
{
    protected static ?string $model = FuelLog::class;
    protected static ?string $modelLabel = 'Nhật Ký Xăng';
    protected static ?string $pluralModelLabel = 'Nhật Ký Xăng';
    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string { return 'heroicon-o-fire'; }
    public static function getNavigationLabel(): string { return 'Nhật Ký Xăng'; }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('driver_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin đổ xăng')
                ->schema([
                    Select::make('vehicle_id')
                        ->label('Xe')
                        ->relationship('vehicle', 'plate_number', fn (Builder $query) => $query->where('is_active', true))
                        ->searchable()
                        ->preload()
                        ->required(),

                    DatePicker::make('log_date')
                        ->label('Ngày đổ xăng')
                        ->required()
                        ->displayFormat('d/m/Y'),

                    TextInput::make('km_before')
                        ->label('ODO trước (km)')
                        ->numeric()
                        ->required(),

                    TextInput::make('km_after')
                        ->label('ODO sau (km)')
                        ->numeric(),

                    TextInput::make('liters_filled')
                        ->label('Số lít đổ')
                        ->numeric()
                        ->required()
                        ->suffix('L'),

                    TextInput::make('amount')
                        ->label('Số tiền')
                        ->numeric()
                        ->required()
                        ->prefix('₫'),
                ])->columns(2),

            Section::make('Hóa đơn')
                ->schema([
                    FileUpload::make('receipt_img')
                        ->label('Ảnh hóa đơn')
                        ->image()
                        ->nullable()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('log_date', 'desc')
            ->columns([
                TextColumn::make('log_date')
                    ->label('Ngày đổ')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('vehicle.plate_number')
                    ->label('Xe')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('km_before')
                    ->label('ODO trước')
                    ->numeric()
                    ->suffix(' km'),

                TextColumn::make('liters_filled')
                    ->label('Số lít')
                    ->numeric(1)
                    ->suffix(' L'),

                TextColumn::make('amount')
                    ->label('Số tiền')
                    ->money('VND'),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListFuelLogs::route('/'),
            'create' => CreateFuelLog::route('/create'),
            'view'   => ViewFuelLog::route('/{record}'),
        ];
    }
}
