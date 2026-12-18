<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Acara extends Model
{
    use BelongsToTenant;

    protected $table = 'acara';

    protected $fillable = [
        'tenant_id',
        'pemesanan_id',
        'nama_acara',
        'tanggal_acara',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'catatan',
        'status_acara',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }

    public function rundown(): HasMany
    {
        return $this->hasMany(RundownAcara::class, 'acara_id')->orderBy('urutan')->orderBy('waktu_mulai');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(TugasPegawai::class, 'acara_id');
    }

    public function anggaran(): HasOne
    {
        return $this->hasOne(Anggaran::class, 'acara_id');
    }
}
