<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — WedPlan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#2B2422] antialiased">
    @include('components.toast')

    @php
        $user = auth()->user();
        $roleKode = $user->role?->kode;
    @endphp

    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div id="wedplan-sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden no-print"></div>

        <!-- Sidebar -->
        <aside id="wedplan-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 shrink-0 -translate-x-full flex-col bg-[#43141F] text-[#FAF7F2] transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 no-print">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-5">
                <a href="{{ route('landing') }}">
                    <x-brand-logo :light="true" />
                </a>
                <button type="button" onclick="toggleSidebar()" class="rounded-lg p-1.5 text-[#E5D1B3] hover:bg-white/10 lg:hidden">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            @if($user->tenant)
                <div class="mx-4 mt-4 rounded-xl border border-[#E5D1B3]/25 bg-white/5 px-3.5 py-2.5">
                    <div class="text-[10px] uppercase tracking-wider text-[#E5D1B3]">Tenant Aktif</div>
                    <div class="truncate text-sm font-semibold text-white">{{ $user->tenant->nama_perusahaan }}</div>
                    <div class="text-[11px] text-[#E5D1B3]/80">{{ $user->tenant->kota }}</div>
                </div>
            @endif

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
                @if($roleKode === 'super_admin')
                    <x-nav-item route="superadmin.dashboard" icon="layout-dashboard" label="Dashboard Platform" />
                    <x-nav-item route="superadmin.tenants.index" icon="building-2" label="Manajemen Tenant WO" />
                    <x-nav-item route="superadmin.users.index" icon="users" label="Pengguna Platform" />
                    <x-nav-item route="superadmin.audit.index" icon="shield-check" label="Audit Log Sistem" />
                @elseif($roleKode === 'admin_wo')
                    <x-nav-item route="wo.dashboard" icon="layout-dashboard" label="Dashboard WO" />
                    <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#E5D1B3]/70">Operasional</div>
                    <x-nav-item route="wo.pemesanan.index" icon="calendar-heart" label="Pemesanan" />
                    <x-nav-item route="wo.acara.index" icon="sparkles" label="Acara & Rundown" />
                    <x-nav-item route="wo.klien.index" icon="heart-handshake" label="Data Klien" />
                    <x-nav-item route="wo.paket.index" icon="gift" label="Paket Pernikahan" />
                    <x-nav-item route="wo.vendor.index" icon="store" label="Mitra Vendor" />
                    <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#E5D1B3]/70">Keuangan & Tim</div>
                    <x-nav-item route="wo.pembayaran.index" icon="credit-card" label="Pembayaran" />
                    <x-nav-item route="wo.anggaran.index" icon="wallet" label="Anggaran & Pengeluaran" />
                    <x-nav-item route="wo.pegawai.index" icon="user-check" label="Pegawai WO" />
                    <x-nav-item route="wo.laporan.index" icon="file-bar-chart" label="Laporan & PDF" />
                    <div class="px-3 pt-4 pb-1 text-[10px] font-semibold uppercase tracking-widest text-[#E5D1B3]/70">Perusahaan</div>
                    <x-nav-item route="wo.profile.edit" icon="settings" label="Profil Perusahaan" />
                    <x-nav-item route="wo.audit.index" icon="activity" label="Aktivitas & Audit" />
                @elseif($roleKode === 'pegawai')
                    <x-nav-item route="pegawai.dashboard" icon="layout-dashboard" label="Dashboard Pegawai" />
                    <x-nav-item route="pegawai.tugas.index" icon="check-square" label="Tugas Saya" />
                    <x-nav-item route="pegawai.acara.index" icon="calendar-days" label="Jadwal Acara" />
                @elseif($roleKode === 'klien')
                    <x-nav-item route="klien.dashboard" icon="layout-dashboard" label="Beranda Klien" />
                    <x-nav-item route="klien.wo.index" icon="search" label="Cari WO Bandar Lampung" />
                    <x-nav-item route="klien.pemesanan.index" icon="calendar-heart" label="Pemesanan & Tagihan" />
                @endif
            </nav>

            <div class="border-t border-white/10 p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#E5D1B3]/25 bg-white/5 px-3 py-2 text-xs font-semibold text-[#FAF7F2] hover:bg-white/10 transition">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span>Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 flex items-center justify-between border-b border-[#E7DDD0] bg-white/90 px-4 py-3.5 backdrop-blur-md sm:px-6 no-print">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="rounded-lg border border-[#E2D4C0] p-2 text-[#5C1E2B] hover:bg-[#FAF7F2] lg:hidden">
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>
                    <div>
                        <h1 class="font-display text-xl font-bold text-[#43141F] sm:text-2xl">@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <p class="text-xs text-[#766963]">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden whitespace-nowrap rounded-full border border-[#E5D1B3] bg-[#FAF7F2] px-3 py-1 text-xs font-semibold text-[#5C1E2B] sm:inline-flex items-center gap-1.5">
                        <i data-lucide="shield" class="h-3.5 w-3.5 text-[#C98A8B]"></i>
                        {{ $user->role?->nama_role }}
                    </span>

                    <div class="flex items-center gap-2.5 rounded-xl border border-[#EAE0D2] bg-[#FAF7F2] px-3 py-1.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#5C1E2B] text-xs font-bold text-[#E5D1B3]">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="hidden text-left sm:block">
                            <div class="text-xs font-semibold text-[#2B2422]">{{ $user->name }}</div>
                            <div class="text-[11px] text-[#766963]">{{ $user->email }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
