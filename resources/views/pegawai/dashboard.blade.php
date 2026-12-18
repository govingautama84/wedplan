@extends('layouts.app')

@section('title', 'Dashboard Pegawai — WedPlan')
@section('page_title', 'Dashboard Pegawai WO')
@section('page_subtitle', $pegawai->nama . ' • ' . $pegawai->jabatan)

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['label' => 'Tugas Pending', 'val' => $stats['tugas_pending'], 'bg' => 'bg-[#F3E7D3] text-[#7A5320]'],
            ['label' => 'Sedang Dikerjakan', 'val' => $stats['tugas_dikerjakan'], 'bg' => 'bg-[#E9EEF7] text-[#284B80]'],
            ['label' => 'Tugas Selesai', 'val' => $stats['tugas_selesai'], 'bg' => 'bg-[#E5F2EA] text-[#1E633D]'],
            ['label' => 'Acara Ditugaskan', 'val' => $stats['total_acara'], 'bg' => 'bg-[#F7EBEE] text-[#5C1E2B]'],
        ] as $card)
            <div class="wedplan-card p-5">
                <div class="text-xs font-semibold text-[#766963]">{{ $card['label'] }}</div>
                <div class="mt-2 font-display text-3xl font-bold text-[#43141F]">{{ $card['val'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Daftar Tugas Prioritas</h2>
                <a href="{{ route('pegawai.tugas.index') }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Lihat semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse($tugasTerbaru as $t)
                    <div class="rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-sm text-[#43141F]">{{ $t->judul_tugas }}</span>
                            <x-status-badge :status="$t->status_tugas" />
                        </div>
                        <div class="mt-1 text-xs text-[#766963]">Acara: {{ $t->acara?->nama_acara }}</div>
                        <form method="POST" action="{{ route('pegawai.tugas.update', $t) }}" class="mt-3 flex flex-wrap items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="status_tugas" class="rounded-lg border border-[#DDD0BE] bg-white px-2.5 py-1.5 text-xs">
                                <option value="pending" @selected($t->status_tugas === 'pending')>Pending</option>
                                <option value="dikerjakan" @selected($t->status_tugas === 'dikerjakan')>Dikerjakan</option>
                                <option value="selesai" @selected($t->status_tugas === 'selesai')>Selesai</option>
                            </select>
                            <input type="text" name="catatan_progres" value="{{ $t->catatan_progres }}" placeholder="Catatan progres..." class="rounded-lg border border-[#DDD0BE] bg-white px-2.5 py-1.5 text-xs flex-1 min-w-[160px]">
                            <button type="submit" class="wedplan-btn-primary px-3 py-1.5 text-xs">Update</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-[#766963]">Belum ada tugas yang ditugaskan kepada Anda.</p>
                @endforelse
            </div>
        </div>

        <div class="wedplan-card p-6 lg:col-span-5">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Jadwal Acara Anda</h2>
            <div class="mt-4 space-y-3">
                @forelse($jadwalAcara as $ac)
                    <a href="{{ route('pegawai.acara.show', $ac) }}" class="block rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-4 hover:border-[#5C1E2B] transition">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-sm text-[#43141F]">{{ $ac->nama_acara }}</span>
                            <x-status-badge :status="$ac->status_acara" />
                        </div>
                        <div class="mt-1 text-xs text-[#766963]">{{ $ac->tanggal_acara?->format('d M Y') }} • {{ $ac->lokasi }}</div>
                    </a>
                @empty
                    <p class="text-xs text-[#766963]">Belum ada jadwal acara.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
