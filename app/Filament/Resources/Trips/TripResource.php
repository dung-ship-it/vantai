<?php

namespace App\Filament\Resources\Trips;

use App\Filament\Resources\Trips\Pages\CreateTrip;
use App\Filament\Resources\Trips\Pages\EditTrip;
use App\Filament\Resources\Trips\Pages\ListTrips;
use App\Filament\Resources\Trips\Pages\ViewTrip;
use App\Filament\Resources\Trips\Schemas\TripForm;
use App\Filament\Resources\Trips\Schemas\TripInfolist;
use App\Filament\Resources\Trips\Tables\TripsTable;
use App\Models\Trip;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;
    protected static ?string $modelLabel = 'Chuyến Xe';
    protected static ?string $pluralModelLabel = 'Chuyến Xe';
    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string { return 'heroicon-o-map'; }
    public static function getNavigationLabel(): string { return 'Chuyến Xe'; }
    public static function getNavigationGroup(): string { return 'Vận Tải'; }

    public static function form(Schema $schema): Schema
    {
        return TripForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TripInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripsTable::configure($table);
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