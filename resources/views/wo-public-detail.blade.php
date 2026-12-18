@extends('layouts.guest')

@section('title', $tenant->nama_perusahaan . ' — WedPlan')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-[#5C1E2B] hover:underline">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Direktori WO
        </a>

        <div class="wedplan-card mt-5 p-6 sm:p-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    @if($tenant->logo)
                        <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->nama_perusahaan }}" class="h-20 w-20 rounded-2xl object-cover border border-[#E5D1B3]">
                    @else
                        <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-[#5C1E2B] font-display text-3xl font-bold text-[#E5D1B3]">
                            {{ strtoupper(substr($tenant->nama_perusahaan, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-[#E5F2EA] px-2.5 py-0.5 text-xs font-semibold text-[#1E633D]">
                            <i data-lucide="badge-check" class="h-3.5 w-3.5"></i> Terverifikasi Bandar Lampung
                        </span>
                        <h1 class="mt-1 font-display text-3xl font-bold text-[#43141F]">{{ $tenant->nama_perusahaan }}</h1>
                        <p class="mt-1 text-sm text-[#766963]">Pemilik: {{ $tenant->nama_pemilik }} • {{ $tenant->no_telepon }}</p>
                    </div>
                </div>
                <div class="text-sm text-[#5E524D] sm:text-right">
                    <div class="font-semibold text-[#43141F]">Alamat Operasional</div>
                    <div>{{ $tenant->alamat }}</div>
                    <div>{{ $tenant->kota }}</div>
                </div>
            </div>
            @if($tenant->deskripsi)
                <p class="mt-6 border-t border-[#EFE7DC] pt-5 text-sm leading-relaxed text-[#5E524D]">{{ $tenant->deskripsi }}</p>
            @endif
        </div>

        <h2 class="mt-10 font-display text-3xl font-bold text-[#43141F]">Paket Pernikahan Tersedia</h2>
        <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($packages as $pkg)
                <div class="wedplan-card flex flex-col justify-between p-6">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-[#F7EBEE] px-2.5 py-1 text-xs font-semibold text-[#5C1E2B]">
                                {{ $pkg->kategori?->nama_kategori }}
                            </span>
                            <span class="text-xs text-[#766963]">Kapasitas {{ $pkg->kapasitas_tamu }} tamu</span>
                        </div>
                        <h3 class="mt-3 font-display text-2xl font-bold text-[#43141F]">{{ $pkg->nama_paket }}</h3>
                        <p class="mt-2 text-sm text-[#5E524D]">{{ $pkg->deskripsi }}</p>

                        @if($pkg->fasilitas)
                            <div class="mt-4 space-y-1 border-t border-[#EFE7DC] pt-3 text-xs text-[#5E524D]">
                                <div class="font-semibold text-[#43141F]">Fasilitas Termasuk:</div>
                                @foreach(explode("\n", $pkg->fasilitas) as $line)
                                    @if(trim($line))
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="check" class="h-3.5 w-3.5 text-[#5C1E2B]"></i>
                                            <span>{{ trim($line) }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-[#EFE7DC] pt-4">
                        <div class="mb-3 text-xl font-bold text-[#5C1E2B]">Rp {{ number_format((float) $pkg->harga, 0, ',', '.') }}</div>
                        @auth
                            @if(auth()->user()->isKlien())
                                <a href="{{ route('klien.paket.show', $pkg) }}" class="wedplan-btn-primary w-full">Pesan Paket Ini</a>
                            @else
                                <span class="block text-center text-xs text-[#766963]">Login sebagai akun Klien untuk melakukan pemesanan.</span>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="wedplan-btn-primary w-full">Masuk untuk Memesan</a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="wedplan-card col-span-full p-8 text-center text-sm text-[#766963]">
                    Wedding Organizer ini belum mempublikasikan paket aktif.
                </div>
            @endforelse
        </div>
    </section>
@endsection
