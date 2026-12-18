<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RundownAcara extends Model
{
    use BelongsToTenant;

    protected $table = 'rundown_acara';

    protected $fillable = [
        'tenant_id',
        'acara_id',
        'pegawai_id',
        'waktu_mulai',
        'waktu_selesai',
        'nama_kegiatan',
        'deskripsi',
        'progres',
        'urutan',
    ];

    public function acara(): BelongsTo
    {
        return $this->belongsTo(Acara::class, 'acara_id');
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}
