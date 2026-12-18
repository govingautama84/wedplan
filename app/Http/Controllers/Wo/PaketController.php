<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KategoriPaket;
use App\Models\PaketWo;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $query = PaketWo::with('kategori');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_paket', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kat = $request->query('kategori_id')) {
            $query->where('kategori_paket_id', $kat);
        }

        if ($request->filled('status')) {
            $query->where('status_tersedia', $request->query('status') === '1');
        }

        $paket = $query->latest()->paginate(9)->withQueryString();
        $kategori = KategoriPaket::orderBy('nama_kategori')->get();

        return view('wo.paket.index', compact('paket', 'kategori'));
    }

    public function storeKategori(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:120',
                Rule::unique('kategori_paket', 'nama_kategori')->where('tenant_id', $tenantId),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        KategoriPaket::create($data);

        return back()->with('success', 'Kategori paket berhasil ditambahkan.');
    }

    public function destroyKategori(KategoriPaket $kategori)
    {
        if ($kategori->paketWo()->exists()) {
            return back()->withErrors(['kategori' => 'Kategori masih digunakan oleh paket pernikahan.']);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori paket berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'kategori_paket_id' => [
                'required',
                Rule::exists('kategori_paket', 'id')->where('tenant_id', $tenantId),
            ],
            'nama_paket' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kapasitas_tamu' => ['required', 'integer', 'min:10'],
            'fasilitas' => ['nullable', 'string', 'max:3000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_tersedia' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('paket', 'public');
        }

        $data['status_tersedia'] = $request->boolean('status_tersedia', true);
        $paket = PaketWo::create($data);

        AuditLog::record('CREATE_PAKET', 'paket_wo', $paket->id, null, ['nama_paket' => $paket->nama_paket]);

        return back()->with('success', 'Paket pernikahan berhasil ditambahkan.');
    }

    public function update(Request $request, PaketWo $paket)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'kategori_paket_id' => [
                'required',
                Rule::exists('kategori_paket', 'id')->where('tenant_id', $tenantId),
            ],
            'nama_paket' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kapasitas_tamu' => ['required', 'integer', 'min:10'],
            'fasilitas' => ['nullable', 'string', 'max:3000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_tersedia' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            if ($paket->foto) {
                Storage::disk('public')->delete($paket->foto);
            }
            $data['foto'] = $request->file('foto')->store('paket', 'public');
        }

        $paket->update($data);
        AuditLog::record('UPDATE_PAKET', 'paket_wo', $paket->id, null, ['nama_paket' => $paket->nama_paket]);

        return back()->with('success', 'Paket pernikahan berhasil diperbarui.');
    }

    public function destroy(PaketWo $paket)
    {
        if ($paket->pemesanan()->exists()) {
            $paket->update(['status_tersedia' => false]);
            return back()->with('success', 'Paket sudah pernah dipesan sehingga statusnya diubah menjadi tidak tersedia.');
        }

        if ($paket->foto) {
            Storage::disk('public')->delete($paket->foto);
        }

        $id = $paket->id;
        $paket->delete();
        AuditLog::record('DELETE_PAKET', 'paket_wo', $id);

        return back()->with('success', 'Paket pernikahan berhasil dihapus.');
    }
}
