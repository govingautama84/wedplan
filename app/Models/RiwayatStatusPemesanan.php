<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPemesanan extends Model
{
    use BelongsToTenant;

    protected $table = 'riwayat_status_pemesanan';

    protected $fillable = [
        'tenant_id',
        'pemesanan_id',
        'status_sebelumnya',
        'status_baru',
        'catatan',
        'diubah_oleh',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}
