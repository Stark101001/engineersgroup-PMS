<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_UNIT_ADMIN = 'unit_admin';
    const ROLE_SUPERVISOR = 'supervisor';
    const ROLE_DESPATCH_MANAGER = 'despatch_manager';
    const ROLE_GATE_SECURITY = 'gate_security';
    const ROLE_STORE_MANAGER = 'store_manager';

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'phone', 'employee_id', 'mobile', 'photo', 'plant_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool { return $this->role === self::ROLE_SUPER_ADMIN; }
    public function isAdmin(): bool { return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN]); }
    public function isUnitAdmin(): bool { return $this->role === self::ROLE_UNIT_ADMIN; }
    public function isSupervisor(): bool { return $this->role === self::ROLE_SUPERVISOR || $this->isAdmin(); }
    public function isDespatchManager(): bool { return $this->role === self::ROLE_DESPATCH_MANAGER || $this->isAdmin(); }
    public function isGateSecurity(): bool { return $this->role === self::ROLE_GATE_SECURITY || $this->isAdmin(); }
    public function isStoreManager(): bool { return $this->role === self::ROLE_STORE_MANAGER || $this->isAdmin(); }

    public function qcChecks(): HasMany { return $this->hasMany(QcCheck::class, 'supervisor_id'); }
    public function despatchApprovals(): HasMany { return $this->hasMany(DespatchApproval::class, 'manager_id'); }
    public function gateVerifications(): HasMany { return $this->hasMany(GateVerification::class, 'security_id'); }
    
    public function plant(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }
}
