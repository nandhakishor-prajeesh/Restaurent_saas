<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'restaurant_id',
        'category_id',
        'name',
        'description',
        'base_price',
        'image_path',
        'sku',
        'is_vegetarian',
        'calories',
        'display_order',
        'status',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'is_vegetarian' => 'boolean',
        'calories' => 'integer',
        'deleted_at' => 'datetime',
    ];

    const STATUSES = ['active', 'inactive'];

    // Relationships
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variations()
    {
        return $this->hasMany(MenuItemVariation::class);
    }

    public function branchOverrides()
    {
        return $this->hasMany(BranchMenuOverride::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function translations()
    {
        return $this->morphMany(Translation::class, 'translatable');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVegetarian($query)
    {
        return $query->where('is_vegetarian', true);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByRestaurant($query, $restaurantId)
    {
        return $query->where('restaurant_id', $restaurantId);
    }

    // Methods
    public function getPriceForBranch(Branch $branch)
    {
        $override = $this->branchOverrides()
                         ->where('branch_id', $branch->id)
                         ->first();

        if ($override && $override->price_override !== null) {
            return $override->price_override;
        }

        return $this->base_price;
    }

    public function isAvailableAtBranch(Branch $branch)
    {
        $override = $this->branchOverrides()
                         ->where('branch_id', $branch->id)
                         ->first();

        if ($override) {
            return $override->is_available;
        }

        return $this->status === 'active';
    }

    public function getDisplayOrderForBranch(Branch $branch)
    {
        $override = $this->branchOverrides()
                         ->where('branch_id', $branch->id)
                         ->first();

        if ($override && $override->display_order_override !== null) {
            return $override->display_order_override;
        }

        return $this->display_order;
    }
}
