<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchCategoryOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'category_id',
        'is_hidden',
        'display_order_override',
    ];

    protected $casts = [
        'is_hidden' => 'boolean',
        'display_order_override' => 'integer',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
