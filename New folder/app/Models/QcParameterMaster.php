<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QcParameterMaster extends Model
{
    use HasFactory;

    protected $table = 'qc_parameters_master';

    protected $fillable = [
        'name',
        'category',
        'check_type',
        'expected_value',
        'unit',
        'order',
        'image_required',
        'is_active',
    ];

    protected $casts = [
        'image_required' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCategory($query, $category)
    {
        return $query->where(function ($q) use ($category) {
            $q->where('category', $category)
              ->orWhereNull('category');
        });
    }

    // Get default parameters (null category = applies to all)
    public function scopeDefault($query)
    {
        return $query->whereNull('category');
    }
}
