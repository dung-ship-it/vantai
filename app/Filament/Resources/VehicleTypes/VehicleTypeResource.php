<?php

namespace App\Filament\Resources\VehicleTypes;

use App\Filament\Resources\VehicleTypes\Pages\CreateVehicleType;
use App\Filament\Resources\VehicleTypes\Pages\EditVehicleType;
use App\Filament\Resources\VehicleTypes\Pages\ListVehicleTypes;
use App\Filament\Resources\VehicleTypes\Pages\ViewVehicleType;
use App\Filament\Resources\VehicleTypes\Schemas\VehicleTypeForm;
use App\Filament\Resources\VehicleTypes\Schemas\VehicleTypeInfolist;
use App\Filament\Resources\VehicleTypes\Tables\VehicleTypesTable;
use App\Models\VehicleType;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class VehicleTypeResource extends Resource
{
    protected static ?string $model = VehicleType::class;
    protected static ?string $modelLabel = 'Loại Xe';
    protected static ?string $pluralModelLabel = 'Loại Xe';
    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string { return 'heroicon-o-tag'; }
    public static function getNavigationLabel(): string { return 'Loại Xe'; }
    public static function getNavigationGroup(): string { return 'Danh Mục'; }

    public static function form(Schema $schema): Schema
    {
        return VehicleTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VehicleTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehicleTypesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListVehicleTypes::route('/'),
            'create' => CreateVehicleType::route('/create'),
            'view'   => ViewVehicleType::route('/{record}'),
            'edit'   => EditVehicleType::route('/{record}/edit'),
        ];
    }
}