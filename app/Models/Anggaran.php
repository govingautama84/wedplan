<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggaran extends Model
{
    use BelongsToTenant;

    protected $table = 'anggaran';

    protected $fillable = [
        'tenant_id',
        'acara_id',
        'total_anggaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return ['total_anggaran' => 'decimal:2'];
    }

    public function acara(): BelongsTo
    {
        return $this->belongsTo(Acara::class, 'acara_id');
    }

    public function pengeluaran(): HasMany
    {
        return $this->hasMany(Pengeluaran::class, 'anggaran_id')->orderByDesc('tanggal_pengeluaran');
    }

    public function getTotalPengeluaranAttribute(): float
    {
        return (float) $this->pengeluaran()->sum('jumlah');
    }

    public function getSisaAnggaranAttribute(): float
    {
        return (float) $this->total_anggaran - $this->total_pengeluaran;
    }
}
