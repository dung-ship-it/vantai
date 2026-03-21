<?php

namespace App\Filament\Resources\PriceBooks;

use App\Filament\Resources\PriceBooks\Pages\CreatePriceBook;
use App\Filament\Resources\PriceBooks\Pages\EditPriceBook;
use App\Filament\Resources\PriceBooks\Pages\ListPriceBooks;
use App\Filament\Resources\PriceBooks\Pages\ViewPriceBook;
use App\Filament\Resources\PriceBooks\Schemas\PriceBookForm;
use App\Filament\Resources\PriceBooks\Schemas\PriceBookInfolist;
use App\Filament\Resources\PriceBooks\Tables\PriceBooksTable;
use App\Models\PriceBook;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PriceBookResource extends Resource
{
    protected static ?string $model = PriceBook::class;
    protected static ?string $modelLabel = 'Bảng Giá';
    protected static ?string $pluralModelLabel = 'Bảng Giá';
    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string { return 'heroicon-o-book-open'; }
    public static function getNavigationLabel(): string { return 'Bảng Giá'; }
    public static function getNavigationGroup(): string { return 'Bảng Giá'; }

    public static function form(Schema $schema): Schema
    {
        return PriceBookForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PriceBookInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PriceBooksTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPriceBooks::route('/'),
            'create' => CreatePriceBook::route('/create'),
            'view'   => ViewPriceBook::route('/{record}'),
            'edit'   => EditPriceBook::route('/{record}/edit'),
        ];
    }
}
