<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'settable_type',
        'settable_id',
        'key',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    // Relationships
    public function settable()
    {
        return $this->morphTo();
    }
}
