<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status',
        'phone', 'address', 'ktp_image', 'selfie_image',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relationships ──────────────────────────────────────

    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }

    // ── Role Helpers ──────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDriver(): bool
    {
        return $this->role === 'driver';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isRestaurant(): bool
    {
        return $this->role === 'restaurant';
    }

    // ── Status Helpers ────────────────────────────────────

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    // ── Route Helper ──────────────────────────────────────

    /**
     * Returns the named route for this user's dashboard based on role.
     */
    public function dashboardRoute(): string
    {
        return match($this->role) {
            'admin'      => 'admin.dashboard',
            'driver'     => 'driver.dashboard',
            'customer'   => 'customer.home',
            'restaurant' => 'restaurant.dashboard',
            default      => 'login',
        };
    }
}
