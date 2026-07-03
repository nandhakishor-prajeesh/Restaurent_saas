<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchStaff extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'user_id',
        'role',
        'status',
    ];

    const ROLES = ['manager', 'staff', 'kitchen_staff', 'waiter'];
    const STATUSES = ['invited', 'active', 'suspended'];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeManagers($query)
    {
        return $query->where('role', 'manager');
    }
}
