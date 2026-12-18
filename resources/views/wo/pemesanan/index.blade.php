@extends('layouts.app')

@section('title', 'Manajemen Pemesanan — WedPlan')
@section('page_title', 'Manajemen Pemesanan Paket')
@section('page_subtitle', 'Pemesanan diproses melalui Stored Procedure dan Transaction database')

@section('content')
    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesan, klien, lokasi..." class="wedplan-input max-w-xs">
                <select name="status" class="wedplan-input max-w-[200px]">
                    <option value="">Semua Status</option>
                    @foreach(['Menunggu Konfirmasi', 'Dikonfirmasi', 'Menunggu Pembayaran', 'Dalam Persiapan', 'Selesai', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="wedplan-btn-secondary">Filter</button>
            </form>

            <button type="button" onclick="openModal('modal-add-pemesanan')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Buat Pemesanan
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Nomor</th>
                        <th class="py-3 pr-4">Klien</th>
                        <th class="py-3 pr-4">Paket</th>
                        <th class="py-3 pr-4">Tanggal & Lokasi</th>
                        <th class="py-3 pr-4">Total Tagihan</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($pemesanan as $pm)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $pm->nomor_pemesanan }}</td>
                            <td class="py-3 pr-4">{{ $pm->klien?->nama }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $pm->paket?->nama_paket }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D]">
                                {{ $pm->tanggal_acara?->format('d M Y') }}<br>{{ $pm->lokasi_acara }}
                            </td>
                            <td class="py-3 pr-4 font-semibold text-[#5C1E2B]">
                                Rp {{ number_format((float) $pm->total_harga, 0, ',', '.') }}
                                <div class="text-[11px] font-normal text-[#766963]">Terbayar: Rp {{ number_format($pm->total_terbayar, 0, ',', '.') }}</div>
                            </td>
                            <td class="py-3 pr-4"><x-status-badge :status="$pm->status_pemesanan" /></td>
                            <td class="py-3 text-right">
                                <a href="{{ route('wo.pemesanan.show', $pm) }}" class="wedplan-btn-secondary px-3 py-1.5 text-xs">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 text-center text-[#766963]">Belum ada pemesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pemesanan->links() }}</div>
    </div>

    <div id="modal-add-pemesanan" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-lg p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Buat Pemesanan Baru</h3>
            <form method="POST" action="{{ route('wo.pemesanan.store') }}" class="mt-4 space-y-3">
                @csrf
                <select name="klien_id" required class="wedplan-input">
                    <option value="">Pilih Klien</option>
                    @foreach($klien as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }} ({{ $k->no_telepon }})</option>
                    @endforeach
                </select>
                <select name="paket_wo_id" required class="wedplan-input">
                    <option value="">Pilih Paket Pernikahan</option>
                    @foreach($paket as $pk)
                        <option value="{{ $pk->id }}">{{ $pk->nama_paket }} — Rp {{ number_format((float) $pk->harga, 0, ',', '.') }}</option>
                    @endforeach
                </select>
                <div class="grid grid-cols-2 gap-3">
                    <input type="date" name="tanggal_acara" required class="wedplan-input">
                    <input type="number" name="jumlah_tamu" value="200" required class="wedplan-input" placeholder="Jumlah Tamu">
                </div>
                <input type="text" name="lokasi_acara" required class="wedplan-input" placeholder="Lokasi Acara di Bandar Lampung">
                <textarea name="catatan" rows="2" class="wedplan-input" placeholder="Catatan tema/permintaan khusus"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-pemesanan')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Pemesanan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
