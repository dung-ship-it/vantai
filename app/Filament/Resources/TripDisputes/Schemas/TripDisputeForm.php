<?php

namespace App\Filament\Resources\TripDisputes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TripDisputeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin khiếu nại')
                ->schema([
                    Select::make('trip_id')
                        ->label('Chuyến xe')
                        ->relationship('trip', 'id')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('raised_by')
                        ->label('Người khiếu nại')
                        ->relationship('raisedBy', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Select::make('status')
                        ->label('Trạng thái')
                        ->options([
                            'open'     => 'Đang mở',
                            'resolved' => 'Đã giải quyết',
                            'rejected' => 'Từ chối',
                        ])
                        ->default('open')
                        ->required(),

                    Textarea::make('reason')
                        ->label('Lý do khiếu nại')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Giải quyết')
                ->schema([
                    Select::make('resolved_by')
                        ->label('Người giải quyết')
                        ->relationship('resolvedBy', 'name')
                        ->searchable()
                        ->preload(),

                    DateTimePicker::make('resolved_at')
                        ->label('Ngày giải quyết')
                        ->displayFormat('d/m/Y H:i'),

                    Textarea::make('resolution')
                        ->label('Kết quả xử lý')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }
}
