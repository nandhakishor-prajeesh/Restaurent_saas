<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DiningTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'label',
        'qr_token',
        'capacity',
        'status',
    ];

    const STATUSES = ['active', 'inactive'];

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            if (empty($table->qr_token)) {
                $table->qr_token = Str::random(64);
            }
        });
    }

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function qrScans()
    {
        return $this->hasMany(QrScan::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
