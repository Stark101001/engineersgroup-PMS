<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DespatchApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'qc_check_id',
        'manager_id',
        'approval_status',
        'approval_date',
        'remarks',
        'destination',
    ];

    protected $casts = [
        'approval_date' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    // Relationships
    public function qcCheck(): BelongsTo
    {
        return $this->belongsTo(QcCheck::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function gateVerification(): HasOne
    {
        return $this->hasOne(GateVerification::class);
    }

    // Get product through QC check
    public function product()
    {
        return $this->qcCheck->product;
    }

    // Helpers
    public function isApproved(): bool
    {
        return $this->approval_status === self::STATUS_APPROVED;
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('approval_status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('approval_status', self::STATUS_APPROVED);
    }
}
