<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\DetailPemesanan;
use App\Models\DokumenPemesanan;
use App\Models\Klien;
use App\Models\PaketWo;
use App\Models\Pemesanan;
use App\Models\Vendor;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = TenantContext::id();
        $query = Pemesanan::with(['klien', 'paket', 'pembayaran']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pemesanan', 'like', "%{$search}%")
                    ->orWhere('lokasi_acara', 'like', "%{$search}%")
                    ->orWhereHas('klien', fn ($kq) => $kq->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status_pemesanan', $status);
        }

        $pemesanan = $query->latest()->paginate(10)->withQueryString();
        $klien = Klien::where('is_active', true)->orderBy('nama')->get();
        $paket = PaketWo::where('status_tersedia', true)->orderBy('nama_paket')->get();

        return view('wo.pemesanan.index', compact('pemesanan', 'klien', 'paket', 'tenantId'));
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'klien_id' => ['required', Rule::exists('klien', 'id')->where('tenant_id', $tenantId)],
            'paket_wo_id' => ['required', Rule::exists('paket_wo', 'id')->where('tenant_id', $tenantId)],
            'tanggal_acara' => ['required', 'date', 'after_or_equal:today'],
            'lokasi_acara' => ['required', 'string', 'max:255'],
            'jumlah_tamu' => ['required', 'integer', 'min:10'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $nomor = 'WP-' . $tenantId . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $pemesananId = DB::transaction(function () use ($tenantId, $data, $nomor) {
            DB::statement('CALL sp_tambah_pemesanan(?, ?, ?, ?, ?, ?, ?, ?, ?, @out_pemesanan_id)', [
                $tenantId,
                $data['klien_id'],
                $data['paket_wo_id'],
                $nomor,
                $data['tanggal_acara'],
                $data['lokasi_acara'],
                $data['jumlah_tamu'],
                $data['catatan'] ?? null,
                auth()->id(),
            ]);

            return (int) DB::selectOne('SELECT @out_pemesanan_id AS id')->id;
        });

        return redirect()->route('wo.pemesanan.show', $pemesananId)
            ->with('success', 'Pemesanan baru berhasil dibuat dengan nomor ' . $nomor . '.');
    }

    public function show(Pemesanan $pemesanan)
    {
        $tenantId = TenantContext::id();

        $pemesanan->load([
            'klien',
            'paket.kategori',
            'details.vendor',
            'pembayaran.verifier',
            'riwayatStatus.pengubah',
            'acara',
            'dokumen.uploader',
        ]);

        $summary = DB::selectOne(
            'SELECT fn_total_biaya_pemesanan(?, ?) AS total_biaya, fn_total_pembayaran(?, ?) AS total_bayar, fn_sisa_pembayaran(?, ?) AS sisa_tagihan',
            [$tenantId, $pemesanan->id, $tenantId, $pemesanan->id, $tenantId, $pemesanan->id]
        );

        $vendors = Vendor::where('status_kerjasama', 'aktif')->orderBy('nama_vendor')->get();

        return view('wo.pemesanan.show', compact('pemesanan', 'summary', 'vendors'));
    }

    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'status_pemesanan' => [
                'required',
                'in:Menunggu Konfirmasi,Dikonfirmasi,Menunggu Pembayaran,Dalam Persiapan,Selesai,Dibatalkan',
            ],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($tenantId, $pemesanan, $data) {
            DB::statement('CALL sp_update_status_pemesanan(?, ?, ?, ?, ?)', [
                $tenantId,
                $pemesanan->id,
                $data['status_pemesanan'],
                auth()->id(),
                $data['catatan'] ?? 'Diperbarui oleh Admin WO',
            ]);
        });

        return back()->with('success', 'Status pemesanan berhasil diperbarui menjadi ' . $data['status_pemesanan'] . '.');
    }

    public function addItem(Request $request, Pemesanan $pemesanan)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'vendor_id' => ['nullable', Rule::exists('vendor', 'id')->where('tenant_id', $tenantId)],
            'nama_item' => ['required', 'string', 'max:180'],
            'tipe_item' => ['required', 'in:vendor,tambahan'],
            'qty' => ['required', 'integer', 'min:1'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($tenantId, $pemesanan, $data) {
            DetailPemesanan::create([
                'tenant_id' => $tenantId,
                'pemesanan_id' => $pemesanan->id,
                'vendor_id' => $data['vendor_id'] ?: null,
                'nama_item' => $data['nama_item'],
                'tipe_item' => $data['tipe_item'],
                'qty' => $data['qty'],
                'harga_satuan' => $data['harga_satuan'],
                'subtotal' => (float) $data['qty'] * (float) $data['harga_satuan'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            DB::statement('CALL sp_hitung_total_transaksi(?, ?)', [$tenantId, $pemesanan->id]);
        });

        return back()->with('success', 'Rincian item/vendor ditambahkan dan total transaksi dihitung ulang.');
    }

    public function uploadDokumen(Request $request, Pemesanan $pemesanan)
    {
        $data = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:180'],
            'jenis_dokumen' => ['required', 'string', 'max:80'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,docx', 'max:2048'],
        ]);

        $path = $request->file('file')->store('dokumen-pemesanan', 'public');

        DokumenPemesanan::create([
            'pemesanan_id' => $pemesanan->id,
            'nama_dokumen' => $data['nama_dokumen'],
            'jenis_dokumen' => $data['jenis_dokumen'],
            'path_file' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Dokumen pemesanan berhasil diunggah.');
    }
}
