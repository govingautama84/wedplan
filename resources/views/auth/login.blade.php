@extends('layouts.guest')

@section('title', 'Masuk — WedPlan')

@section('content')
    <div class="mx-auto grid max-w-5xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 sm:p-8 lg:col-span-7">
            <h1 class="font-display text-3xl font-bold text-[#43141F]">Masuk ke WedPlan</h1>
            <p class="mt-1 text-sm text-[#766963]">Kelola operasional Wedding Organizer atau pantau pesanan pernikahan Anda.</p>

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="login-email" class="mb-1.5 block text-xs font-semibold text-[#43141F]">Alamat Email</label>
                    <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autofocus class="wedplan-input" placeholder="nama@email.com">
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="login-password" class="text-xs font-semibold text-[#43141F]">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#5C1E2B] hover:underline">Lupa kata sandi?</a>
                    </div>
                    <input id="login-password" type="password" name="password" required class="wedplan-input" placeholder="••••••••">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-[#5E524D]">
                    <input type="checkbox" name="remember" class="rounded border-[#DDD0BE] text-[#5C1E2B]">
                    <span>Ingat sesi saya</span>
                </label>

                <button type="submit" class="wedplan-btn-primary w-full py-2.5">
                    <i data-lucide="log-in" class="h-4 w-4"></i>
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-[#EFE7DC] pt-4 text-xs">
                <a href="{{ route('register') }}" class="font-semibold text-[#5C1E2B] hover:underline">Daftar sebagai Klien</a>
                <a href="{{ route('register.wo') }}" class="font-semibold text-[#5C1E2B] hover:underline">Daftarkan Perusahaan WO</a>
            </div>
        </div>

        <div class="wedplan-card bg-[#FAF7F2] p-6 lg:col-span-5">
            <div class="flex items-center gap-2 text-sm font-bold text-[#43141F]">
                <i data-lucide="key-round" class="h-4 w-4 text-[#5C1E2B]"></i>
                <span>Akun Demo Pengujian (Klik untuk Isi)</span>
            </div>
            <p class="mt-1 text-xs text-[#766963]">Password default seluruh akun demo: <code class="rounded bg-[#EFE7DC] px-1.5 py-0.5 font-semibold text-[#5C1E2B]">WedPlan#2026</code></p>

            <div class="mt-4 space-y-2 text-xs">
                @foreach([
                    ['role' => 'Super Admin', 'email' => 'superadmin@wedplan.id', 'desc' => 'Pengelola Platform Global'],
                    ['role' => 'Admin WO A', 'email' => 'admin@sigerroyal.id', 'desc' => 'Siger Royal WO (Bandar Lampung)'],
                    ['role' => 'Pegawai WO A', 'email' => 'pegawai1@sigerroyal.id', 'desc' => 'Lead Event Coordinator WO A'],
                    ['role' => 'Admin WO B', 'email' => 'admin@krakataubliss.id', 'desc' => 'Krakatau Bliss WO (Bandar Lampung)'],
                    ['role' => 'Klien WO A', 'email' => 'klien1@example.com', 'desc' => 'Aldi & Citra'],
                ] as $acc)
                    <button type="button"
                        onclick="document.getElementById('login-email').value='{{ $acc['email'] }}'; document.getElementById('login-password').value='WedPlan#2026';"
                        class="flex w-full items-center justify-between rounded-xl border border-[#E5D1B3] bg-white px-3.5 py-2.5 text-left hover:border-[#5C1E2B] transition">
                        <div>
                            <div class="font-bold text-[#43141F]">{{ $acc['role'] }}</div>
                            <div class="text-[11px] text-[#766963]">{{ $acc['desc'] }}</div>
                        </div>
                        <span class="text-[11px] font-medium text-[#5C1E2B]">{{ $acc['email'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
@endsection
