<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'company_name', 'short_name', 'customer_code',
        'tax_code', 'legal_address', 'invoice_address',
        'legal_representative', 'representative_title',
        'primary_contact_name', 'primary_contact_phone', 'primary_contact_email',
        'bank_name', 'bank_account_number', 'bank_branch',
        'payment_terms', 'billing_cycle', 'billing_day',
        'is_active', 'note', 'created_by', 'updated_by',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function users()
    {
        return $this->hasManyThrough(User::class, CustomerUser::class, 'customer_id', 'id', 'id', 'user_id');
    }

    public function customerUsers()
    {
        return $this->hasMany(CustomerUser::class);
    }

    public function priceBooks()
    {
        return $this->hasMany(PriceBook::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function statements()
    {
        return $this->hasMany(Statement::class);
    }

    // Bảng giá đang active tại một ngày cụ thể
    public function activePriceBook(?string $date = null)
    {
        $date = $date ?? now()->toDateString();
        return $this->priceBooks()
            ->where('valid_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', $date);
            })
            ->where('is_active', true)
            ->latest('valid_from')
            ->first();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Auto generate customer_code
    protected static function booted()
    {
        static::creating(function ($customer) {
            if (empty($customer->customer_code)) {
                $last = static::orderByDesc('id')->first();
                $next = $last ? (intval(substr($last->customer_code, 2)) + 1) : 1;
                $customer->customer_code = 'KH' . str_pad($next, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}