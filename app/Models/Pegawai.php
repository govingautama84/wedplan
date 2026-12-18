<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    use BelongsToTenant;

    protected $table = 'pegawai';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'nama',
        'jabatan',
        'no_telepon',
        'email',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(TugasPegawai::class, 'pegawai_id');
    }

    public function rundown(): HasMany
    {
        return $this->hasMany(RundownAcara::class, 'pegawai_id');
    }
}
