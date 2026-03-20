<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripDispute extends Model
{
    protected $fillable = [
        'trip_id', 'raised_by', 'reason', 'status',
        'resolution', 'resolved_by', 'resolved_at',
    ];

    protected $casts = ['resolved_at' => 'datetime'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function raisedBy()
    {
        return $this->belongsTo(User::class, 'raised_by');
    }

    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}