<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPaket extends Model
{
    use BelongsToTenant;

    protected $table = 'kategori_paket';

    protected $fillable = ['tenant_id', 'nama_kategori', 'deskripsi'];

    public function paketWo(): HasMany
    {
        return $this->hasMany(PaketWo::class, 'kategori_paket_id');
    }
}
