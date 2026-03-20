<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'driver_id', 'vehicle_id', 'customer_id',
        'trip_date', 'pickup_location', 'dropoff_location',
        'odometer_start', 'odometer_end', 'total_km',
        'toll_fee', 'toll_receipt_img', 'note', 'status',
        'confirmed_by', 'confirmed_at', 'rejection_reason',
        'approved_by', 'approved_at',
        'statement_id', 'is_billed',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'trip_date'    => 'date',
        'confirmed_at' => 'datetime',
        'approved_at'  => 'datetime',
        'is_billed'    => 'boolean',
    ];

    // Tự tính total_km
    protected static function booted()
    {
        static::saving(function ($trip) {
            if ($trip->odometer_start && $trip->odometer_end) {
                $trip->total_km = $trip->odometer_end - $trip->odometer_start;
            }
        });
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function dropoffs()
    {
        return $this->hasMany(TripDropoff::class)->orderBy('sort_order');
    }

    public function disputes()
    {
        return $this->hasMany(TripDispute::class);
    }

    public function statement()
    {
        return $this->belongsTo(Statement::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeForDriver($query, int $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    public function scopeForCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeUnbilled($query)
    {
        return $query->where('is_billed', false)->where('status', 'confirmed');
    }

    // Helpers
    public function canBeEditedByDriver(): bool
    {
        return in_array($this->status, ['draft', 'rejected']);
    }

    public function canBeConfirmedByCustomer(): bool
    {
        return $this->status === 'approved';
    }
}