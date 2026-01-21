<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category',
        'batch_number',
        'production_date',
        'status',
        'quantity',
        'description',
    ];

    protected $casts = [
        'production_date' => 'date',
    ];

    // Status constants
    const STATUS_PENDING_QC = 'pending_qc';
    const STATUS_QC_APPROVED = 'qc_approved';
    const STATUS_QC_REJECTED = 'qc_rejected';
    const STATUS_DESPATCH_APPROVED = 'despatch_approved';
    const STATUS_DESPATCH_REJECTED = 'despatch_rejected';
    const STATUS_GATE_VERIFIED = 'gate_verified';
    const STATUS_DISPATCHED = 'dispatched';

    // Relationships
    public function qcChecks(): HasMany
    {
        return $this->hasMany(QcCheck::class);
    }

    public function latestQcCheck()
    {
        return $this->hasOne(QcCheck::class)->latestOfMany();
    }

    // Scopes
    public function scopePendingQc($query)
    {
        return $query->where('status', self::STATUS_PENDING_QC);
    }

    public function scopeQcApproved($query)
    {
        return $query->where('status', self::STATUS_QC_APPROVED);
    }

    public function scopeReadyForDespatch($query)
    {
        return $query->whereIn('status', [self::STATUS_QC_APPROVED, self::STATUS_DESPATCH_APPROVED]);
    }
}
