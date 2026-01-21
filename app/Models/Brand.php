<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = [
        'name', 'code', 'logo', 'description', 'primary_industry', 'key_feature', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
