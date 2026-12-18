<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\Anggaran;
use App\Models\AuditLog;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use App\Models\Vendor;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggaranController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = TenantContext::id();

        $rekapAcara = DB::table('vw_rekap_acara')
            ->where('tenant_id', $tenantId)
            ->orderBy('tanggal_acara')
            ->get();

        $anggaranList = Anggaran::with(['acara.pemesanan.klien', 'pengeluaran.kategori', 'pengeluaran.vendor'])
            ->latest()
            ->get();

        $acaraTanpaAnggaran = Acara::doesntHave('anggaran')->orderBy('tanggal_acara')->get();
        $kategori = KategoriPengeluaran::orderBy('nama_kategori')->get();
        $vendors = Vendor::where('status_kerjasama', 'aktif')->orderBy('nama_vendor')->get();

        $pengeluaranQuery = Pengeluaran::with(['anggaran.acara', 'kategori', 'vendor']);
        if ($katId = $request->query('kategori_id')) {
            $pengeluaranQuery->where('kategori_pengeluaran_id', $katId);
        }
        if ($acaraId = $request->query('acara_id')) {
            $pengeluaranQuery->whereHas('anggaran', fn ($q) => $q->where('acara_id', $acaraId));
        }

        $pengeluaran = $pengeluaranQuery->latest('tanggal_pengeluaran')->paginate(10)->withQueryString();

        $totalAnggaran = (float) $anggaranList->sum('total_anggaran');
        $totalPengeluaran = (float) Pengeluaran::sum('jumlah');

        return view('wo.anggaran.index', compact(
            'rekapAcara',
            'anggaranList',
            'acaraTanpaAnggaran',
            'kategori',
            'vendors',
            'pengeluaran',
            'totalAnggaran',
            'totalPengeluaran'
        ));
    }

    public function storeAnggaran(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'acara_id' => [
                'required',
                Rule::exists('acara', 'id')->where('tenant_id', $tenantId),
            ],
            'total_anggaran' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        Anggaran::updateOrCreate(
            ['tenant_id' => $tenantId, 'acara_id' => $data['acara_id']],
            ['total_anggaran' => $data['total_anggaran'], 'catatan' => $data['catatan'] ?? null]
        );

        return back()->with('success', 'Anggaran acara berhasil disimpan.');
    }

    public function storeKategori(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:120',
                Rule::unique('kategori_pengeluaran', 'nama_kategori')->where('tenant_id', $tenantId),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        KategoriPengeluaran::create($data);

        return back()->with('success', 'Kategori pengeluaran ditambahkan.');
    }

    public function storePengeluaran(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'anggaran_id' => ['required', Rule::exists('anggaran', 'id')->where('tenant_id', $tenantId)],
            'kategori_pengeluaran_id' => ['required', Rule::exists('kategori_pengeluaran', 'id')->where('tenant_id', $tenantId)],
            'vendor_id' => ['nullable', Rule::exists('vendor', 'id')->where('tenant_id', $tenantId)],
            'deskripsi' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
            'tanggal_pengeluaran' => ['required', 'date'],
            'bukti_pengeluaran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('bukti_pengeluaran')) {
            $data['bukti_pengeluaran'] = $request->file('bukti_pengeluaran')->store('bukti-pengeluaran', 'public');
        }

        DB::transaction(function () use ($data) {
            DB::statement('SET @wedplan_actor_id = ?', [auth()->id()]);
            Pengeluaran::create($data);
        });

        return back()->with('success', 'Pengeluaran berhasil dicatat dan sisa anggaran diperbarui.');
    }

    public function destroyPengeluaran(Pengeluaran $pengeluaran)
    {
        $id = $pengeluaran->id;
        $jumlah = $pengeluaran->jumlah;
        $pengeluaran->delete();
        AuditLog::record('DELETE_PENGELUARAN', 'pengeluaran', $id, ['jumlah' => $jumlah]);

        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
