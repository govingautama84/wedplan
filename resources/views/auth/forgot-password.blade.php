@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi — WedPlan')

@section('content')
    <div class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="wedplan-card p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#43141F]">Lupa Kata Sandi</h1>
            <p class="mt-1 text-sm text-[#766963]">Masukkan email akun WedPlan Anda untuk membuat tautan pengaturan ulang kata sandi.</p>

            @if(session('demo_reset_url'))
                <div class="mt-4 rounded-xl border border-[#E5D1B3] bg-[#FAF7F2] p-3 text-xs text-[#43141F]">
                    <div class="font-semibold">Tautan Reset (Mode Pengembangan Lokal):</div>
                    <a href="{{ session('demo_reset_url') }}" class="mt-1 block break-all font-medium text-[#5C1E2B] underline">{{ session('demo_reset_url') }}</a>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Email Terdaftar</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="wedplan-input">
                </div>
                <button type="submit" class="wedplan-btn-primary w-full py-2.5">Kirim Tautan Reset</button>
            </form>
        </div>
    </div>
@endsection
