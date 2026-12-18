@extends('layouts.app')

@section('title', 'Detail Acara Pegawai — WedPlan')
@section('page_title', $acara->nama_acara)
@section('page_subtitle', $acara->tanggal_acara?->format('d M Y') . ' • ' . $acara->lokasi)

@section('content')
    <a href="{{ route('pegawai.acara.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Jadwal Acara
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 lg:col-span-7">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Rundown Acara</h2>
            <div class="mt-4 space-y-3">
                @foreach($acara->rundown as $rd)
                    <div class="rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-[#5C1E2B]">{{ substr($rd->waktu_mulai, 0, 5) }} - {{ $rd->waktu_selesai ? substr($rd->waktu_selesai, 0, 5) : 'Selesai' }}</div>
                                <div class="font-semibold text-[#43141F]">{{ $rd->nama_kegiatan }}</div>
                                <div class="text-xs text-[#766963]">PJ: {{ $rd->penanggungJawab?->nama ?? '-' }}</div>
                            </div>
                            @if((int) $rd->pegawai_id === (int) $pegawai->id)
                                <form method="POST" action="{{ route('pegawai.rundown.update', $rd) }}">
                                    @csrf @method('PATCH')
                                    <select name="progres" onchange="this.form.submit()" class="rounded-lg border border-[#DDD0BE] bg-white px-2.5 py-1 text-xs">
                                        <option value="belum_mulai" @selected($rd->progres === 'belum_mulai')>Belum Mulai</option>
                                        <option value="berjalan" @selected($rd->progres === 'berjalan')>Berjalan</option>
                                        <option value="selesai" @selected($rd->progres === 'selesai')>Selesai</option>
                                    </select>
                                </form>
                            @else
                                <x-status-badge :status="$rd->progres" />
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="wedplan-card p-6 lg:col-span-5">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Tugas Anda di Acara Ini</h2>
            <div class="mt-4 space-y-3">
                @foreach($acara->tugas as $tg)
                    <div class="rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-3.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#43141F]">{{ $tg->judul_tugas }}</span>
                            <x-status-badge :status="$tg->status_tugas" />
                        </div>
                        <form method="POST" action="{{ route('pegawai.tugas.update', $tg) }}" class="mt-2.5 space-y-2">
                            @csrf @method('PATCH')
                            <select name="status_tugas" class="wedplan-input">
                                <option value="pending" @selected($tg->status_tugas === 'pending')>Pending</option>
                                <option value="dikerjakan" @selected($tg->status_tugas === 'dikerjakan')>Dikerjakan</option>
                                <option value="selesai" @selected($tg->status_tugas === 'selesai')>Selesai</option>
                            </select>
                            <input type="text" name="catatan_progres" value="{{ $tg->catatan_progres }}" placeholder="Catatan progres..." class="wedplan-input">
                            <button type="submit" class="wedplan-btn-primary w-full">Simpan Progres</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
