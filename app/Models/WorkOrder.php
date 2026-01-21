<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WorkOrder extends Model
{
    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\UnitScope);
    }
    
    protected $fillable = [
        'wo_number', 'po_number', 'invoice_number',
        'brand_id', 'plant_id', 'category_id', 'product_id',
        'customer_name', 'quantity', 'unit',
        'order_date', 'delivery_date', 'remarks',
        'ocr_image', 'ocr_raw_text', 'status', 'created_by'
    ];

    protected $casts = [
        'order_date' => 'date',
        'delivery_date' => 'date',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_IN_PRODUCTION = 'in_production';
    const STATUS_PENDING_QC = 'pending_qc';
    const STATUS_QC_APPROVED = 'qc_approved';
    const STATUS_QC_REJECTED = 'qc_rejected';
    const STATUS_IN_DESPATCH = 'in_despatch';
    const STATUS_DISPATCHED = 'dispatched';

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function qcChecks(): HasMany
    {
        return $this->hasMany(QcCheck::class);
    }

    public function latestQcCheck(): HasOne
    {
        return $this->hasOne(QcCheck::class)->latest();
    }

    public function scopePendingQc($query)
    {
        return $query->where('status', self::STATUS_PENDING_QC);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function gateVerification(): HasOne
    {
        return $this->hasOne(GateVerification::class);
    }

    public function despatchRecord(): HasOne
    {
        return $this->hasOne(DespatchRecord::class);
    }
}
