<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Statement;
use App\Models\Trip;
use App\Models\Vehicle;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Chuyến hôm nay', Trip::whereDate('trip_date', today())->count())
                ->color('success')->icon('heroicon-o-map'),
            Stat::make('Xe hoạt động', Vehicle::where('is_active', true)->count())
                ->color('info')->icon('heroicon-o-truck'),
            Stat::make('Khách hàng', Customer::where('is_active', true)->count())
                ->color('warning')->icon('heroicon-o-building-office'),
            Stat::make('Bảng kê chờ xác nhận', Statement::where('status', 'sent')->count())
                ->color('danger')->icon('heroicon-o-document-text'),
        ];
    }
}
