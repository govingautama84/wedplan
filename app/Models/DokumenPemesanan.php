<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPemesanan extends Model
{
    use BelongsToTenant;

    protected $table = 'dokumen_pemesanan';

    protected $fillable = [
        'tenant_id',
        'pemesanan_id',
        'nama_dokumen',
        'jenis_dokumen',
        'path_file',
        'uploaded_by',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
