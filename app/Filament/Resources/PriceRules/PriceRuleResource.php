<?php

namespace App\Filament\Resources\PriceRules;

use App\Filament\Resources\PriceRules\Pages\CreatePriceRule;
use App\Filament\Resources\PriceRules\Pages\EditPriceRule;
use App\Filament\Resources\PriceRules\Pages\ListPriceRules;
use App\Filament\Resources\PriceRules\Pages\ViewPriceRule;
use App\Filament\Resources\PriceRules\Schemas\PriceRuleForm;
use App\Filament\Resources\PriceRules\Schemas\PriceRuleInfolist;
use App\Filament\Resources\PriceRules\Tables\PriceRulesTable;
use App\Models\PriceRule;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PriceRuleResource extends Resource
{
    protected static ?string $model = PriceRule::class;
    protected static ?string $modelLabel = 'Quy Tắc Giá';
    protected static ?string $pluralModelLabel = 'Quy Tắc Giá';
    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string { return 'heroicon-o-tag'; }
    public static function getNavigationLabel(): string { return 'Quy Tắc Giá'; }
    public static function getNavigationGroup(): string { return 'Bảng Giá'; }

    public static function form(Schema $schema): Schema
    {
        return PriceRuleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PriceRuleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PriceRulesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPriceRules::route('/'),
            'create' => CreatePriceRule::route('/create'),
            'view'   => ViewPriceRule::route('/{record}'),
            'edit'   => EditPriceRule::route('/{record}/edit'),
        ];
    }
}
