<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id',
        'role_id',
        'name',
        'email',
        'no_telepon',
        'avatar',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function pegawai(): HasOne
    {
        return $this->hasOne(Pegawai::class, 'user_id');
    }

    public function klienProfiles(): HasMany
    {
        return $this->hasMany(Klien::class, 'user_id');
    }

    public function hasRole(string ...$roles): bool
    {
        $code = $this->role?->kode;
        return $code !== null && in_array($code, $roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isAdminWo(): bool
    {
        return $this->hasRole('admin_wo');
    }

    public function isPegawai(): bool
    {
        return $this->hasRole('pegawai');
    }

    public function isKlien(): bool
    {
        return $this->hasRole('klien');
    }

    public function isTenantStaff(): bool
    {
        return $this->hasRole('admin_wo', 'pegawai');
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role?->kode) {
            'super_admin' => 'superadmin.dashboard',
            'admin_wo' => 'wo.dashboard',
            'pegawai' => 'pegawai.dashboard',
            'klien' => 'klien.dashboard',
            default => 'landing',
        };
    }
}
