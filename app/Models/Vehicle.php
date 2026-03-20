<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'plate_number', 'vehicle_type_id', 'fuel_quota', 'capacity',
        'registration_expiry', 'insurance_expiry', 'road_tax_expiry',
        'fire_insurance_expiry', 'note', 'is_active',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'is_active'              => 'boolean',
        'registration_expiry'    => 'date',
        'insurance_expiry'       => 'date',
        'road_tax_expiry'        => 'date',
        'fire_insurance_expiry'  => 'date',
    ];

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class);
    }

    public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    public function priceRules()
    {
        return $this->hasMany(PriceRule::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Cảnh báo hết hạn trong vòng 30 ngày
    public function scopeExpiringDocuments($query, int $days = 30)
    {
        return $query->where(function ($q) use ($days) {
            $q->whereBetween('registration_expiry', [now(), now()->addDays($days)])
              ->orWhereBetween('insurance_expiry', [now(), now()->addDays($days)])
              ->orWhereBetween('road_tax_expiry', [now(), now()->addDays($days)]);
        });
    }
}