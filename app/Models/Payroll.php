<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'payroll_code', 'period_year', 'period_month', 'status',
        'total_amount', 'created_by', 'submitted_by', 'submitted_at',
        'approved_by', 'approved_at', 'rejection_reason', 'note',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    protected static function booted()
    {
        static::creating(function ($payroll) {
            if (empty($payroll->payroll_code)) {
                $payroll->payroll_code = sprintf(
                    'LUONG-%d-%02d',
                    $payroll->period_year,
                    $payroll->period_month
                );
            }
        });
    }
}