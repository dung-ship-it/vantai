<?php

namespace App\Filament\Resources\TripDisputes;

use App\Filament\Resources\TripDisputes\Pages\CreateTripDispute;
use App\Filament\Resources\TripDisputes\Pages\EditTripDispute;
use App\Filament\Resources\TripDisputes\Pages\ListTripDisputes;
use App\Filament\Resources\TripDisputes\Pages\ViewTripDispute;
use App\Filament\Resources\TripDisputes\Schemas\TripDisputeForm;
use App\Filament\Resources\TripDisputes\Schemas\TripDisputeInfolist;
use App\Filament\Resources\TripDisputes\Tables\TripDisputesTable;
use App\Models\TripDispute;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class TripDisputeResource extends Resource
{
    protected static ?string $model = TripDispute::class;
    protected static ?string $modelLabel = 'Khiếu Nại';
    protected static ?string $pluralModelLabel = 'Khiếu Nại';
    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string { return 'heroicon-o-exclamation-triangle'; }
    public static function getNavigationLabel(): string { return 'Khiếu Nại'; }
    public static function getNavigationGroup(): string { return 'Vận Tải'; }

    public static function form(Schema $schema): Schema
    {
        return TripDisputeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TripDisputeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TripDisputesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListTripDisputes::route('/'),
            'create' => CreateTripDispute::route('/create'),
            'view'   => ViewTripDispute::route('/{record}'),
            'edit'   => EditTripDispute::route('/{record}/edit'),
        ];
    }
}
