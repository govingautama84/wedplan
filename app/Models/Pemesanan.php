<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemesanan extends Model
{
    use BelongsToTenant;

    protected $table = 'pemesanan';

    protected $fillable = [
        'tenant_id',
        'nomor_pemesanan',
        'klien_id',
        'paket_wo_id',
        'tanggal_acara',
        'lokasi_acara',
        'jumlah_tamu',
        'catatan',
        'total_harga',
        'status_pemesanan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'total_harga' => 'decimal:2',
        ];
    }

    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class, 'klien_id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketWo::class, 'paket_wo_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPemesanan::class, 'pemesanan_id');
    }

    public function acara(): HasOne
    {
        return $this->hasOne(Acara::class, 'pemesanan_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pemesanan_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPemesanan::class, 'pemesanan_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPemesanan::class, 'pemesanan_id')->orderByDesc('created_at');
    }

    public function getTotalTerbayarAttribute(): float
    {
        return (float) $this->pembayaran()
            ->whereIn('status_pembayaran', ['Sebagian Dibayar', 'Lunas'])
            ->sum('jumlah');
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(0, (float) $this->total_harga - $this->total_terbayar);
    }
}
