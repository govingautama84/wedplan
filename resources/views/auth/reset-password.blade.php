@extends('layouts.guest')

@section('title', 'Reset Kata Sandi — WedPlan')

@section('content')
    <div class="mx-auto max-w-md px-4 py-14 sm:px-6">
        <div class="wedplan-card p-6 sm:p-8">
            <h1 class="font-display text-3xl font-bold text-[#43141F]">Atur Ulang Kata Sandi</h1>
            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="wedplan-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Kata Sandi Baru</label>
                    <input type="password" name="password" required class="wedplan-input">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="wedplan-input">
                </div>
                <button type="submit" class="wedplan-btn-primary w-full py-2.5">Simpan Kata Sandi Baru</button>
            </form>
        </div>
    </div>
@endsection
