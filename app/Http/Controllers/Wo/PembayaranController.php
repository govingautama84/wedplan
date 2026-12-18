<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with(['pemesanan.klien', 'verifier']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pembayaran', 'like', "%{$search}%")
                    ->orWhereHas('pemesanan', fn ($pq) => $pq->where('nomor_pemesanan', 'like', "%{$search}%"))
                    ->orWhereHas('pemesanan.klien', fn ($kq) => $kq->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status_pembayaran', $status);
        }

        $pembayaran = $query->latest()->paginate(12)->withQueryString();
        $pemesananList = Pemesanan::with('klien')
            ->whereNotIn('status_pemesanan', ['Dibatalkan'])
            ->latest()
            ->get();

        $summary = [
            'menunggu_verifikasi' => Pembayaran::where('status_pembayaran', 'Menunggu Verifikasi')->count(),
            'total_terverifikasi' => (float) Pembayaran::whereIn('status_pembayaran', ['Sebagian Dibayar', 'Lunas'])->sum('jumlah'),
            'total_ditolak' => Pembayaran::where('status_pembayaran', 'Ditolak')->count(),
        ];

        return view('wo.pembayaran.index', compact('pembayaran', 'pemesananList', 'summary'));
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'pemesanan_id' => ['required', Rule::exists('pemesanan', 'id')->where('tenant_id', $tenantId)],
            'jenis_pembayaran' => ['required', 'in:DP,Pembayaran Bertahap,Pelunasan'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
            'tanggal_bayar' => ['nullable', 'date'],
            'metode_pembayaran' => ['required', 'string', 'max:80'],
            'status_awal' => ['required', 'in:Belum Dibayar,Menunggu Verifikasi,Verifikasi Langsung'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($tenantId, $data) {
            $kode = 'PAY-' . $tenantId . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $pembayaran = Pembayaran::create([
                'pemesanan_id' => $data['pemesanan_id'],
                'kode_pembayaran' => $kode,
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'jumlah' => $data['jumlah'],
                'tanggal_bayar' => $data['tanggal_bayar'] ?? now()->toDateString(),
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status_pembayaran' => $data['status_awal'] === 'Verifikasi Langsung'
                    ? 'Menunggu Verifikasi'
                    : $data['status_awal'],
            ]);

            if ($data['status_awal'] === 'Verifikasi Langsung') {
                DB::statement('CALL sp_proses_pembayaran(?, ?, ?, ?, ?)', [
                    $tenantId,
                    $pembayaran->id,
                    'terverifikasi',
                    auth()->id(),
                    $data['catatan_verifikasi'] ?? 'Dicatat & diverifikasi langsung oleh Admin WO',
                ]);
            }
        });

        return back()->with('success', 'Data tagihan/pembayaran berhasil dicatat.');
    }

    public function verify(Request $request, Pembayaran $pembayaran)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'keputusan' => ['required', 'in:terverifikasi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($tenantId, $pembayaran, $data) {
            DB::statement('CALL sp_proses_pembayaran(?, ?, ?, ?, ?)', [
                $tenantId,
                $pembayaran->id,
                $data['keputusan'],
                auth()->id(),
                $data['catatan_verifikasi'] ?? ($data['keputusan'] === 'terverifikasi' ? 'Pembayaran valid' : 'Bukti tidak sesuai'),
            ]);
        });

        $msg = $data['keputusan'] === 'terverifikasi'
            ? 'Pembayaran berhasil diverifikasi dan sisa tagihan telah diperbarui.'
            : 'Pembayaran ditolak dan tercatat pada riwayat.';

        return back()->with('success', $msg);
    }
}
