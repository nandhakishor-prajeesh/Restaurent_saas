<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Restaurant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id',
        'name',
        'slug',
        'logo_path',
        'primary_color',
        'secondary_color',
        'currency',
        'default_locale',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The user who owns this restaurant.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * All branches belonging to this restaurant.
     */
    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    /**
     * Raw pivot rows (used when we need to touch is_default directly).
     */
    public function restaurantLanguages(): HasMany
    {
        return $this->hasMany(RestaurantLanguage::class);
    }

    /**
     * Languages enabled for this restaurant, with is_default pivot data.
     */
    public function languages(): BelongsToMany
    {
        return $this->belongsToMany(Language::class, 'restaurant_languages')
            ->withPivot(['id', 'is_default'])
            ->withTimestamps();
    }

    public function defaultLanguage()
    {
        return $this->languages()->wherePivot('is_default', 1)->first();
    }

    public function activeSubscription(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
