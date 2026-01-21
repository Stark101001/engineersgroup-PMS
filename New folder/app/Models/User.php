<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    const ROLE_ADMIN = 'admin';
    const ROLE_SUPERVISOR = 'supervisor';
    const ROLE_DESPATCH_MANAGER = 'despatch_manager';
    const ROLE_GATE_SECURITY = 'gate_security';
    const ROLE_STORE_MANAGER = 'store_manager';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',
        'employee_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Role check methods
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isSupervisor(): bool
    {
        return $this->role === self::ROLE_SUPERVISOR || $this->isAdmin();
    }

    public function isDespatchManager(): bool
    {
        return $this->role === self::ROLE_DESPATCH_MANAGER || $this->isAdmin();
    }

    public function isGateSecurity(): bool
    {
        return $this->role === self::ROLE_GATE_SECURITY || $this->isAdmin();
    }

    public function isStoreManager(): bool
    {
        return $this->role === self::ROLE_STORE_MANAGER || $this->isAdmin();
    }

    // Relationships
    public function qcChecks(): HasMany
    {
        return $this->hasMany(QcCheck::class, 'supervisor_id');
    }

    public function despatchApprovals(): HasMany
    {
        return $this->hasMany(DespatchApproval::class, 'manager_id');
    }

    public function gateVerifications(): HasMany
    {
        return $this->hasMany(GateVerification::class, 'security_id');
    }

    public function inwardQcs(): HasMany
    {
        return $this->hasMany(InwardQc::class, 'inspector_id');
    }

    public function stockLedgerEntries(): HasMany
    {
        return $this->hasMany(StockLedger::class, 'created_by');
    }
}
