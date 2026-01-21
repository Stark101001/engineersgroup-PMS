<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InwardQcParameter extends Model
{
    use HasFactory;

    protected $fillable = [
        'inward_qc_id',
        'parameter_name',
        'expected_value',
        'actual_value',
        'status',
        'image_url',
        'remarks',
    ];

    const STATUS_PASS = 'pass';
    const STATUS_FAIL = 'fail';
    const STATUS_CONDITIONAL = 'conditional';
    const STATUS_PENDING = 'pending';

    // Relationships
    public function inwardQc(): BelongsTo
    {
        return $this->belongsTo(InwardQc::class);
    }

    // Helpers
    public function isPassed(): bool
    {
        return $this->status === self::STATUS_PASS;
    }

    public function hasImage(): bool
    {
        return !empty($this->image_url);
    }
}
