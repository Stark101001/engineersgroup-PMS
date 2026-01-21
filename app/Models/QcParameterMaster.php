<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QcParameterMaster extends Model
{
    use HasFactory;
    protected $table = 'qc_parameters_master';
    protected $fillable = ['name', 'category', 'check_type', 'expected_value', 'unit', 'order', 'image_required', 'is_active'];
    protected $casts = ['image_required' => 'boolean', 'is_active' => 'boolean'];
    
    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeForCategory($query, $category) {
        return $query->where(fn($q) => $q->where('category', $category)->orWhereNull('category'));
    }
}
