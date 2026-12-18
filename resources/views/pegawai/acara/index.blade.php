@extends('layouts.app')

@section('title', 'Jadwal Acara Pegawai — WedPlan')
@section('page_title', 'Jadwal Acara Ditugaskan')

@section('content')
    <div class="wedplan-card p-6">
        <div class="grid gap-4 md:grid-cols-2">
            @forelse($acara as $ac)
                <a href="{{ route('pegawai.acara.show', $ac) }}" class="rounded-2xl border border-[#EAE0D2] bg-[#FAF7F2] p-5 hover:border-[#5C1E2B] transition">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display text-2xl font-bold text-[#43141F]">{{ $ac->nama_acara }}</h3>
                        <x-status-badge :status="$ac->status_acara" />
                    </div>
                    <div class="mt-2 text-xs text-[#5E524D]">
                        <div>Klien: {{ $ac->pemesanan?->klien?->nama }}</div>
                        <div>Tanggal: {{ $ac->tanggal_acara?->format('d M Y') }} • {{ $ac->lokasi }}</div>
                    </div>
                </a>
            @empty
                <p class="text-sm text-[#766963]">Belum ada acara yang ditugaskan kepada Anda.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $acara->links() }}</div>
    </div>
@endsection
