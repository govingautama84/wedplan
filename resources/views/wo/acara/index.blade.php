@extends('layouts.app')

@section('title', 'Manajemen Acara & Rundown — WedPlan')
@section('page_title', 'Jadwal Acara & Rundown')
@section('page_subtitle', 'Atur tanggal, lokasi, rundown kegiatan, dan penugasan pegawai')

@section('content')
    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama acara atau lokasi..." class="wedplan-input max-w-xs">
                <select name="status" class="wedplan-input max-w-[170px]">
                    <option value="">Semua Status</option>
                    @foreach(['direncanakan', 'berlangsung', 'selesai', 'dibatalkan'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="wedplan-btn-secondary">Filter</button>
            </form>

            <button type="button" onclick="openModal('modal-add-acara')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Buat Jadwal Acara
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Acara</th>
                        <th class="py-3 pr-4">Klien</th>
                        <th class="py-3 pr-4">Tanggal & Waktu</th>
                        <th class="py-3 pr-4">Lokasi</th>
                        <th class="py-3 pr-4">Rundown / Tugas</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($acara as $ac)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $ac->nama_acara }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $ac->pemesanan?->klien?->nama }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D]">
                                {{ $ac->tanggal_acara?->format('d M Y') }}<br>
                                {{ $ac->waktu_mulai ? substr($ac->waktu_mulai, 0, 5) : '-' }} - {{ $ac->waktu_selesai ? substr($ac->waktu_selesai, 0, 5) : '-' }}
                            </td>
                            <td class="py-3 pr-4 text-xs">{{ $ac->lokasi }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $ac->rundown_count }} rundown • {{ $ac->tugas_count }} tugas</td>
                            <td class="py-3 pr-4"><x-status-badge :status="$ac->status_acara" /></td>
                            <td class="py-3 text-right">
                                <a href="{{ route('wo.acara.show', $ac) }}" class="wedplan-btn-secondary px-3 py-1.5 text-xs">Kelola Rundown</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 text-center text-[#766963]">Belum ada jadwal acara.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $acara->links() }}</div>
    </div>

    <div id="modal-add-acara" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-lg p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Buat Jadwal Acara Baru</h3>
            <form method="POST" action="{{ route('wo.acara.store') }}" class="mt-4 space-y-3">
                @csrf
                <select name="pemesanan_id" required class="wedplan-input">
                    <option value="">Pilih Pemesanan Terkait</option>
                    @foreach($pemesananSiap as $pm)
                        <option value="{{ $pm->id }}">{{ $pm->nomor_pemesanan }} — {{ $pm->klien?->nama }} ({{ $pm->tanggal_acara?->format('d/m/Y') }})</option>
                    @endforeach
                </select>
                <input type="text" name="nama_acara" required class="wedplan-input" placeholder="Nama Acara (mis. The Wedding of ...)">
                <div class="grid grid-cols-3 gap-2">
                    <input type="date" name="tanggal_acara" required class="wedplan-input">
                    <input type="time" name="waktu_mulai" class="wedplan-input">
                    <input type="time" name="waktu_selesai" class="wedplan-input">
                </div>
                <input type="text" name="lokasi" required class="wedplan-input" placeholder="Lokasi Acara">
                <textarea name="catatan" rows="2" class="wedplan-input" placeholder="Catatan teknis acara"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-acara')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Acara</button>
                </div>
            </form>
        </div>
    </div>
@endsection
