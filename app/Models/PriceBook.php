<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceBook extends Model
{
    protected $fillable = [
        'customer_id', 'name', 'valid_from', 'valid_to',
        'is_active', 'note', 'created_by',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_to'   => 'date',
        'is_active'  => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function priceRules()
    {
        return $this->hasMany(PriceRule::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isValidOn(string $date): bool
    {
        return $this->valid_from->lte($date)
            && ($this->valid_to === null || $this->valid_to->gte($date));
    }
}