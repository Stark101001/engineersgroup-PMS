<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLedger extends Model
{
    use HasFactory;

    protected $table = 'stock_ledger';

    protected $fillable = [
        'material_id',
        'transaction_type',
        'quantity',
        'balance_after',
        'reference_type',
        'reference_id',
        'created_by',
        'remarks',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'balance_after' => 'decimal:3',
    ];

    const TYPE_INWARD = 'inward';
    const TYPE_ISSUE = 'issue';
    const TYPE_RETURN = 'return';
    const TYPE_ADJUSTMENT = 'adjustment';
    const TYPE_SCRAP = 'scrap';

    // Relationships
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Get the reference model (polymorphic-like)
    public function getReference()
    {
        if (!$this->reference_type || !$this->reference_id) {
            return null;
        }

        $modelClass = match($this->reference_type) {
            'grn' => Grn::class,
            'grn_item' => GrnItem::class,
            default => null,
        };

        return $modelClass ? $modelClass::find($this->reference_id) : null;
    }

    // Scopes
    public function scopeInward($query)
    {
        return $query->where('transaction_type', self::TYPE_INWARD);
    }

    public function scopeIssue($query)
    {
        return $query->where('transaction_type', self::TYPE_ISSUE);
    }
}
