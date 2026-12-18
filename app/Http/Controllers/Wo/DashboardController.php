<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\AuditLog;
use App\Models\Klien;
use App\Models\PaketWo;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pengeluaran;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $tenant = auth()->user()->tenant;
        $tenantId = TenantContext::id();

        $stats = [
            'total_klien' => Klien::count(),
            'total_paket' => PaketWo::count(),
            'total_pemesanan' => Pemesanan::count(),
            'pemesanan_pending' => Pemesanan::where('status_pemesanan', 'Menunggu Konfirmasi')->count(),
            'acara_mendatang' => Acara::where('tanggal_acara', '>=', now()->toDateString())
                ->whereIn('status_acara', ['direncanakan', 'berlangsung'])
                ->count(),
            'total_pendapatan' => (float) Pembayaran::whereIn('status_pembayaran', ['Sebagian Dibayar', 'Lunas'])->sum('jumlah'),
            'total_pengeluaran' => (float) Pengeluaran::sum('jumlah'),
        ];

        $pendapatanBulanan = DB::table('vw_rekap_pendapatan_tenant')
            ->where('tenant_id', $tenantId)
            ->orderBy('periode_bulan')
            ->get();

        $pengeluaranBulanan = Pengeluaran::select(
            DB::raw("DATE_FORMAT(tanggal_pengeluaran, '%Y-%m') as periode_bulan"),
            DB::raw('SUM(jumlah) as total_pengeluaran')
        )
            ->groupBy('periode_bulan')
            ->orderBy('periode_bulan')
            ->get()
            ->keyBy('periode_bulan');

        $months = $pendapatanBulanan->pluck('periode_bulan')
            ->merge($pengeluaranBulanan->keys())
            ->unique()
            ->sort()
            ->values();

        if ($months->isEmpty()) {
            $months = collect([now()->format('Y-m')]);
        }

        $pendapatanMap = $pendapatanBulanan->keyBy('periode_bulan');
        $chartLabels = $months->values();
        $chartPendapatan = $months->map(fn ($m) => (float) ($pendapatanMap[$m]->total_pendapatan ?? 0))->values();
        $chartPengeluaran = $months->map(fn ($m) => (float) ($pengeluaranBulanan[$m]->total_pengeluaran ?? 0))->values();

        $jadwalTerdekat = Acara::with('pemesanan.klien')
            ->where('tanggal_acara', '>=', now()->toDateString())
            ->orderBy('tanggal_acara')
            ->take(5)
            ->get();

        $aktivitasTerbaru = AuditLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('wo.dashboard', compact(
            'tenant',
            'stats',
            'chartLabels',
            'chartPendapatan',
            'chartPengeluaran',
            'jadwalTerdekat',
            'aktivitasTerbaru'
        ));
    }

    public function editProfile()
    {
        $tenant = auth()->user()->tenant;
        return view('wo.profile', compact('tenant'));
    }

    public function updateProfile(Request $request)
    {
        $tenant = auth()->user()->tenant;

        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'nama_pemilik' => ['required', 'string', 'max:120'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'kota' => ['required', 'string', 'max:100', 'regex:/bandar\s*lampung/i'],
            'alamat' => ['required', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kota.regex' => 'Wilayah operasional harus berada di Kota Bandar Lampung.',
        ]);

        if ($request->hasFile('logo')) {
            if ($tenant->logo) {
                Storage::disk('public')->delete($tenant->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $data['kota'] = 'Kota Bandar Lampung';
        $tenant->update($data);

        AuditLog::record('UPDATE_PROFIL_WO', 'tenants', $tenant->id, null, ['nama_perusahaan' => $tenant->nama_perusahaan]);

        return back()->with('success', 'Profil perusahaan Wedding Organizer berhasil diperbarui.');
    }
}
