<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GateVerification extends Model
{
    use HasFactory;
    protected $fillable = ['work_order_id', 'security_id', 'verification_status', 'verification_date', 'remarks', 'vehicle_number_plate', 'gate_pass_image_url'];
    protected $casts = ['verification_date' => 'datetime'];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\UnitScope);
    }

    public function workOrder(): BelongsTo { return $this->belongsTo(WorkOrder::class); }
    public function security(): BelongsTo { return $this->belongsTo(User::class, 'security_id'); }
}
