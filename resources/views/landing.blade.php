@extends('layouts.guest')

@section('title', 'WedPlan — Platform Manajemen Wedding Organizer Bandar Lampung')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden border-b border-[#E7DDD0] bg-gradient-to-b from-[#FAF7F2] via-[#F7EFE4] to-[#FAF7F2]">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-24">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#E5D1B3] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#5C1E2B] shadow-sm">
                    <i data-lucide="sparkles" class="h-3.5 w-3.5 text-[#C98A8B]"></i>
                    <span>Multi-Tenant Wedding Organizer • Kota Bandar Lampung</span>
                </div>

                <h1 class="mt-6 font-display text-4xl font-bold leading-tight text-[#43141F] sm:text-5xl lg:text-6xl">
                    Kelola Pernikahan Elegan dengan Sistem Terintegrasi
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-relaxed text-[#5E524D] sm:text-lg">
                    <strong>WedPlan</strong> mempertemukan calon pengantin di Kota Bandar Lampung dengan perusahaan Wedding Organizer terverifikasi—dilengkapi pengelolaan paket, rundown acara, vendor, pembayaran bertahap, hingga laporan keuangan dalam arsitektur multi-tenant yang aman.
                </p>

                <div class="mt-8 flex flex-wrap gap-3.5">
                    <a href="#direktori" class="wedplan-btn-primary px-6 py-3">
                        <i data-lucide="search" class="h-4 w-4"></i>
                        <span>Jelajahi WO Bandar Lampung</span>
                    </a>
                    <a href="{{ route('register.wo') }}" class="wedplan-btn-secondary px-6 py-3">
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                        <span>Daftarkan Perusahaan WO</span>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-3 gap-4 border-t border-[#E5D1B3]/60 pt-6">
                    <div>
                        <div class="font-display text-2xl font-bold text-[#5C1E2B]">{{ $tenants->count() }}</div>
                        <div class="text-xs text-[#766963]">WO Terverifikasi</div>
                    </div>
                    <div>
                        <div class="font-display text-2xl font-bold text-[#5C1E2B]">{{ $tenants->sum('paket_wo_count') }}</div>
                        <div class="text-xs text-[#766963]">Paket Pernikahan</div>
                    </div>
                    <div>
                        <div class="font-display text-2xl font-bold text-[#5C1E2B]">100%</div>
                        <div class="text-xs text-[#766963]">Isolasi Data Tenant</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="wedplan-card relative overflow-hidden p-6 sm:p-8 bg-gradient-to-br from-[#43141F] to-[#5C1E2B] text-[#FAF7F2]">
                    <div class="flex items-center justify-between border-b border-white/15 pb-4">
                        <div>
                            <div class="text-[11px] uppercase tracking-widest text-[#E5D1B3]">Ekosistem Digital</div>
                            <div class="font-display text-2xl font-bold">Satu Platform, Banyak WO</div>
                        </div>
                        <i data-lucide="crown" class="h-8 w-8 text-[#E5D1B3]"></i>
                    </div>
                    <div class="mt-6 space-y-4 text-sm">
                        <div class="flex items-start gap-3 rounded-xl bg-white/10 p-3.5">
                            <i data-lucide="shield-check" class="mt-0.5 h-5 w-5 shrink-0 text-[#E5D1B3]"></i>
                            <div>
                                <div class="font-semibold">Arsitektur Shared Database – Shared Schema</div>
                                <div class="text-xs text-[#EFE7DC]/80">Data klien, vendor, anggaran, dan pembayaran tiap WO terisolasi ketat per <code class="text-[#E5D1B3]">tenant_id</code>.</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl bg-white/10 p-3.5">
                            <i data-lucide="calendar-heart" class="mt-0.5 h-5 w-5 shrink-0 text-[#E5D1B3]"></i>
                            <div>
                                <div class="font-semibold">Rundown & Progres Real-Time</div>
                                <div class="text-xs text-[#EFE7DC]/80">Koordinasi kru lapangan dan transparansi jadwal acara untuk setiap pasangan.</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl bg-white/10 p-3.5">
                            <i data-lucide="file-check-2" class="mt-0.5 h-5 w-5 shrink-0 text-[#E5D1B3]"></i>
                            <div>
                                <div class="font-semibold">Verifikasi Pembayaran Transaksional</div>
                                <div class="text-xs text-[#EFE7DC]/80">Didukung Database Transaction, Stored Procedure, Trigger, dan Laporan PDF.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Direktori WO -->
    <section id="direktori" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C98A8B]">Direktori Resmi</span>
                <h2 class="mt-1 font-display text-3xl font-bold text-[#43141F] sm:text-4xl">Wedding Organizer Bandar Lampung</h2>
            </div>
            <a href="{{ route('register') }}" class="text-sm font-semibold text-[#5C1E2B] hover:underline">
                Daftar sebagai Klien untuk memesan &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($tenants as $wo)
                <div class="wedplan-card flex flex-col justify-between p-6 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div>
                        <div class="flex items-center gap-3.5">
                            @if($wo->logo)
                                <img src="{{ asset('storage/' . $wo->logo) }}" alt="{{ $wo->nama_perusahaan }}" class="h-14 w-14 rounded-xl object-cover border border-[#E5D1B3]">
                            @else
                                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#F4E6E6] font-display text-xl font-bold text-[#5C1E2B] border border-[#DFB9BA]">
                                    {{ strtoupper(substr($wo->nama_perusahaan, 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#E5F2EA] px-2 py-0.5 text-[11px] font-semibold text-[#1E633D]">
                                    <i data-lucide="badge-check" class="h-3 w-3"></i> Terverifikasi
                                </span>
                                <h3 class="mt-1 font-display text-xl font-bold text-[#43141F]">{{ $wo->nama_perusahaan }}</h3>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-relaxed text-[#5E524D] line-clamp-3">{{ $wo->deskripsi }}</p>

                        <div class="mt-4 space-y-1.5 text-xs text-[#766963]">
                            <div class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#C98A8B]"></i>
                                <span>{{ $wo->alamat }}, {{ $wo->kota }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="gift" class="h-3.5 w-3.5 text-[#C98A8B]"></i>
                                <span>{{ $wo->paket_wo_count }} Paket Pernikahan Tersedia</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-[#EFE7DC] pt-4">
                        <a href="{{ route('public.wo.show', $wo->slug) }}" class="wedplan-btn-secondary w-full">
                            <span>Lihat Profil & Paket</span>
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="wedplan-card col-span-full p-8 text-center text-sm text-[#766963]">
                    Belum ada Wedding Organizer terverifikasi yang ditampilkan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Paket Unggulan -->
    <section id="paket" class="border-y border-[#E7DDD0] bg-[#EFE7DC]/55 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C98A8B]">Kurasi Paket Terbaik</span>
                <h2 class="mt-1 font-display text-3xl font-bold text-[#43141F] sm:text-4xl">Pilihan Paket Pernikahan</h2>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredPackages as $pkg)
                    <div class="wedplan-card flex flex-col justify-between p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-[#F7EBEE] px-2.5 py-1 text-[11px] font-semibold text-[#5C1E2B]">
                                    {{ $pkg->kategori?->nama_kategori ?? 'Wedding Package' }}
                                </span>
                                <span class="text-xs text-[#766963]">
                                    <i data-lucide="users" class="inline h-3.5 w-3.5"></i> {{ $pkg->kapasitas_tamu }} tamu
                                </span>
                            </div>

                            <h3 class="mt-3 font-display text-2xl font-bold text-[#43141F]">{{ $pkg->nama_paket }}</h3>
                            <p class="mt-1 text-xs font-medium text-[#C98A8B]">{{ $pkg->tenant?->nama_perusahaan }}</p>
                            <p class="mt-3 text-sm text-[#5E524D] line-clamp-2">{{ $pkg->deskripsi }}</p>

                            <div class="mt-4 rounded-xl bg-[#FAF7F2] px-4 py-3 border border-[#EAE0D2]">
                                <div class="text-[11px] text-[#766963]">Mulai dari</div>
                                <div class="text-xl font-bold text-[#5C1E2B]">Rp {{ number_format((float) $pkg->harga, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <div class="mt-5">
                            @auth
                                @if(auth()->user()->isKlien())
                                    <a href="{{ route('klien.paket.show', $pkg) }}" class="wedplan-btn-primary w-full">Pesan Paket Ini</a>
                                @else
                                    <a href="{{ route('public.wo.show', $pkg->tenant->slug) }}" class="wedplan-btn-secondary w-full">Lihat Detail WO</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="wedplan-btn-primary w-full">Masuk untuk Memesan</a>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Keunggulan -->
    <section id="fitur" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['icon' => 'layers', 'title' => 'Multi-Tenant Aman', 'desc' => 'Setiap perusahaan WO memiliki ruang data terisolasi dalam satu platform terpadu.'],
                ['icon' => 'wallet', 'title' => 'Anggaran & Pengeluaran', 'desc' => 'Pantau pagu anggaran acara vs realisasi biaya vendor secara akurat.'],
                ['icon' => 'credit-card', 'title' => 'Pembayaran Bertahap', 'desc' => 'Kelola DP, termin bertahap, hingga pelunasan dengan verifikasi Admin WO.'],
                ['icon' => 'file-text', 'title' => 'Laporan & Ekspor PDF', 'desc' => 'Rekap klien, pemesanan, pendapatan, dan pengeluaran siap cetak PDF.'],
            ] as $item)
                <div class="wedplan-card p-6">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F7EBEE] text-[#5C1E2B]">
                        <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-bold text-[#43141F]">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm text-[#5E524D]">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
