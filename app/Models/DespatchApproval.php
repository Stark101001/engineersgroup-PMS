<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DespatchApproval extends Model
{
    use HasFactory;
    protected $fillable = ['qc_check_id', 'manager_id', 'approval_status', 'approval_date', 'remarks', 'destination'];
    protected $casts = ['approval_date' => 'datetime'];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\UnitScope);
    }

    public function qcCheck(): BelongsTo { return $this->belongsTo(QcCheck::class); }
    public function manager(): BelongsTo { return $this->belongsTo(User::class, 'manager_id'); }
    public function gateVerification(): HasOne { return $this->hasOne(GateVerification::class); }
}
