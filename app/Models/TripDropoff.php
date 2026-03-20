<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripDropoff extends Model
{
    protected $fillable = ['trip_id', 'sort_order', 'location', 'note'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}