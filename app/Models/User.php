<?php

namespace App\Models;

// NOTE: This is your existing User model with ONE addition — the
// `ownedRestaurant()` relationship near the bottom. Merge that method
// into your real app/Models/User.php instead of overwriting the file,
// since your actual model likely already has Sanctum/Notifiable/etc.

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'locale',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * The restaurant this user owns (a user is set as owner_id on restaurants).
     * Using hasOne because in this SaaS a restaurant has exactly one owner_id,
     * and in practice one owner account maps to one restaurant.
     */
    public function ownedRestaurant(): HasOne
    {
        return $this->hasOne(Restaurant::class, 'owner_id');
    }
}
