<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Resources\Users\Pages\CreateUser;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Thông tin tài khoản')
                ->schema([
                    TextInput::make('name')
                        ->label('Họ tên')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    TextInput::make('password')
                        ->label('Mật khẩu')
                        ->password()
                        ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn ($livewire) => $livewire instanceof CreateUser)
                        ->placeholder('Để trống = không đổi'),

                    TextInput::make('phone')
                        ->label('SĐT')
                        ->tel()
                        ->maxLength(20),

                    Select::make('roles')
                        ->label('Vai trò')
                        ->relationship('roles', 'name')
                        ->preload()
                        ->multiple()
                        ->searchable(),

                    Toggle::make('is_active')
                        ->label('Đang hoạt động')
                        ->default(true),
                ])->columns(2),

            Section::make('Thông tin lái xe')
                ->schema([
                    TextInput::make('employee_code')
                        ->label('Mã nhân viên')
                        ->maxLength(20),

                    TextInput::make('driver_license')
                        ->label('Số GPLX')
                        ->maxLength(20),
                ])->columns(2)
                ->collapsible(),
        ]);
    }
}