<?php

namespace App\Filament\Resources\PayrollItems;

use App\Filament\Resources\PayrollItems\Pages\CreatePayrollItem;
use App\Filament\Resources\PayrollItems\Pages\EditPayrollItem;
use App\Filament\Resources\PayrollItems\Pages\ListPayrollItems;
use App\Filament\Resources\PayrollItems\Pages\ViewPayrollItem;
use App\Filament\Resources\PayrollItems\Schemas\PayrollItemForm;
use App\Filament\Resources\PayrollItems\Schemas\PayrollItemInfolist;
use App\Filament\Resources\PayrollItems\Tables\PayrollItemsTable;
use App\Models\PayrollItem;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PayrollItemResource extends Resource
{
    protected static ?string $model = PayrollItem::class;
    protected static ?string $modelLabel = 'Chi Tiết Lương';
    protected static ?string $pluralModelLabel = 'Chi Tiết Lương';
    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string { return 'heroicon-o-currency-dollar'; }
    public static function getNavigationLabel(): string { return 'Chi Tiết Lương'; }
    public static function getNavigationGroup(): string { return 'Nhân Sự'; }

    public static function form(Schema $schema): Schema
    {
        return PayrollItemForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PayrollItemInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PayrollItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPayrollItems::route('/'),
            'create' => CreatePayrollItem::route('/create'),
            'view'   => ViewPayrollItem::route('/{record}'),
            'edit'   => EditPayrollItem::route('/{record}/edit'),
        ];
    }
}
