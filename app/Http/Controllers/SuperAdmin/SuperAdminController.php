<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pemesanan;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_tenant' => Tenant::count(),
            'tenant_aktif' => Tenant::where('status_verifikasi', 'approved')->where('is_active', true)->count(),
            'tenant_pending' => Tenant::where('status_verifikasi', 'pending')->count(),
            'total_users' => User::count(),
            'total_pemesanan' => Pemesanan::withoutGlobalScopes()->count(),
        ];

        $growthRows = Tenant::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
            DB::raw('COUNT(*) as jumlah')
        )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->limit(12)
            ->get();

        $chartLabels = $growthRows->pluck('bulan')->values();
        $chartValues = $growthRows->pluck('jumlah')->values();

        $latestTenants = Tenant::latest()->take(6)->get();
        $recentLogs = AuditLog::withoutGlobalScopes()
            ->with(['user', 'tenant'])
            ->latest()
            ->take(10)
            ->get();

        return view('superadmin.dashboard', compact('stats', 'chartLabels', 'chartValues', 'latestTenants', 'recentLogs'));
    }

    public function tenants(Request $request)
    {
        $query = Tenant::query()->withCount([
            'users',
            'pemesanan' => fn ($q) => $q->withoutGlobalScopes(),
        ]);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status_verifikasi', $status);
        }

        $tenants = $query->latest()->paginate(10)->withQueryString();

        return view('superadmin.tenants.index', compact('tenants'));
    }

    public function showTenant(Tenant $tenant)
    {
        $tenant->loadCount([
            'users',
            'klien' => fn ($q) => $q->withoutGlobalScopes(),
            'paketWo' => fn ($q) => $q->withoutGlobalScopes(),
            'pemesanan' => fn ($q) => $q->withoutGlobalScopes(),
        ]);

        return view('superadmin.tenants.show', compact('tenant'));
    }

    public function verifyTenant(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'keputusan' => ['required', 'in:approved,rejected'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        $old = ['status_verifikasi' => $tenant->status_verifikasi, 'is_active' => $tenant->is_active];

        $tenant->update([
            'status_verifikasi' => $data['keputusan'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
            'verified_at' => now(),
            'is_active' => $data['keputusan'] === 'approved',
        ]);

        AuditLog::record(
            'VERIFY_TENANT_' . strtoupper($data['keputusan']),
            'tenants',
            $tenant->id,
            $old,
            ['status_verifikasi' => $tenant->status_verifikasi, 'is_active' => $tenant->is_active],
            $tenant->id
        );

        return back()->with('success', 'Status verifikasi ' . $tenant->nama_perusahaan . ' berhasil diperbarui.');
    }

    public function toggleTenantActive(Tenant $tenant)
    {
        if ($tenant->status_verifikasi !== 'approved') {
            return back()->withErrors(['tenant' => 'Hanya tenant yang sudah disetujui yang dapat diaktifkan.']);
        }

        $old = ['is_active' => $tenant->is_active];
        $tenant->update(['is_active' => ! $tenant->is_active]);

        AuditLog::record(
            $tenant->is_active ? 'ACTIVATE_TENANT' : 'DEACTIVATE_TENANT',
            'tenants',
            $tenant->id,
            $old,
            ['is_active' => $tenant->is_active],
            $tenant->id
        );

        return back()->with('success', 'Status aktif tenant berhasil diubah.');
    }

    public function users(Request $request)
    {
        $query = User::with(['role', 'tenant']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleId = $request->query('role_id')) {
            $query->where('role_id', $roleId);
        }

        $users = $query->latest()->paginate(12)->withQueryString();
        $roles = Role::all();

        return view('superadmin.users.index', compact('users', 'roles'));
    }

    public function toggleUserActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $old = ['is_active' => $user->is_active];
        $user->update(['is_active' => ! $user->is_active]);

        AuditLog::record(
            $user->is_active ? 'ACTIVATE_USER' : 'DEACTIVATE_USER',
            'users',
            $user->id,
            $old,
            ['is_active' => $user->is_active],
            $user->tenant_id
        );

        return back()->with('success', 'Status akun ' . $user->name . ' diperbarui.');
    }

    public function auditLogs(Request $request)
    {
        $query = AuditLog::withoutGlobalScopes()->with(['user', 'tenant']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('aksi', 'like', "%{$search}%")
                    ->orWhere('tabel_terkait', 'like', "%{$search}%");
            });
        }

        if ($tenantId = $request->query('tenant_id')) {
            $query->where('tenant_id', $tenantId);
        }

        $logs = $query->latest()->paginate(20)->withQueryString();
        $tenants = Tenant::orderBy('nama_perusahaan')->get();

        return view('superadmin.audit-logs', compact('logs', 'tenants'));
    }
}
