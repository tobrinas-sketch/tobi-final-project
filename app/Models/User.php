<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'contact_info',
        'account_status',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get all reservations for the user.
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'user_id', 'id');
    }

    /**
     * Get the administrator record for the user.
     */
    public function administrator(): HasOne
    {
        return $this->hasOne(Administrator::class, 'user_id', 'id');
    }

    /**
     * Check if user is a system administrator.
     */
    public function isSysAdmin(): bool
    {
        return $this->role === 'system_admin';
    }

    /**
     * Check if user is a parking administrator.
     */
    public function isParkingAdmin(): bool
    {
        return $this->role === 'parking_admin';
    }

    /**
     * Check if user is a driver/user.
     */
    public function isDriver(): bool
    {
        return $this->role === 'driver';
    }
}
