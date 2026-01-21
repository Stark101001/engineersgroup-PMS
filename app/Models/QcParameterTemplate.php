<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QcParameterTemplate extends Model
{
    protected $fillable = [
        'category_id', 'name', 'code', 'type', 'unit',
        'expected_value', 'min_value', 'max_value', 'options',
        'is_mandatory', 'requires_image', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'requires_image' => 'boolean',
        'is_active' => 'boolean',
        'options' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }
}
