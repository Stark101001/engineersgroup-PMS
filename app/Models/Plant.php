<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plant extends Model
{
    protected $fillable = [
        'name', 'code', 'location', 'address', 
        'contact_person', 'contact_phone', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Removed brand relationship
    // public function brand(): BelongsTo
    // {
    //     return $this->belongsTo(Brand::class);
    // }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
