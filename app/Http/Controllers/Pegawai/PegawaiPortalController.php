<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Acara;
use App\Models\AuditLog;
use App\Models\Pegawai;
use App\Models\RundownAcara;
use App\Models\TugasPegawai;
use Illuminate\Http\Request;

class PegawaiPortalController extends Controller
{
    private function currentPegawai(): Pegawai
    {
        return Pegawai::where('user_id', auth()->id())->firstOrFail();
    }

    public function dashboard()
    {
        $pegawai = $this->currentPegawai();

        $stats = [
            'tugas_pending' => TugasPegawai::where('pegawai_id', $pegawai->id)->where('status_tugas', 'pending')->count(),
            'tugas_dikerjakan' => TugasPegawai::where('pegawai_id', $pegawai->id)->where('status_tugas', 'dikerjakan')->count(),
            'tugas_selesai' => TugasPegawai::where('pegawai_id', $pegawai->id)->where('status_tugas', 'selesai')->count(),
            'total_acara' => Acara::where(function ($q) use ($pegawai) {
                $q->whereHas('tugas', fn ($tq) => $tq->where('pegawai_id', $pegawai->id))
                    ->orWhereHas('rundown', fn ($rq) => $rq->where('pegawai_id', $pegawai->id));
            })->count(),
        ];

        $tugasTerbaru = TugasPegawai::with('acara')
            ->where('pegawai_id', $pegawai->id)
            ->orderByRaw("FIELD(status_tugas, 'pending', 'dikerjakan', 'selesai')")
            ->orderBy('batas_waktu')
            ->take(8)
            ->get();

        $jadwalAcara = Acara::with(['pemesanan.klien'])
            ->where(function ($q) use ($pegawai) {
                $q->whereHas('tugas', fn ($tq) => $tq->where('pegawai_id', $pegawai->id))
                    ->orWhereHas('rundown', fn ($rq) => $rq->where('pegawai_id', $pegawai->id));
            })
            ->orderBy('tanggal_acara')
            ->take(5)
            ->get();

        return view('pegawai.dashboard', compact('pegawai', 'stats', 'tugasTerbaru', 'jadwalAcara'));
    }

    public function acaraIndex()
    {
        $pegawai = $this->currentPegawai();

        $acara = Acara::with(['pemesanan.klien', 'pemesanan.paket'])
            ->where(function ($q) use ($pegawai) {
                $q->whereHas('tugas', fn ($tq) => $tq->where('pegawai_id', $pegawai->id))
                    ->orWhereHas('rundown', fn ($rq) => $rq->where('pegawai_id', $pegawai->id));
            })
            ->orderBy('tanggal_acara')
            ->paginate(10);

        return view('pegawai.acara.index', compact('pegawai', 'acara'));
    }

    public function acaraShow(Acara $acara)
    {
        $pegawai = $this->currentPegawai();

        $assigned = $acara->tugas()->where('pegawai_id', $pegawai->id)->exists()
            || $acara->rundown()->where('pegawai_id', $pegawai->id)->exists();

        abort_unless($assigned, 403, 'Anda tidak ditugaskan pada acara ini.');

        $acara->load(['pemesanan.klien', 'pemesanan.paket', 'rundown.penanggungJawab', 'tugas' => fn ($q) => $q->where('pegawai_id', $pegawai->id)]);

        return view('pegawai.acara.show', compact('pegawai', 'acara'));
    }

    public function tugasIndex(Request $request)
    {
        $pegawai = $this->currentPegawai();
        $query = TugasPegawai::with('acara')->where('pegawai_id', $pegawai->id);

        if ($status = $request->query('status')) {
            $query->where('status_tugas', $status);
        }

        $tugas = $query->orderBy('batas_waktu')->paginate(12)->withQueryString();

        return view('pegawai.tugas.index', compact('pegawai', 'tugas'));
    }

    public function updateTugas(Request $request, TugasPegawai $tugas)
    {
        $pegawai = $this->currentPegawai();
        abort_unless((int) $tugas->pegawai_id === (int) $pegawai->id, 403);

        $data = $request->validate([
            'status_tugas' => ['required', 'in:pending,dikerjakan,selesai'],
            'catatan_progres' => ['nullable', 'string', 'max:1000'],
        ]);

        $tugas->update($data);
        AuditLog::record('UPDATE_TUGAS_PEGAWAI', 'tugas_pegawai', $tugas->id, null, $data);

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }

    public function updateRundown(Request $request, RundownAcara $rundown)
    {
        $pegawai = $this->currentPegawai();
        abort_unless((int) $rundown->pegawai_id === (int) $pegawai->id, 403);

        $data = $request->validate([
            'progres' => ['required', 'in:belum_mulai,berjalan,selesai'],
        ]);

        $rundown->update($data);
        AuditLog::record('UPDATE_RUNDOWN_PEGAWAI', 'rundown_acara', $rundown->id, null, $data);

        return back()->with('success', 'Progres kegiatan rundown diperbarui.');
    }
}
