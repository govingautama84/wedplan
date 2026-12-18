<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KategoriVendor;
use App\Models\Vendor;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $query = Vendor::with('kategori');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_vendor', 'like', "%{$search}%")
                    ->orWhere('kontak', 'like', "%{$search}%");
            });
        }

        if ($kat = $request->query('kategori_id')) {
            $query->where('kategori_vendor_id', $kat);
        }

        if ($status = $request->query('status')) {
            $query->where('status_kerjasama', $status);
        }

        $vendors = $query->latest()->paginate(10)->withQueryString();
        $kategori = KategoriVendor::orderBy('nama_kategori')->get();

        return view('wo.vendor.index', compact('vendors', 'kategori'));
    }

    public function storeKategori(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:120',
                Rule::unique('kategori_vendor', 'nama_kategori')->where('tenant_id', $tenantId),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        KategoriVendor::create($data);

        return back()->with('success', 'Kategori vendor berhasil ditambahkan.');
    }

    public function destroyKategori(KategoriVendor $kategori)
    {
        if ($kategori->vendor()->exists()) {
            return back()->withErrors(['kategori' => 'Kategori masih memiliki vendor terdaftar.']);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori vendor berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'kategori_vendor_id' => [
                'required',
                Rule::exists('kategori_vendor', 'id')->where('tenant_id', $tenantId),
            ],
            'nama_vendor' => ['required', 'string', 'max:150'],
            'kontak' => ['required', 'string', 'max:80'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'tarif' => ['required', 'numeric', 'min:0'],
            'status_kerjasama' => ['required', 'in:aktif,nonaktif'],
        ]);

        $vendor = Vendor::create($data);
        AuditLog::record('CREATE_VENDOR', 'vendor', $vendor->id, null, ['nama_vendor' => $vendor->nama_vendor]);

        return back()->with('success', 'Mitra vendor berhasil ditambahkan.');
    }

    public function update(Request $request, Vendor $vendor)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'kategori_vendor_id' => [
                'required',
                Rule::exists('kategori_vendor', 'id')->where('tenant_id', $tenantId),
            ],
            'nama_vendor' => ['required', 'string', 'max:150'],
            'kontak' => ['required', 'string', 'max:80'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'tarif' => ['required', 'numeric', 'min:0'],
            'status_kerjasama' => ['required', 'in:aktif,nonaktif'],
        ]);

        $vendor->update($data);
        AuditLog::record('UPDATE_VENDOR', 'vendor', $vendor->id, null, ['nama_vendor' => $vendor->nama_vendor]);

        return back()->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy(Vendor $vendor)
    {
        try {
            $id = $vendor->id;
            $vendor->delete();
            AuditLog::record('DELETE_VENDOR', 'vendor', $id);
            return back()->with('success', 'Data vendor berhasil dihapus.');
        } catch (\Throwable $e) {
            $vendor->update(['status_kerjasama' => 'nonaktif']);
            return back()->with('success', 'Vendor memiliki riwayat transaksi sehingga status kerja samanya dinonaktifkan.');
        }
    }
}
