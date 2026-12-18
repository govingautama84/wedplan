@extends('layouts.guest')

@section('title', 'Status Tenant — WedPlan')

@section('content')
    <div class="mx-auto max-w-xl px-4 py-16 sm:px-6">
        <div class="wedplan-card p-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F3E7D3] text-[#7A5320]">
                <i data-lucide="clock-4" class="h-7 w-7"></i>
            </div>
            <h1 class="mt-4 font-display text-3xl font-bold text-[#43141F]">
                @if($tenant->status_verifikasi === 'pending')
                    Tenant Menunggu Verifikasi
                @elseif($tenant->status_verifikasi === 'rejected')
                    Pendaftaran Tenant Ditolak
                @else
                    Tenant Sedang Dinonaktifkan
                @endif
            </h1>
            <p class="mt-2 text-sm text-[#5E524D]">
                Perusahaan <strong>{{ $tenant->nama_perusahaan }}</strong> saat ini berstatus
                <x-status-badge :status="$tenant->status_verifikasi" />
                dan {{ $tenant->is_active ? 'aktif' : 'belum aktif' }}.
            </p>
            @if($tenant->catatan_verifikasi)
                <div class="mt-4 rounded-xl border border-[#E5D1B3] bg-[#FAF7F2] p-3 text-xs text-[#43141F]">
                    Catatan Super Admin: {{ $tenant->catatan_verifikasi }}
                </div>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="wedplan-btn-secondary">Keluar Akun</button>
            </form>
        </div>
    </div>
@endsection
