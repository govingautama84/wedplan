<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriVendor extends Model
{
    use BelongsToTenant;

    protected $table = 'kategori_vendor';

    protected $fillable = ['tenant_id', 'nama_kategori', 'deskripsi'];

    public function vendor(): HasMany
    {
        return $this->hasMany(Vendor::class, 'kategori_vendor_id');
    }
}
