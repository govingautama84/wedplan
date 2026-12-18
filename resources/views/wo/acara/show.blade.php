@extends('layouts.app')

@section('title', 'Detail Acara & Rundown — WedPlan')
@section('page_title', $acara->nama_acara)
@section('page_subtitle', $acara->tanggal_acara?->format('d M Y') . ' • ' . $acara->lokasi)

@section('content')
    <a href="{{ route('wo.acara.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Daftar Acara
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-12">
        <!-- Rundown Section -->
        <div class="wedplan-card p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Susunan Rundown Acara</h2>
                <button type="button" onclick="openModal('modal-add-rundown')" class="wedplan-btn-primary text-xs">+ Tambah Kegiatan</button>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($acara->rundown as $rd)
                    <div class="rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-xs font-bold text-[#5C1E2B]">{{ substr($rd->waktu_mulai, 0, 5) }} - {{ $rd->waktu_selesai ? substr($rd->waktu_selesai, 0, 5) : 'Selesai' }}</span>
                                <h3 class="font-semibold text-[#43141F]">{{ $rd->nama_kegiatan }}</h3>
                                <div class="text-xs text-[#766963]">PJ: {{ $rd->penanggungJawab?->nama ?? 'Belum ditentukan' }}</div>
                            </div>

                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('wo.acara.rundown.update', [$acara, $rd]) }}" class="flex items-center gap-1.5">
                                    @csrf @method('PATCH')
                                    <select name="progres" onchange="this.form.submit()" class="rounded-lg border border-[#DDD0BE] bg-white px-2 py-1 text-xs">
                                        <option value="belum_mulai" @selected($rd->progres === 'belum_mulai')>Belum Mulai</option>
                                        <option value="berjalan" @selected($rd->progres === 'berjalan')>Berjalan</option>
                                        <option value="selesai" @selected($rd->progres === 'selesai')>Selesai</option>
                                    </select>
                                </form>
                                <form method="POST" action="{{ route('wo.acara.rundown.destroy', [$acara, $rd]) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-[#8F2222] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                        @if($rd->deskripsi)
                            <p class="mt-2 text-xs text-[#5E524D]">{{ $rd->deskripsi }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#766963]">Belum ada rundown kegiatan.</p>
                @endforelse
            </div>
        </div>

        <!-- Info & Tugas Pegawai -->
        <div class="space-y-6 lg:col-span-5">
            <div class="wedplan-card p-6">
                <h2 class="font-display text-xl font-bold text-[#43141F]">Edit Info & Status Acara</h2>
                <form method="POST" action="{{ route('wo.acara.update', $acara) }}" class="mt-3 space-y-2.5 text-sm">
                    @csrf @method('PUT')
                    <input type="text" name="nama_acara" value="{{ $acara->nama_acara }}" required class="wedplan-input">
                    <div class="grid grid-cols-3 gap-2">
                        <input type="date" name="tanggal_acara" value="{{ $acara->tanggal_acara?->toDateString() }}" required class="wedplan-input">
                        <input type="time" name="waktu_mulai" value="{{ $acara->waktu_mulai ? substr($acara->waktu_mulai, 0, 5) : '' }}" class="wedplan-input">
                        <input type="time" name="waktu_selesai" value="{{ $acara->waktu_selesai ? substr($acara->waktu_selesai, 0, 5) : '' }}" class="wedplan-input">
                    </div>
                    <input type="text" name="lokasi" value="{{ $acara->lokasi }}" required class="wedplan-input">
                    <select name="status_acara" class="wedplan-input">
                        @foreach(['direncanakan', 'berlangsung', 'selesai', 'dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected($acara->status_acara === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="wedplan-btn-primary w-full">Simpan Perubahan Acara</button>
                </form>
            </div>

            <div class="wedplan-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold text-[#43141F]">Penugasan Pegawai</h2>
                    <button type="button" onclick="openModal('modal-add-tugas')" class="wedplan-btn-secondary text-xs">+ Tugas</button>
                </div>
                <div class="mt-3 space-y-2.5 text-xs">
                    @forelse($acara->tugas as $tg)
                        <div class="rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#43141F]">{{ $tg->judul_tugas }}</span>
                                <x-status-badge :status="$tg->status_tugas" />
                            </div>
                            <div class="mt-1 text-[#766963]">Pegawai: {{ $tg->pegawai?->nama }}</div>
                            @if($tg->catatan_progres)
                                <div class="mt-1 text-[#5E524D]">Progres: {{ $tg->catatan_progres }}</div>
                            @endif
                            <form method="POST" action="{{ route('wo.acara.tugas.destroy', [$acara, $tg]) }}" class="mt-2 text-right">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-[11px] text-[#8F2222] hover:underline">Hapus Tugas</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-[#766963]">Belum ada tugas yang diberikan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div id="modal-add-rundown" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tambah Kegiatan Rundown</h3>
            <form method="POST" action="{{ route('wo.acara.rundown.store', $acara) }}" class="mt-4 space-y-3">
                @csrf
                <input type="text" name="nama_kegiatan" required class="wedplan-input" placeholder="Nama Kegiatan (mis. Akad Nikah)">
                <div class="grid grid-cols-2 gap-3">
                    <input type="time" name="waktu_mulai" required class="wedplan-input">
                    <input type="time" name="waktu_selesai" class="wedplan-input">
                </div>
                <select name="pegawai_id" class="wedplan-input">
                    <option value="">-- Pilih Penanggung Jawab --</option>
                    @foreach($pegawai as $pg)
                        <option value="{{ $pg->id }}">{{ $pg->nama }} ({{ $pg->jabatan }})</option>
                    @endforeach
                </select>
                <textarea name="deskripsi" rows="2" class="wedplan-input" placeholder="Catatan teknis..."></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-rundown')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-add-tugas" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Assign Tugas Pegawai</h3>
            <form method="POST" action="{{ route('wo.acara.tugas.store', $acara) }}" class="mt-4 space-y-3">
                @csrf
                <select name="pegawai_id" required class="wedplan-input">
                    <option value="">Pilih Pegawai</option>
                    @foreach($pegawai as $pg)
                        <option value="{{ $pg->id }}">{{ $pg->nama }} — {{ $pg->jabatan }}</option>
                    @endforeach
                </select>
                <input type="text" name="judul_tugas" required class="wedplan-input" placeholder="Judul Tugas">
                <textarea name="deskripsi" rows="2" class="wedplan-input" placeholder="Instruksi tugas..."></textarea>
                <input type="datetime-local" name="batas_waktu" class="wedplan-input">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-tugas')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Tugaskan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
