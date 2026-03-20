<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_id', 'driver_id', 'total_trips', 'total_km',
        'base_salary', 'fuel_bonus', 'kpi_bonus', 'deduction',
        'net_salary', 'note',
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}