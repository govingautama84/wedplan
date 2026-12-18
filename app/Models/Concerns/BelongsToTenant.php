<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function ($model): void {
            $activeTenantId = TenantContext::id();

            if ($activeTenantId !== null) {
                if (! empty($model->tenant_id) && (int) $model->tenant_id !== $activeTenantId) {
                    throw new AuthorizationException('Akses lintas tenant ditolak.');
                }

                $model->tenant_id = $activeTenantId;
            }
        });

        static::updating(function ($model): void {
            $activeTenantId = TenantContext::id();

            if ($activeTenantId !== null && (int) $model->getOriginal('tenant_id') !== $activeTenantId) {
                throw new AuthorizationException('Tidak diizinkan mengubah data tenant lain.');
            }
        });

        static::deleting(function ($model): void {
            $activeTenantId = TenantContext::id();

            if ($activeTenantId !== null && (int) $model->tenant_id !== $activeTenantId) {
                throw new AuthorizationException('Tidak diizinkan menghapus data tenant lain.');
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
