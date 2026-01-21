<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InwardQcParameter extends Model
{
    use HasFactory;
    protected $fillable = ['inward_qc_id', 'parameter_name', 'expected_value', 'actual_value', 'status', 'image_url', 'remarks'];

    public function inwardQc(): BelongsTo { return $this->belongsTo(InwardQc::class); }
}
