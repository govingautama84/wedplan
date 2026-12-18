<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketWo extends Model
{
    use BelongsToTenant;

    protected $table = 'paket_wo';

    protected $fillable = [
        'tenant_id',
        'kategori_paket_id',
        'nama_paket',
        'deskripsi',
        'harga',
        'kapasitas_tamu',
        'fasilitas',
        'foto',
        'status_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'status_tersedia' => 'boolean',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPaket::class, 'kategori_paket_id');
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'paket_wo_id');
    }
}
