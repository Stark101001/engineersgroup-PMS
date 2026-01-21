<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'code', 'contact_person', 'phone', 'email', 'address', 'gst_number', 'rating', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function grns(): HasMany { return $this->hasMany(Grn::class); }
    public function scopeActive($query) { return $query->where('is_active', true); }
}
