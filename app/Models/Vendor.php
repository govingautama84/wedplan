<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vendor extends Model
{
    use BelongsToTenant;

    protected $table = 'vendor';

    protected $fillable = [
        'tenant_id',
        'kategori_vendor_id',
        'nama_vendor',
        'kontak',
        'alamat',
        'deskripsi',
        'tarif',
        'status_kerjasama',
    ];

    protected function casts(): array
    {
        return ['tarif' => 'decimal:2'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriVendor::class, 'kategori_vendor_id');
    }
}
