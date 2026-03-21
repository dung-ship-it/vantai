<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statement extends Model
{
    protected $fillable = [
        'customer_id', 'statement_code', 'period_year', 'period_month',
        'status', 'total_amount', 'total_km',
        'created_by', 'confirmed_by', 'confirmed_at',
        'locked_by', 'locked_at', 'note',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'locked_at'    => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function lines()
    {
        return $this->hasMany(StatementLine::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }

    // Auto generate statement_code
    protected static function booted()
    {
        static::creating(function ($statement) {
            if (empty($statement->statement_code)) {
                $customer = Customer::find($statement->customer_id);
                $code     = $customer?->customer_code ?? 'KH000';
                $statement->statement_code = sprintf(
                    'BK%d-%02d-%s',
                    $statement->period_year,
                    $statement->period_month,
                    $code
                );
            }
        });
    }
}