<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatementLine extends Model
{
    protected $fillable = [
        'statement_id', 'vehicle_id', 'trip_id',
        'vehicle_plate_snapshot', 'pricing_mode_snapshot',
        'total_km_snapshot',
        'combo_monthly_price_snapshot', 'combo_km_limit_snapshot',
        'over_km_price_snapshot', 'over_km_actual',
        'standard_price_per_km_snapshot',
        'toll_fee', 'surcharge_amount', 'line_total',
    ];

    public function statement()
    {
        return $this->belongsTo(Statement::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}