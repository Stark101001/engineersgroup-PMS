<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GrnItem extends Model
{
    use HasFactory;
    protected $fillable = ['grn_id', 'material_id', 'expected_qty', 'received_qty', 'accepted_qty', 'rejected_qty', 'status', 'remarks'];
    protected $casts = ['expected_qty' => 'decimal:3', 'received_qty' => 'decimal:3', 'accepted_qty' => 'decimal:3', 'rejected_qty' => 'decimal:3'];

    public function grn(): BelongsTo { return $this->belongsTo(Grn::class); }
    public function material(): BelongsTo { return $this->belongsTo(Material::class); }
    public function inwardQc(): HasOne { return $this->hasOne(InwardQc::class); }
}
