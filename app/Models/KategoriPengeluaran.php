<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPengeluaran extends Model
{
    use BelongsToTenant;

    protected $table = 'kategori_pengeluaran';

    protected $fillable = ['tenant_id', 'nama_kategori', 'deskripsi'];

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class, 'kategori_pengeluaran_id');
    }
}
