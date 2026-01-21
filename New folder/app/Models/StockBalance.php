<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBalance extends Model
{
    use HasFactory;

    protected $table = 'stock_balance';

    protected $fillable = [
        'material_id',
        'location',
        'quantity',
        'last_updated',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'last_updated' => 'datetime',
    ];

    // Relationships
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    // Update stock balance
    public static function updateBalance($materialId, $quantityChange, $location = 'main'): self
    {
        $balance = self::firstOrCreate(
            ['material_id' => $materialId, 'location' => $location],
            ['quantity' => 0]
        );

        $balance->quantity += $quantityChange;
        $balance->last_updated = now();
        $balance->save();

        return $balance;
    }

    // Scopes
    public function scopeForLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('material', function ($q) {
            $q->whereColumn('stock_balance.quantity', '<=', 'materials.reorder_level');
        });
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', '<=', 0);
    }
}
