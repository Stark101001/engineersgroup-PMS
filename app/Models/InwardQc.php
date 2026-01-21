<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InwardQc extends Model
{
    use HasFactory;
    protected $fillable = ['grn_item_id', 'inspector_id', 'inspection_date', 'status', 'remarks'];
    protected $casts = ['inspection_date' => 'datetime'];

    public function grnItem(): BelongsTo { return $this->belongsTo(GrnItem::class); }
    public function inspector(): BelongsTo { return $this->belongsTo(User::class, 'inspector_id'); }
    public function parameters(): HasMany { return $this->hasMany(InwardQcParameter::class); }
}
