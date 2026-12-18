@extends('layouts.app')

@section('title', 'Tugas Saya — WedPlan')
@section('page_title', 'Daftar Tugas Operasional')

@section('content')
    <div class="wedplan-card p-6">
        <form method="GET" class="flex flex-wrap items-center gap-2.5">
            <select name="status" class="wedplan-input max-w-[180px]">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="dikerjakan" @selected(request('status') === 'dikerjakan')>Dikerjakan</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
            <button type="submit" class="wedplan-btn-secondary">Filter</button>
        </form>

        <div class="mt-6 space-y-3">
            @forelse($tugas as $t)
                <div class="rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-semibold text-[#43141F]">{{ $t->judul_tugas }}</h3>
                            <div class="text-xs text-[#766963]">Acara: {{ $t->acara?->nama_acara }} • Batas: {{ $t->batas_waktu?->format('d M Y H:i') ?? '-' }}</div>
                        </div>
                        <x-status-badge :status="$t->status_tugas" />
                    </div>
                    @if($t->deskripsi)
                        <p class="mt-2 text-xs text-[#5E524D]">{{ $t->deskripsi }}</p>
                    @endif
                    <form method="POST" action="{{ route('pegawai.tugas.update', $t) }}" class="mt-3 flex flex-wrap gap-2">
                        @csrf @method('PATCH')
                        <select name="status_tugas" class="wedplan-input max-w-[160px]">
                            <option value="pending" @selected($t->status_tugas === 'pending')>Pending</option>
                            <option value="dikerjakan" @selected($t->status_tugas === 'dikerjakan')>Dikerjakan</option>
                            <option value="selesai" @selected($t->status_tugas === 'selesai')>Selesai</option>
                        </select>
                        <input type="text" name="catatan_progres" value="{{ $t->catatan_progres }}" placeholder="Catatan progres..." class="wedplan-input flex-1 min-w-[200px]">
                        <button type="submit" class="wedplan-btn-primary">Simpan Progres</button>
                    </form>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-[#766963]">Belum ada tugas.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $tugas->links() }}</div>
    </div>
@endsection
