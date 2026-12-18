<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';

    protected $fillable = [
        'nama_perusahaan',
        'slug',
        'alamat',
        'kota',
        'no_telepon',
        'email',
        'deskripsi',
        'logo',
        'nama_pemilik',
        'status_verifikasi',
        'catatan_verifikasi',
        'verified_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function klien(): HasMany
    {
        return $this->hasMany(Klien::class, 'tenant_id');
    }

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'tenant_id');
    }

    public function paketWo(): HasMany
    {
        return $this->hasMany(PaketWo::class, 'tenant_id');
    }

    public function vendor(): HasMany
    {
        return $this->hasMany(Vendor::class, 'tenant_id');
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'tenant_id');
    }

    public function acara(): HasMany
    {
        return $this->hasMany(Acara::class, 'tenant_id');
    }

    public function scopeVerifiedActive($query)
    {
        return $query->where('status_verifikasi', 'approved')->where('is_active', true);
    }
}
