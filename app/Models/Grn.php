<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grn extends Model
{
    use HasFactory;
    protected $fillable = ['grn_number', 'supplier_id', 'created_by', 'receipt_date', 'po_reference', 'challan_number', 'vehicle_number', 'status', 'remarks'];
    protected $casts = ['receipt_date' => 'date'];

    protected static function booted()
    {
        static::addGlobalScope(new \App\Models\Scopes\UnitScope);
    }

    public function plant(): BelongsTo { return $this->belongsTo(Plant::class); }

    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function items(): HasMany { return $this->hasMany(GrnItem::class); }

    public static function generateGrnNumber(): string
    {
        $year = date('Y');
        $last = self::where('grn_number', 'like', "GRN-{$year}-%")->orderBy('id', 'desc')->first();
        $num = $last ? intval(substr($last->grn_number, -4)) + 1 : 1;
        return "GRN-{$year}-" . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
