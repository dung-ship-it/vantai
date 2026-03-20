<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceRule extends Model
{
    protected $fillable = [
        'price_book_id', 'vehicle_id', 'pricing_mode',
        'combo_monthly_price', 'combo_km_limit', 'over_km_price',
        'standard_price_per_km',
        'toll_included', 'night_surcharge', 'holiday_surcharge',
        'waiting_fee_per_hour', 'note',
    ];

    protected $casts = [
        'toll_included' => 'boolean',
    ];

    public function priceBook()
    {
        return $this->belongsTo(PriceBook::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Tính tiền COMBO cuối tháng
    public function calculateCombo(int $totalKm): array
    {
        $base     = $this->combo_monthly_price;
        $overKm   = max(0, $totalKm - $this->combo_km_limit);
        $overCost = $overKm * $this->over_km_price;
        return [
            'base_amount' => $base,
            'over_km'     => $overKm,
            'over_amount' => $overCost,
            'total'       => $base + $overCost,
        ];
    }

    // Tính tiền STANDARD theo chuyến
    public function calculateStandard(int $km): float
    {
        return $km * $this->standard_price_per_km;
    }
}