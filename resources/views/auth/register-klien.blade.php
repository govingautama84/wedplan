@extends('layouts.guest')

@section('title', 'Daftar Klien — WedPlan')

@section('content')
    <div class="mx-auto max-w-lg px-4 py-12 sm:px-6">
        <div class="wedplan-card p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#43141F]">Registrasi Akun Klien</h1>
            <p class="mt-1 text-sm text-[#766963]">Buat akun untuk memesan paket pernikahan dari Wedding Organizer di Bandar Lampung.</p>

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nama Lengkap / Pasangan</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="wedplan-input" placeholder="Contoh: Andi & Rina">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="wedplan-input" placeholder="andi@email.com">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" required class="wedplan-input" placeholder="0812xxxxxxxx">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Kata Sandi</label>
                        <input type="password" name="password" required class="wedplan-input" placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Konfirmasi Sandi</label>
                        <input type="password" name="password_confirmation" required class="wedplan-input">
                    </div>
                </div>

                <button type="submit" class="wedplan-btn-primary w-full py-2.5">Daftar Sebagai Klien</button>
            </form>

            <p class="mt-5 text-center text-xs text-[#766963]">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#5C1E2B] hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection
