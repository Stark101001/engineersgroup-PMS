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

    protected $fillable = ['product_id', 'work_order_id', 'supervisor_id', 'check_date', 'overall_status', 'remarks'];
    protected $casts = ['check_date' => 'datetime'];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\UnitScope);
    }

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function workOrder(): BelongsTo { return $this->belongsTo(WorkOrder::class); }
    public function supervisor(): BelongsTo { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function parameters(): HasMany { return $this->hasMany(QcParameter::class); }
    public function despatchApproval(): HasOne { return $this->hasOne(DespatchApproval::class); }
}

