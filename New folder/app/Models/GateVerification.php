<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GateVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'despatch_approval_id',
        'security_id',
        'verification_status',
        'verification_date',
        'remarks',
        'vehicle_number',
        'driver_name',
        'driver_phone',
    ];

    protected $casts = [
        'verification_date' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';
    const STATUS_HOLD = 'hold';

    // Relationships
    public function despatchApproval(): BelongsTo
    {
        return $this->belongsTo(DespatchApproval::class);
    }

    public function security(): BelongsTo
    {
        return $this->belongsTo(User::class, 'security_id');
    }

    // Helpers
    public function isVerified(): bool
    {
        return $this->verification_status === self::STATUS_VERIFIED;
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('verification_status', self::STATUS_PENDING);
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', self::STATUS_VERIFIED);
    }
}
