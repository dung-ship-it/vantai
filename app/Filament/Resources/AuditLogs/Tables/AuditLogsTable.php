<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Người dùng')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('action')
                    ->label('Hành động')
                    ->badge()
                    ->color(fn (string $state): string => match (strtolower($state)) {
                        'create', 'created' => 'success',
                        'update', 'updated' => 'info',
                        'delete', 'deleted' => 'danger',
                        default             => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('auditable_type')
                    ->label('Đối tượng')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => class_basename($state)),

                TextColumn::make('auditable_id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Thời gian')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
