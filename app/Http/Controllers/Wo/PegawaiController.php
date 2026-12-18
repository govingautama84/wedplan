<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pegawai;
use App\Models\Role;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pegawai::with('user');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_aktif', $request->query('status') === '1');
        }

        $pegawai = $query->latest()->paginate(10)->withQueryString();

        return view('wo.pegawai.index', compact('pegawai'));
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email',
                Rule::unique('pegawai', 'email')->where('tenant_id', $tenantId),
            ],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $rolePegawai = Role::where('kode', 'pegawai')->firstOrFail();

        DB::transaction(function () use ($data, $tenantId, $rolePegawai) {
            $user = User::create([
                'tenant_id' => $tenantId,
                'role_id' => $rolePegawai->id,
                'name' => $data['nama'],
                'email' => $data['email'],
                'no_telepon' => $data['no_telepon'],
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);

            $pegawai = Pegawai::create([
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
                'nama' => $data['nama'],
                'jabatan' => $data['jabatan'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'status_aktif' => true,
            ]);

            AuditLog::record('CREATE_PEGAWAI', 'pegawai', $pegawai->id, null, ['nama' => $pegawai->nama]);
        });

        return back()->with('success', 'Pegawai baru dan akun login berhasil ditambahkan.');
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($pegawai->user_id),
                Rule::unique('pegawai', 'email')->where('tenant_id', $tenantId)->ignore($pegawai->id),
            ],
            'status_aktif' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($pegawai, $data) {
            $pegawai->update($data);

            if ($pegawai->user) {
                $pegawai->user->update([
                    'name' => $data['nama'],
                    'email' => $data['email'],
                    'no_telepon' => $data['no_telepon'],
                    'is_active' => (bool) $data['status_aktif'],
                ]);
            }

            AuditLog::record('UPDATE_PEGAWAI', 'pegawai', $pegawai->id, null, ['nama' => $pegawai->nama]);
        });

        return back()->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai)
    {
        if ($pegawai->tugas()->exists() || $pegawai->rundown()->exists()) {
            $pegawai->update(['status_aktif' => false]);
            if ($pegawai->user) {
                $pegawai->user->update(['is_active' => false]);
            }
            return back()->with('success', 'Pegawai memiliki riwayat tugas/rundown sehingga statusnya dinonaktifkan.');
        }

        DB::transaction(function () use ($pegawai) {
            $user = $pegawai->user;
            $id = $pegawai->id;
            $pegawai->delete();
            if ($user) {
                $user->delete();
            }
            AuditLog::record('DELETE_PEGAWAI', 'pegawai', $id);
        });

        return back()->with('success', 'Data pegawai berhasil dihapus.');
    }
}
