<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DespatchRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_order_id',
        'packet_count',
        'vehicle_number',
        'loading_image_path',
        'remarks',
        'dispatched_by',
        'dispatch_date'
    ];

    protected $casts = [
        'dispatch_date' => 'datetime',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function dispatcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }
}
