<?php

namespace App\Http\Controllers\Wo;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\AuditLog;
use App\Models\Pegawai;
use App\Models\Pemesanan;
use App\Models\RundownAcara;
use App\Models\TugasPegawai;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcaraController extends Controller
{
    public function index(Request $request)
    {
        $query = Acara::with(['pemesanan.klien'])->withCount(['rundown', 'tugas']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_acara', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status_acara', $status);
        }

        $acara = $query->orderBy('tanggal_acara')->paginate(10)->withQueryString();
        $pemesananSiap = Pemesanan::with('klien')
            ->doesntHave('acara')
            ->whereNotIn('status_pemesanan', ['Dibatalkan'])
            ->orderBy('tanggal_acara')
            ->get();

        return view('wo.acara.index', compact('acara', 'pemesananSiap'));
    }

    public function store(Request $request)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'pemesanan_id' => [
                'required',
                Rule::exists('pemesanan', 'id')->where('tenant_id', $tenantId),
                Rule::unique('acara', 'pemesanan_id')->where('tenant_id', $tenantId),
            ],
            'nama_acara' => ['required', 'string', 'max:180'],
            'tanggal_acara' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $acara = Acara::create($data + ['status_acara' => 'direncanakan']);
        AuditLog::record('CREATE_ACARA', 'acara', $acara->id, null, ['nama_acara' => $acara->nama_acara]);

        return redirect()->route('wo.acara.show', $acara)->with('success', 'Jadwal acara berhasil dibuat.');
    }

    public function show(Acara $acara)
    {
        $acara->load([
            'pemesanan.klien',
            'pemesanan.paket',
            'rundown.penanggungJawab',
            'tugas.pegawai',
            'anggaran',
        ]);

        $pegawai = Pegawai::where('status_aktif', true)->orderBy('nama')->get();

        return view('wo.acara.show', compact('acara', 'pegawai'));
    }

    public function update(Request $request, Acara $acara)
    {
        $data = $request->validate([
            'nama_acara' => ['required', 'string', 'max:180'],
            'tanggal_acara' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:255'],
            'status_acara' => ['required', 'in:direncanakan,berlangsung,selesai,dibatalkan'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $acara->update($data);

        return back()->with('success', 'Detail jadwal acara diperbarui.');
    }

    public function storeRundown(Request $request, Acara $acara)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'pegawai_id' => ['nullable', Rule::exists('pegawai', 'id')->where('tenant_id', $tenantId)],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'nama_kegiatan' => ['required', 'string', 'max:180'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $nextUrutan = $data['urutan'] ?? ($acara->rundown()->max('urutan') + 1);

        RundownAcara::create([
            'acara_id' => $acara->id,
            'pegawai_id' => $data['pegawai_id'] ?: null,
            'waktu_mulai' => $data['waktu_mulai'],
            'waktu_selesai' => $data['waktu_selesai'] ?: null,
            'nama_kegiatan' => $data['nama_kegiatan'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'progres' => 'belum_mulai',
            'urutan' => $nextUrutan,
        ]);

        return back()->with('success', 'Kegiatan rundown berhasil ditambahkan.');
    }

    public function updateRundown(Request $request, Acara $acara, RundownAcara $rundown)
    {
        abort_unless((int) $rundown->acara_id === (int) $acara->id, 404);

        $data = $request->validate([
            'progres' => ['required', 'in:belum_mulai,berjalan,selesai'],
        ]);

        $rundown->update($data);

        return back()->with('success', 'Progres rundown diperbarui.');
    }

    public function destroyRundown(Acara $acara, RundownAcara $rundown)
    {
        abort_unless((int) $rundown->acara_id === (int) $acara->id, 404);
        $rundown->delete();

        return back()->with('success', 'Item rundown dihapus.');
    }

    public function storeTugas(Request $request, Acara $acara)
    {
        $tenantId = TenantContext::id();

        $data = $request->validate([
            'pegawai_id' => ['required', Rule::exists('pegawai', 'id')->where('tenant_id', $tenantId)],
            'judul_tugas' => ['required', 'string', 'max:180'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'batas_waktu' => ['nullable', 'date'],
        ]);

        TugasPegawai::create([
            'acara_id' => $acara->id,
            'pegawai_id' => $data['pegawai_id'],
            'judul_tugas' => $data['judul_tugas'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'batas_waktu' => $data['batas_waktu'] ?? null,
            'status_tugas' => 'pending',
        ]);

        return back()->with('success', 'Tugas pegawai berhasil ditugaskan.');
    }

    public function destroyTugas(Acara $acara, TugasPegawai $tugas)
    {
        abort_unless((int) $tugas->acara_id === (int) $acara->id, 404);
        $tugas->delete();

        return back()->with('success', 'Tugas pegawai dihapus.');
    }
}
