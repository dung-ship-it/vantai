<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'avatar',
        'is_active', 'customer_id', 'driver_license',
        'license_expiry', 'employee_code',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'license_expiry'    => 'date',
        ];
    }

    // Filament: chỉ admin & superadmin được vào panel
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->is_active && $this->hasAnyRole(['admin', 'superadmin']);
        }
        return false;
    }

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function customerUsers()
    {
        return $this->hasMany(CustomerUser::class);
    }

    public function trips()
    {
        return $this->hasMany(Trip::class, 'driver_id');
    }

    public function fuelLogs()
    {
        return $this->hasMany(FuelLog::class, 'driver_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDrivers($query)
    {
        return $query->role('driver');
    }

    // Helpers
    public function isDriver(): bool    { return $this->hasRole('driver'); }
    public function isCustomer(): bool  { return $this->hasRole('customer'); }
    public function isDispatcher(): bool{ return $this->hasRole('dispatcher'); }
    public function isAccountant(): bool{ return $this->hasRole('accountant'); }
    public function isAdmin(): bool     { return $this->hasRole('admin'); }
    public function isSuperAdmin(): bool{ return $this->hasRole('superadmin'); }
}