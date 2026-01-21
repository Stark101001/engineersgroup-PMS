<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'unit',
        'reorder_level',
        'max_stock',
        'location',
        'description',
        'is_active',
    ];

    protected $casts = [
        'reorder_level' => 'decimal:3',
        'max_stock' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function grnItems(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }

    public function stockLedger(): HasMany
    {
        return $this->hasMany(StockLedger::class);
    }

    public function stockBalance(): HasMany
    {
        return $this->hasMany(StockBalance::class);
    }

    // Get current total stock
    public function getCurrentStock($location = null)
    {
        $query = $this->stockBalance();
        if ($location) {
            $query->where('location', $location);
        }
        return $query->sum('quantity');
    }

    // Check if low stock
    public function isLowStock(): bool
    {
        return $this->getCurrentStock() <= $this->reorder_level;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('stockBalance', function ($q) {
            $q->whereRaw('quantity <= materials.reorder_level');
        });
    }
}
