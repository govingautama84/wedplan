<?php

namespace App\Http\Controllers\Klien;

use App\Http\Controllers\Controller;
use App\Models\Klien;
use App\Models\PaketWo;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KlienPortalController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $pemesanan = Pemesanan::withoutGlobalScopes()
            ->with(['tenant', 'paket', 'pembayaran', 'acara'])
            ->whereHas('klien', fn ($q) => $q->withoutGlobalScopes()->where('user_id', $user->id))
            ->latest()
            ->get();

        $stats = [
            'total_pemesanan' => $pemesanan->count(),
            'dalam_persiapan' => $pemesanan->where('status_pemesanan', 'Dalam Persiapan')->count(),
            'total_tagihan' => (float) $pemesanan->where('status_pemesanan', '!=', 'Dibatalkan')->sum('total_harga'),
            'total_terbayar' => (float) $pemesanan->sum(fn ($p) => $p->total_terbayar),
        ];

        $tenants = Tenant::verifiedActive()
            ->withCount(['paketWo' => fn ($q) => $q->withoutGlobalScopes()->where('status_tersedia', true)])
            ->orderBy('nama_perusahaan')
            ->get();

        return view('klien.dashboard', compact('user', 'pemesanan', 'stats', 'tenants'));
    }

    public function katalogWo(Request $request)
    {
        $query = Tenant::verifiedActive()
            ->withCount(['paketWo' => fn ($q) => $q->withoutGlobalScopes()->where('status_tersedia', true)]);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $tenants = $query->orderBy('nama_perusahaan')->paginate(9)->withQueryString();

        return view('klien.wo-index', compact('tenants'));
    }

    public function showWo(string $slug)
    {
        $tenant = Tenant::verifiedActive()->where('slug', $slug)->firstOrFail();

        $packages = PaketWo::withoutGlobalScopes()
            ->with('kategori')
            ->where('tenant_id', $tenant->id)
            ->where('status_tersedia', true)
            ->orderBy('harga')
            ->get();

        return view('klien.wo-show', compact('tenant', 'packages'));
    }

    public function showPaket(PaketWo $paket)
    {
        $paket = PaketWo::withoutGlobalScopes()
            ->with(['tenant', 'kategori'])
            ->where('id', $paket->id)
            ->where('status_tersedia', true)
            ->firstOrFail();

        abort_unless($paket->tenant && $paket->tenant->status_verifikasi === 'approved' && $paket->tenant->is_active, 404);

        return view('klien.paket-show', compact('paket'));
    }

    public function storePemesanan(Request $request, PaketWo $paket)
    {
        $paket = PaketWo::withoutGlobalScopes()
            ->with('tenant')
            ->where('id', $paket->id)
            ->where('status_tersedia', true)
            ->firstOrFail();

        $tenant = $paket->tenant;
        abort_unless($tenant && $tenant->status_verifikasi === 'approved' && $tenant->is_active, 403);

        $data = $request->validate([
            'tanggal_acara' => ['required', 'date', 'after_or_equal:today'],
            'lokasi_acara' => ['required', 'string', 'max:255'],
            'jumlah_tamu' => ['required', 'integer', 'min:10'],
            'alamat_klien' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = auth()->user();

        $pemesananId = DB::transaction(function () use ($user, $tenant, $paket, $data) {
            $klien = Klien::withoutGlobalScopes()
                ->where('tenant_id', $tenant->id)
                ->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)->orWhere('email', $user->email);
                })
                ->first();

            if (! $klien) {
                $klien = Klien::withoutGlobalScopes()->create([
                    'tenant_id' => $tenant->id,
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_telepon' => $user->no_telepon ?? '081200000000',
                    'alamat' => $data['alamat_klien'] ?? 'Kota Bandar Lampung',
                    'is_active' => true,
                ]);
            } elseif (! $klien->user_id) {
                $klien->update(['user_id' => $user->id]);
            }

            $nomor = 'WP-' . $tenant->id . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            DB::statement('CALL sp_tambah_pemesanan(?, ?, ?, ?, ?, ?, ?, ?, ?, @out_klien_pm_id)', [
                $tenant->id,
                $klien->id,
                $paket->id,
                $nomor,
                $data['tanggal_acara'],
                $data['lokasi_acara'],
                $data['jumlah_tamu'],
                $data['catatan'] ?? null,
                $user->id,
            ]);

            return (int) DB::selectOne('SELECT @out_klien_pm_id AS id')->id;
        });

        return redirect()->route('klien.pemesanan.show', $pemesananId)
            ->with('success', 'Pemesanan paket berhasil dikirim! Menunggu konfirmasi dari ' . $tenant->nama_perusahaan . '.');
    }

    public function pemesananIndex()
    {
        $user = auth()->user();

        $pemesanan = Pemesanan::withoutGlobalScopes()
            ->with(['tenant', 'paket', 'pembayaran', 'acara'])
            ->whereHas('klien', fn ($q) => $q->withoutGlobalScopes()->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('klien.pemesanan.index', compact('pemesanan'));
    }

    public function showPemesanan(int $id)
    {
        $user = auth()->user();

        $pemesanan = Pemesanan::withoutGlobalScopes()
            ->with([
                'tenant',
                'klien',
                'paket.kategori',
                'details.vendor',
                'pembayaran.verifier',
                'riwayatStatus',
                'acara.rundown.penanggungJawab',
            ])
            ->where('id', $id)
            ->whereHas('klien', fn ($q) => $q->withoutGlobalScopes()->where('user_id', $user->id))
            ->firstOrFail();

        $summary = DB::selectOne(
            'SELECT fn_total_biaya_pemesanan(?, ?) AS total_biaya, fn_total_pembayaran(?, ?) AS total_bayar, fn_sisa_pembayaran(?, ?) AS sisa_tagihan',
            [$pemesanan->tenant_id, $pemesanan->id, $pemesanan->tenant_id, $pemesanan->id, $pemesanan->tenant_id, $pemesanan->id]
        );

        return view('klien.pemesanan.show', compact('pemesanan', 'summary'));
    }

    public function uploadPembayaran(Request $request, int $id)
    {
        $user = auth()->user();

        $pemesanan = Pemesanan::withoutGlobalScopes()
            ->where('id', $id)
            ->whereHas('klien', fn ($q) => $q->withoutGlobalScopes()->where('user_id', $user->id))
            ->firstOrFail();

        if ($pemesanan->status_pemesanan === 'Dibatalkan') {
            return back()->withErrors(['pembayaran' => 'Pemesanan yang sudah dibatalkan tidak dapat dibayar.']);
        }

        $data = $request->validate([
            'jenis_pembayaran' => ['required', 'in:DP,Pembayaran Bertahap,Pelunasan'],
            'jumlah' => ['required', 'numeric', 'min:10000'],
            'tanggal_bayar' => ['required', 'date'],
            'metode_pembayaran' => ['required', 'string', 'max:80'],
            'bukti_pembayaran' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        $kode = 'PAY-' . $pemesanan->tenant_id . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        DB::transaction(function () use ($pemesanan, $data, $path, $kode) {
            Pembayaran::withoutGlobalScopes()->create([
                'tenant_id' => $pemesanan->tenant_id,
                'pemesanan_id' => $pemesanan->id,
                'kode_pembayaran' => $kode,
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'jumlah' => $data['jumlah'],
                'tanggal_bayar' => $data['tanggal_bayar'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_pembayaran' => $path,
                'status_pembayaran' => 'Menunggu Verifikasi',
            ]);
        });

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Pembayaran berstatus Menunggu Verifikasi hingga dikonfirmasi Admin WO.');
    }

    public function downloadInvoice(int $id)
    {
        $user = auth()->user();

        $pemesanan = Pemesanan::withoutGlobalScopes()
            ->with(['tenant', 'klien', 'paket', 'details', 'pembayaran'])
            ->where('id', $id)
            ->whereHas('klien', fn ($q) => $q->withoutGlobalScopes()->where('user_id', $user->id))
            ->firstOrFail();

        $summary = DB::selectOne(
            'SELECT fn_total_biaya_pemesanan(?, ?) AS total_biaya, fn_total_pembayaran(?, ?) AS total_bayar, fn_sisa_pembayaran(?, ?) AS sisa_tagihan',
            [$pemesanan->tenant_id, $pemesanan->id, $pemesanan->tenant_id, $pemesanan->id, $pemesanan->tenant_id, $pemesanan->id]
        );

        $pdf = Pdf::loadView('klien.pemesanan.invoice-pdf', compact('pemesanan', 'summary'));

        return $pdf->download('invoice-' . $pemesanan->nomor_pemesanan . '.pdf');
    }
}
