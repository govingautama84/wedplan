<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use BelongsToTenant;

    protected $table = 'audit_log';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'aksi',
        'tabel_terkait',
        'record_id',
        'data_lama',
        'data_baru',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function record(
        string $aksi,
        string $tabel,
        ?int $recordId = null,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?int $tenantId = null
    ): void {
        self::create([
            'tenant_id' => $tenantId ?? auth()->user()?->tenant_id,
            'user_id' => auth()->id(),
            'aksi' => $aksi,
            'tabel_terkait' => $tabel,
            'record_id' => $recordId,
            'data_lama' => $dataLama ? json_encode($dataLama, JSON_UNESCAPED_UNICODE) : null,
            'data_baru' => $dataBaru ? json_encode($dataBaru, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => request()?->ip(),
        ]);
    }
}
