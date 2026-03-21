<?php

namespace App\Filament\Resources\FuelLogs;

use App\Filament\Resources\FuelLogs\Pages\CreateFuelLog;
use App\Filament\Resources\FuelLogs\Pages\EditFuelLog;
use App\Filament\Resources\FuelLogs\Pages\ListFuelLogs;
use App\Filament\Resources\FuelLogs\Pages\ViewFuelLog;
use App\Filament\Resources\FuelLogs\Schemas\FuelLogForm;
use App\Filament\Resources\FuelLogs\Schemas\FuelLogInfolist;
use App\Filament\Resources\FuelLogs\Tables\FuelLogsTable;
use App\Models\FuelLog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class FuelLogResource extends Resource
{
    protected static ?string $model = FuelLog::class;
    protected static ?string $modelLabel = 'Nhật Ký Xăng';
    protected static ?string $pluralModelLabel = 'Nhật Ký Xăng';
    protected static ?int $navigationSort = 3;

    public static function getNavigationIcon(): string { return 'heroicon-o-fire'; }
    public static function getNavigationLabel(): string { return 'Nhật Ký Xăng'; }
    public static function getNavigationGroup(): string { return 'Xe Cộ'; }

    public static function form(Schema $schema): Schema
    {
        return FuelLogForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FuelLogInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FuelLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListFuelLogs::route('/'),
            'create' => CreateFuelLog::route('/create'),
            'view'   => ViewFuelLog::route('/{record}'),
            'edit'   => EditFuelLog::route('/{record}/edit'),
        ];
    }
}
