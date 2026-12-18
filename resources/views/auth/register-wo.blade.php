@extends('layouts.guest')

@section('title', 'Daftarkan Perusahaan WO — WedPlan')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        <div class="wedplan-card p-6 sm:p-8">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F7EBEE] px-3 py-1 text-xs font-semibold text-[#5C1E2B]">
                <i data-lucide="map-pin" class="h-3.5 w-3.5"></i> Khusus Wilayah Kota Bandar Lampung
            </span>
            <h1 class="mt-3 font-display text-3xl font-bold text-[#43141F]">Pendaftaran Tenant Wedding Organizer</h1>
            <p class="mt-1 text-sm text-[#766963]">Daftarkan perusahaan WO Anda untuk mendapatkan workspace multi-tenant terisolasi.</p>

            <form method="POST" action="{{ route('register.wo.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nama Perusahaan WO</label>
                        <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" required class="wedplan-input" placeholder="Contoh: Lampung Ivory Wedding">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nama Pemilik</label>
                        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required class="wedplan-input">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Email Perusahaan</label>
                        <input type="email" name="email_perusahaan" value="{{ old('email_perusahaan') }}" required class="wedplan-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Nomor Telepon Perusahaan</label>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" required class="wedplan-input">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Kota Operasional</label>
                        <input type="text" name="kota" value="{{ old('kota', 'Kota Bandar Lampung') }}" required class="wedplan-input" readonly>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Email Akun Admin WO</label>
                        <input type="email" name="email_admin" value="{{ old('email_admin') }}" required class="wedplan-input">
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Alamat Lengkap di Bandar Lampung</label>
                    <textarea name="alamat" rows="2" required class="wedplan-input">{{ old('alamat') }}</textarea>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Deskripsi Singkat Layanan</label>
                    <textarea name="deskripsi" rows="2" class="wedplan-input">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Kata Sandi Admin</label>
                        <input type="password" name="password" required class="wedplan-input">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" required class="wedplan-input">
                    </div>
                </div>

                <button type="submit" class="wedplan-btn-primary w-full py-2.5">Ajukan Pendaftaran Tenant WO</button>
            </form>
        </div>
    </div>
@endsection
