<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TugasPegawai extends Model
{
    use BelongsToTenant;

    protected $table = 'tugas_pegawai';

    protected $fillable = [
        'tenant_id',
        'acara_id',
        'pegawai_id',
        'judul_tugas',
        'deskripsi',
        'batas_waktu',
        'status_tugas',
        'catatan_progres',
    ];

    protected function casts(): array
    {
        return [
            'batas_waktu' => 'datetime',
        ];
    }

    public function acara(): BelongsTo
    {
        return $this->belongsTo(Acara::class, 'acara_id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}
