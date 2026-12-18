@extends('layouts.app')

@section('title', 'Dashboard Klien — WedPlan')
@section('page_title', 'Beranda Klien')
@section('page_subtitle', 'Pantau pemesanan pernikahan, tagihan, dan jelajahi Wedding Organizer di Bandar Lampung')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Pemesanan Saya</div>
            <div class="mt-2 font-display text-3xl font-bold text-[#43141F]">{{ $stats['total_pemesanan'] }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Dalam Persiapan</div>
            <div class="mt-2 font-display text-3xl font-bold text-[#5C1E2B]">{{ $stats['dalam_persiapan'] }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Total Tagihan</div>
            <div class="mt-2 text-xl font-bold text-[#43141F]">Rp {{ number_format($stats['total_tagihan'], 0, ',', '.') }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Terbayar Terverifikasi</div>
            <div class="mt-2 text-xl font-bold text-[#1E633D]">Rp {{ number_format($stats['total_terbayar'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Pemesanan Terbaru Anda</h2>
                <a href="{{ route('klien.pemesanan.index') }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Lihat semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse($pemesanan->take(4) as $pm)
                    <a href="{{ route('klien.pemesanan.show', $pm->id) }}" class="block rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-4 hover:border-[#5C1E2B] transition">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-[#43141F]">{{ $pm->nomor_pemesanan }} — {{ $pm->paket?->nama_paket }}</span>
                            <x-status-badge :status="$pm->status_pemesanan" />
                        </div>
                        <div class="mt-1 text-xs text-[#766963]">{{ $pm->tenant?->nama_perusahaan }} • {{ $pm->tanggal_acara?->format('d M Y') }}</div>
                    </a>
                @empty
                    <p class="text-xs text-[#766963]">Anda belum memiliki pemesanan. Jelajahi WO di Bandar Lampung untuk memesan paket.</p>
                @endforelse
            </div>
        </div>

        <div class="wedplan-card p-6 lg:col-span-5">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">WO Bandar Lampung</h2>
                <a href="{{ route('klien.wo.index') }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Semua WO</a>
            </div>
            <div class="mt-4 space-y-3">
                @foreach($tenants as $wo)
                    <a href="{{ route('klien.wo.show', $wo->slug) }}" class="flex items-center justify-between rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-3.5 hover:border-[#5C1E2B] transition">
                        <div>
                            <div class="font-semibold text-sm text-[#43141F]">{{ $wo->nama_perusahaan }}</div>
                            <div class="text-xs text-[#766963]">{{ $wo->paket_wo_count }} paket tersedia</div>
                        </div>
                        <span class="text-xs font-semibold text-[#5C1E2B]">Lihat &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
