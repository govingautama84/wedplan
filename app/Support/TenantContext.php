<?php

namespace App\Support;

class TenantContext
{
    private static ?int $tenantId = null;

    public static function set(?int $tenantId): void
    {
        self::$tenantId = $tenantId;
    }

    public static function id(): ?int
    {
        if (self::$tenantId !== null) {
            return self::$tenantId;
        }

        if (function_exists('auth') && auth()->check()) {
            $user = auth()->user();
            if ($user && in_array($user->role?->kode, ['admin_wo', 'pegawai'], true)) {
                return $user->tenant_id ? (int) $user->tenant_id : null;
            }
        }

        return null;
    }

    public static function clear(): void
    {
        self::$tenantId = null;
    }
}
