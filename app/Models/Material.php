<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'name', 'category', 'unit', 'reorder_level', 'max_stock', 'location', 'description', 'is_active'];
    protected $casts = ['reorder_level' => 'decimal:3', 'max_stock' => 'decimal:3', 'is_active' => 'boolean'];

    public function stockBalance(): HasMany { return $this->hasMany(StockBalance::class); }
    public function stockLedger(): HasMany { return $this->hasMany(StockLedger::class); }
    public function getCurrentStock() { return $this->stockBalance->sum('quantity'); }
    public function isLowStock(): bool { return $this->getCurrentStock() <= $this->reorder_level; }
    public function scopeActive($query) { return $query->where('is_active', true); }
}
