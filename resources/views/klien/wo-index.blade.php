@extends('layouts.app')

@section('title', 'Direktori WO Bandar Lampung — WedPlan')
@section('page_title', 'Wedding Organizer Bandar Lampung')

@section('content')
    <div class="wedplan-card p-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama WO atau alamat di Bandar Lampung..." class="wedplan-input max-w-sm">
            <button type="submit" class="wedplan-btn-primary">Cari</button>
        </form>

        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($tenants as $wo)
                <div class="rounded-2xl border border-[#EAE0D2] bg-[#FAF7F2] p-5 flex flex-col justify-between">
                    <div>
                        <h3 class="font-display text-2xl font-bold text-[#43141F]">{{ $wo->nama_perusahaan }}</h3>
                        <p class="mt-1 text-xs text-[#766963]">{{ $wo->alamat }}, {{ $wo->kota }}</p>
                        <p class="mt-3 text-xs text-[#5E524D] line-clamp-3">{{ $wo->deskripsi }}</p>
                    </div>
                    <div class="mt-4 border-t border-[#EAE0D2] pt-3 flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#5C1E2B]">{{ $wo->paket_wo_count }} Paket</span>
                        <a href="{{ route('klien.wo.show', $wo->slug) }}" class="wedplan-btn-primary px-3 py-1.5 text-xs">Lihat Paket</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $tenants->links() }}</div>
    </div>
@endsection
