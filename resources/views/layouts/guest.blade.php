<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WedPlan — Wedding Organizer Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#2B2422] antialiased flex flex-col">
    @include('components.toast')

    <header class="sticky top-0 z-30 border-b border-[#E7DDD0] bg-[#FAF7F2]/95 backdrop-blur-md no-print">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}">
                <x-brand-logo />
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-[#544843] md:flex">
                <a href="{{ route('landing') }}#direktori" class="hover:text-[#5C1E2B] transition">Direktori WO</a>
                <a href="{{ route('landing') }}#paket" class="hover:text-[#5C1E2B] transition">Paket Pernikahan</a>
                <a href="{{ route('landing') }}#fitur" class="hover:text-[#5C1E2B] transition">Keunggulan Platform</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="wedplan-btn-primary">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="wedplan-btn-secondary whitespace-nowrap">Masuk</a>
                    <a href="{{ route('register') }}" class="wedplan-btn-primary hidden whitespace-nowrap sm:inline-flex">Daftar Klien</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-[#E7DDD0] bg-[#EFE7DC]/70 py-10 text-sm text-[#6B5D57] no-print">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <div>
                <x-brand-logo />
                <p class="mt-2 max-w-md text-xs text-[#766963]">
                    Platform Manajemen Wedding Organizer Multi-Tenant Terintegrasi untuk Kota Bandar Lampung, Provinsi Lampung.
                </p>
            </div>
            <div class="flex flex-wrap gap-4 text-xs font-medium">
                <a href="{{ route('register.wo') }}" class="text-[#5C1E2B] hover:underline">Daftarkan Perusahaan WO</a>
                <a href="{{ route('register') }}" class="text-[#5C1E2B] hover:underline">Daftar Sebagai Klien</a>
                <a href="{{ route('login') }}" class="text-[#5C1E2B] hover:underline">Masuk Akun</a>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
