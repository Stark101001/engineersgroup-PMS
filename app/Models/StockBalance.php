<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBalance extends Model
{
    use HasFactory;
    protected $table = 'stock_balance';
    protected $fillable = ['material_id', 'location', 'quantity', 'last_updated'];
    protected $casts = ['quantity' => 'decimal:3', 'last_updated' => 'datetime'];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\UnitScope);
    }
    
    public function plant(): BelongsTo { return $this->belongsTo(Plant::class); }

    public function material(): BelongsTo { return $this->belongsTo(Material::class); }

    public static function updateBalance($materialId, $quantityChange, $location = 'main'): self
    {
        $balance = self::firstOrCreate(['material_id' => $materialId, 'location' => $location], ['quantity' => 0]);
        $balance->quantity += $quantityChange;
        $balance->last_updated = now();
        $balance->save();
        return $balance;
    }
}
