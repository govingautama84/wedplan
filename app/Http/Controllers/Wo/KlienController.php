<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Klien;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KlienController extends Controller
{
    public function index(Request $request)
    {
        $query = Klien::withCount('pemesanan');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === '1');
        }

        $klien = $query->latest()->paginate(10)->withQueryString();

        return view('wo.klien.index', compact('klien'));
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('klien', 'email')->where('tenant_id', $tenantId),
            ],
            'no_telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $linkedUserId = User::where('email', $data['email'])
            ->whereHas('role', fn ($q) => $q->where('kode', 'klien'))
            ->value('id');

        $klien = Klien::create($data + [
            'user_id' => $linkedUserId,
            'is_active' => true,
        ]);
        AuditLog::record('CREATE_KLIEN', 'klien', $klien->id, null, ['nama' => $klien->nama]);

        return back()->with('success', 'Data klien berhasil ditambahkan.');
    }

    public function show(Klien $klien)
    {
        $klien->load(['pemesanan.paket', 'pemesanan.pembayaran']);
        return view('wo.klien.show', compact('klien'));
    }

    public function update(Request $request, Klien $klien)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('klien', 'email')->where('tenant_id', $tenantId)->ignore($klien->id),
            ],
            'no_telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $klien->update($data);
        AuditLog::record('UPDATE_KLIEN', 'klien', $klien->id, null, ['nama' => $klien->nama]);

        return back()->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Klien $klien)
    {
        if ($klien->pemesanan()->exists()) {
            $klien->update(['is_active' => false]);
            AuditLog::record('DEACTIVATE_KLIEN', 'klien', $klien->id);
            return back()->with('success', 'Klien memiliki riwayat pemesanan sehingga statusnya dinonaktifkan.');
        }

        $id = $klien->id;
        $klien->delete();
        AuditLog::record('DELETE_KLIEN', 'klien', $id);

        return back()->with('success', 'Data klien berhasil dihapus.');
    }
}
