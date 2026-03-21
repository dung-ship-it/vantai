<?php

namespace App\Filament\Resources\Statements;

use App\Filament\Resources\Statements\Pages\CreateStatement;
use App\Filament\Resources\Statements\Pages\EditStatement;
use App\Filament\Resources\Statements\Pages\ListStatements;
use App\Filament\Resources\Statements\Pages\ViewStatement;
use App\Filament\Resources\Statements\RelationManagers\TripsRelationManager;
use App\Filament\Resources\Statements\Schemas\StatementForm;
use App\Filament\Resources\Statements\Schemas\StatementInfolist;
use App\Filament\Resources\Statements\Tables\StatementsTable;
use App\Models\Statement;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class StatementResource extends Resource
{
    protected static ?string $model = Statement::class;
    protected static ?string $modelLabel = 'Bảng Kê';
    protected static ?string $pluralModelLabel = 'Bảng Kê';
    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string { return 'heroicon-o-document-text'; }
    public static function getNavigationLabel(): string { return 'Bảng Kê'; }
    public static function getNavigationGroup(): string { return 'Kế Toán'; }

    public static function form(Schema $schema): Schema
    {
        return StatementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StatementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StatementsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListStatements::route('/'),
            'create' => CreateStatement::route('/create'),
            'view'   => ViewStatement::route('/{record}'),
            'edit'   => EditStatement::route('/{record}/edit'),
        ];
    }

    public static function getRelationManagers(): array
    {
        return [
            TripsRelationManager::class,
        ];
    }
}