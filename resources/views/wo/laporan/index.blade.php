@extends('layouts.app')

@section('title', 'Laporan & Ekspor PDF — WedPlan')
@section('page_title', 'Laporan Operasional & Keuangan')
@section('page_subtitle', 'Laporan berbasis database view tenant dengan filter tanggal, status, cetak, dan ekspor PDF')

@section('content')
    <div class="wedplan-card p-6 no-print mb-6">
        <form method="GET" action="{{ route('wo.laporan.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="mb-1 block text-xs font-semibold text-[#43141F]">Jenis Laporan</label>
                <select name="jenis" class="wedplan-input min-w-[200px]">
                    <option value="pemesanan" @selected($jenis === 'pemesanan')>Laporan Pemesanan</option>
                    <option value="pembayaran" @selected($jenis === 'pembayaran')>Laporan Pembayaran</option>
                    <option value="pendapatan" @selected($jenis === 'pendapatan')>Laporan Pendapatan</option>
                    <option value="pengeluaran" @selected($jenis === 'pengeluaran')>Laporan Pengeluaran</option>
                    <option value="anggaran" @selected($jenis === 'anggaran')>Laporan Anggaran Acara</option>
                    <option value="klien" @selected($jenis === 'klien')>Laporan Klien</option>
                    <option value="paket" @selected($jenis === 'paket')>Laporan Paket Pernikahan</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-[#43141F]">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="wedplan-input">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-[#43141F]">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="wedplan-input">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-[#43141F]">Status (Opsional)</label>
                <input type="text" name="status" value="{{ $status }}" placeholder="mis. Lunas / Selesai" class="wedplan-input">
            </div>
            <button type="submit" class="wedplan-btn-primary">Tampilkan</button>
            <button type="button" onclick="window.print()" class="wedplan-btn-secondary">
                <i data-lucide="printer" class="h-4 w-4"></i> Cetak
            </button>
            <a href="{{ route('wo.laporan.pdf', request()->query()) }}" class="wedplan-btn-secondary">
                <i data-lucide="file-down" class="h-4 w-4"></i> Unduh PDF
            </a>
        </form>
    </div>

    <div class="wedplan-card p-6">
        <div class="flex items-center justify-between border-b border-[#EAE0D2] pb-4">
            <div>
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Laporan {{ ucfirst($jenis) }} — {{ $tenant->nama_perusahaan }}</h2>
                <p class="text-xs text-[#766963]">Dicetak pada {{ now()->format('d M Y H:i') }} WIB</p>
            </div>
            @if($totalNominal > 0)
                <div class="text-right">
                    <div class="text-xs text-[#766963]">Total Akumulasi</div>
                    <div class="text-lg font-bold text-[#5C1E2B]">Rp {{ number_format($totalNominal, 0, ',', '.') }}</div>
                </div>
            @endif
        </div>

        <div class="mt-4 overflow-x-auto">
            @include('wo.laporan._table')
        </div>
    </div>
@endsection
