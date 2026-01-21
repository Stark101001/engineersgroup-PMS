<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QcCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'supervisor_id',
        'check_date',
        'overall_status',
        'remarks',
    ];

    protected $casts = [
        'check_date' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_CONDITIONAL = 'conditional';

    // Relationships
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(QcParameter::class);
    }

    public function despatchApproval(): HasOne
    {
        return $this->hasOne(DespatchApproval::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('overall_status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('overall_status', self::STATUS_APPROVED);
    }

    // Helper methods
    public function isApproved(): bool
    {
        return $this->overall_status === self::STATUS_APPROVED;
    }

    public function canBeApproved(): bool
    {
        // All parameters must be passed
        return $this->parameters()->where('status', '!=', 'pass')->count() === 0;
    }
}
