<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            TenantContext::clear();
            return redirect()->route('login');
        }

        if ($user->isTenantStaff()) {
            $tenant = $user->tenant;

            if (! $tenant) {
                TenantContext::clear();
                abort(403, 'Akun staf tidak terhubung dengan perusahaan Wedding Organizer mana pun.');
            }

            if ($tenant->status_verifikasi !== 'approved' || ! $tenant->is_active) {
                TenantContext::clear();
                return response()->view('auth.tenant-status', [
                    'tenant' => $tenant,
                    'user' => $user,
                ], 403);
            }

            TenantContext::set((int) $tenant->id);
        } else {
            TenantContext::clear();
        }

        try {
            return $next($request);
        } finally {
            TenantContext::clear();
        }
    }
}
