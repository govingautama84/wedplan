<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengeluaran extends Model
{
    use BelongsToTenant;

    protected $table = 'pengeluaran';

    protected $fillable = [
        'tenant_id',
        'anggaran_id',
        'kategori_pengeluaran_id',
        'vendor_id',
        'deskripsi',
        'jumlah',
        'tanggal_pengeluaran',
        'bukti_pengeluaran',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'tanggal_pengeluaran' => 'date',
        ];
    }

    public function anggaran(): BelongsTo
    {
        return $this->belongsTo(Anggaran::class, 'anggaran_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPengeluaran::class, 'kategori_pengeluaran_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
