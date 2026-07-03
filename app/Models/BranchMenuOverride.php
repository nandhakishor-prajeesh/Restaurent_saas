<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchMenuOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'menu_item_id',
        'price_override',
        'is_hidden',
        'is_available',
        'is_featured',
        'special_price',
        'special_starts_at',
        'special_ends_at',
        'display_order_override',
    ];

    protected $casts = [
        'price_override' => 'decimal:2',
        'special_price' => 'decimal:2',
        'is_hidden' => 'boolean',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'special_starts_at' => 'datetime',
        'special_ends_at' => 'datetime',
        'display_order_override' => 'integer',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    // Scopes
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeHidden($query)
    {
        return $query->where('is_hidden', true);
    }

    public function scopeHasSpecialPrice($query)
    {
        return $query->whereNotNull('special_price')
                     ->where('special_starts_at', '<=', now())
                     ->where('special_ends_at', '>=', now());
    }
}
