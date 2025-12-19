<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Check if user is owner/manager
     */
    public function isOwner()
    {
        return $this->role === 'owner';
    }

    /**
     * Check if user is admin (master account)
     */
    public function isAdmin()
    {
        return $this->email === 'admin@gmail.com';
    }

    /**
     * Check if user is delivery personnel
     */
    public function isDelivery()
    {
        return $this->role === 'delivery';
    }

    /**
     * Check if user is helper
     */
    public function isHelper()
    {
        return $this->role === 'helper';
    }

    /**
     * Check if user is active
     */
    public function isActive()
    {
        return $this->is_active;
    }

    /**
     * Get orders created by this user
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get deliveries assigned to this user
     */
    public function deliveries()
    {
        return $this->hasMany(Order::class, 'delivery_user_id');
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Create the master admin user
     */
    public static function createMasterAdmin()
    {
        return self::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Master Admin',
                'password' => bcrypt('admin123'),
                'role' => 'owner',
                'is_active' => true,
            ]
        );
    }
}