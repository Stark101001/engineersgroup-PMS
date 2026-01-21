<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedger extends Model
{
    use HasFactory;
    protected $table = 'stock_ledger';
    protected $fillable = ['material_id', 'transaction_type', 'quantity', 'balance_after', 'reference_type', 'reference_id', 'created_by', 'remarks'];
    protected $casts = ['quantity' => 'decimal:3', 'balance_after' => 'decimal:3'];

    public function material(): BelongsTo { return $this->belongsTo(Material::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
