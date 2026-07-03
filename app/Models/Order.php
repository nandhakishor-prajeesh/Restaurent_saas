<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'dining_table_id',
        'coupon_id',
        'order_number',
        'customer_name',
        'customer_phone',
        'status',
        'channel',
        'subtotal',
        'discount_total',
        'total',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    const STATUSES = [
        'pending',
        'sent_to_whatsapp',
        'confirmed',
        'preparing',
        'completed',
        'cancelled'
    ];

    const CHANNELS = ['whatsapp', 'web', 'pos'];

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . Str::random(8);
            }
        });
    }

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function diningTable()
    {
        return $this->belongsTo(DiningTable::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Methods
    public function calculateTotals()
    {
        $this->subtotal = $this->items->sum('line_total');
        $this->total = $this->subtotal - $this->discount_total;
        $this->save();
    }
}
