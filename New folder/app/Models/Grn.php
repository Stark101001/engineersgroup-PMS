<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grn extends Model
{
    use HasFactory;

    protected $fillable = [
        'grn_number',
        'supplier_id',
        'created_by',
        'receipt_date',
        'po_reference',
        'challan_number',
        'vehicle_number',
        'status',
        'remarks',
    ];

    protected $casts = [
        'receipt_date' => 'date',
    ];

    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING_QC = 'pending_qc';
    const STATUS_QC_APPROVED = 'qc_approved';
    const STATUS_QC_REJECTED = 'qc_rejected';
    const STATUS_PARTIAL_APPROVED = 'partial_approved';
    const STATUS_STOCK_UPDATED = 'stock_updated';

    // Relationships
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(GrnItem::class);
    }

    // Auto-generate GRN number
    public static function generateGrnNumber(): string
    {
        $prefix = 'GRN';
        $year = date('Y');
        $lastGrn = self::where('grn_number', 'like', "{$prefix}-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastGrn) {
            $lastNumber = intval(substr($lastGrn->grn_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "{$prefix}-{$year}-{$newNumber}";
    }

    // Scopes
    public function scopePendingQc($query)
    {
        return $query->where('status', self::STATUS_PENDING_QC);
    }

    public function scopeApproved($query)
    {
        return $query->whereIn('status', [self::STATUS_QC_APPROVED, self::STATUS_PARTIAL_APPROVED]);
    }
}
