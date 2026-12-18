@extends('layouts.app')

@section('title', $tenant->nama_perusahaan . ' — WedPlan')
@section('page_title', $tenant->nama_perusahaan)
@section('page_subtitle', $tenant->alamat . ', ' . $tenant->kota)

@section('content')
    <a href="{{ route('klien.wo.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Daftar WO
    </a>

    <div class="wedplan-card mt-4 p-6">
        <p class="text-sm text-[#5E524D]">{{ $tenant->deskripsi }}</p>
        <div class="mt-2 text-xs text-[#766963]">Pemilik: {{ $tenant->nama_pemilik }} • Telp: {{ $tenant->no_telepon }} • Email: {{ $tenant->email }}</div>
    </div>

    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach($packages as $pkg)
            <div class="wedplan-card p-6 flex flex-col justify-between">
                <div>
                    <span class="rounded-full bg-[#F7EBEE] px-2.5 py-0.5 text-[11px] font-semibold text-[#5C1E2B]">{{ $pkg->kategori?->nama_kategori }}</span>
                    <h3 class="mt-2 font-display text-2xl font-bold text-[#43141F]">{{ $pkg->nama_paket }}</h3>
                    <p class="mt-1 text-xs text-[#766963]">Kapasitas {{ $pkg->kapasitas_tamu }} tamu</p>
                    <p class="mt-2 text-xs text-[#5E524D]">{{ $pkg->deskripsi }}</p>
                </div>
                <div class="mt-5 border-t border-[#EFE7DC] pt-4">
                    <div class="text-lg font-bold text-[#5C1E2B] mb-3">Rp {{ number_format((float) $pkg->harga, 0, ',', '.') }}</div>
                    <a href="{{ route('klien.paket.show', $pkg) }}" class="wedplan-btn-primary w-full">Detail & Pesan Paket</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
