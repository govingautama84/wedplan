@extends('layouts.app')

@section('title', 'Detail Tenant — WedPlan')
@section('page_title', $tenant->nama_perusahaan)
@section('page_subtitle', 'Verifikasi dan ringkasan statistik tenant tanpa memodifikasi transaksi operasional')

@section('content')
    <a href="{{ route('superadmin.tenants.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Daftar Tenant
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 lg:col-span-7 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Informasi Perusahaan</h2>
                <x-status-badge :status="$tenant->status_verifikasi" />
            </div>

            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-xs text-[#766963]">Pemilik</dt><dd class="font-semibold">{{ $tenant->nama_pemilik }}</dd></div>
                <div><dt class="text-xs text-[#766963]">Kota</dt><dd class="font-semibold">{{ $tenant->kota }}</dd></div>
                <div><dt class="text-xs text-[#766963]">Email</dt><dd class="font-semibold">{{ $tenant->email }}</dd></div>
                <div><dt class="text-xs text-[#766963]">Telepon</dt><dd class="font-semibold">{{ $tenant->no_telepon }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-[#766963]">Alamat</dt><dd>{{ $tenant->alamat }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-[#766963]">Deskripsi</dt><dd>{{ $tenant->deskripsi ?? '-' }}</dd></div>
            </dl>

            <div class="grid grid-cols-4 gap-3 border-t border-[#EFE7DC] pt-4 text-center">
                <div class="rounded-xl bg-[#FAF7F2] p-3"><div class="text-lg font-bold text-[#5C1E2B]">{{ $tenant->users_count }}</div><div class="text-[11px] text-[#766963]">Akun</div></div>
                <div class="rounded-xl bg-[#FAF7F2] p-3"><div class="text-lg font-bold text-[#5C1E2B]">{{ $tenant->klien_count }}</div><div class="text-[11px] text-[#766963]">Klien</div></div>
                <div class="rounded-xl bg-[#FAF7F2] p-3"><div class="text-lg font-bold text-[#5C1E2B]">{{ $tenant->paket_wo_count }}</div><div class="text-[11px] text-[#766963]">Paket</div></div>
                <div class="rounded-xl bg-[#FAF7F2] p-3"><div class="text-lg font-bold text-[#5C1E2B]">{{ $tenant->pemesanan_count }}</div><div class="text-[11px] text-[#766963]">Pesanan</div></div>
            </div>
        </div>

        <div class="wedplan-card p-6 lg:col-span-5 space-y-4">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Keputusan Verifikasi</h2>
            <form method="POST" action="{{ route('superadmin.tenants.verify', $tenant) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Keputusan</label>
                    <select name="keputusan" class="wedplan-input">
                        <option value="approved" @selected($tenant->status_verifikasi === 'approved')>Setujui & Aktifkan Tenant</option>
                        <option value="rejected" @selected($tenant->status_verifikasi === 'rejected')>Tolak Pendaftaran</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#43141F]">Catatan Verifikasi</label>
                    <textarea name="catatan_verifikasi" rows="3" class="wedplan-input" placeholder="Catatan hasil pemeriksaan domisili Bandar Lampung...">{{ old('catatan_verifikasi', $tenant->catatan_verifikasi) }}</textarea>
                </div>
                <button type="submit" class="wedplan-btn-primary w-full">Simpan Keputusan Verifikasi</button>
            </form>
        </div>
    </div>
@endsection
