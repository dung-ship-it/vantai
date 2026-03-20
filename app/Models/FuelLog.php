<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelLog extends Model
{
    protected $fillable = [
        'driver_id', 'vehicle_id', 'log_date',
        'km_before', 'km_after', 'liters_filled', 'amount',
        'receipt_img', 'actual_consumption', 'efficiency_rate',
    ];

    protected $casts = ['log_date' => 'date'];

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Tính KPI xăng khi có km_after
    public function calculateKpi(): void
    {
        if ($this->km_after && $this->km_before && $this->liters_filled > 0) {
            $distance = $this->km_after - $this->km_before;
            if ($distance > 0) {
                $this->actual_consumption = ($this->liters_filled / $distance) * 100;
                $quota = $this->vehicle->fuel_quota;
                if ($quota > 0) {
                    $this->efficiency_rate = ($quota / $this->actual_consumption) * 100;
                }
            }
        }
    }
}