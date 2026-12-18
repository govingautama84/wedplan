@extends('layouts.app')

@section('title', $paket->nama_paket . ' — WedPlan')
@section('page_title', $paket->nama_paket)
@section('page_subtitle', $paket->tenant?->nama_perusahaan . ' • ' . ($paket->kategori?->nama_kategori ?? 'Paket Pernikahan'))

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 lg:col-span-7 space-y-4">
            @if($paket->foto)
                <img src="{{ asset('storage/' . $paket->foto) }}" class="h-64 w-full rounded-xl object-cover border border-[#E5D1B3]">
            @endif
            <div class="text-2xl font-bold text-[#5C1E2B]">Rp {{ number_format((float) $paket->harga, 0, ',', '.') }}</div>
            <div class="text-xs text-[#766963]">Kapasitas Tamu: {{ $paket->kapasitas_tamu }} Orang</div>
            <p class="text-sm text-[#5E524D]">{{ $paket->deskripsi }}</p>

            @if($paket->fasilitas)
                <div class="border-t border-[#EFE7DC] pt-4">
                    <h3 class="font-display text-xl font-bold text-[#43141F]">Fasilitas Paket</h3>
                    <ul class="mt-2 space-y-1.5 text-sm text-[#5E524D]">
                        @foreach(explode("\n", $paket->fasilitas) as $line)
                            @if(trim($line))
                                <li class="flex items-center gap-2"><i data-lucide="check" class="h-4 w-4 text-[#5C1E2B]"></i> {{ trim($line) }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="wedplan-card p-6 lg:col-span-5">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Formulir Pemesanan</h2>
            <p class="mt-1 text-xs text-[#766963]">Isi informasi rencana acara pernikahan Anda.</p>

            <form method="POST" action="{{ route('klien.paket.pesan', $paket) }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="mb-1 block text-xs font-semibold">Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" required class="wedplan-input">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Lokasi / Gedung Acara</label>
                    <input type="text" name="lokasi_acara" required class="wedplan-input" placeholder="Contoh: Ballroom Novotel Bandar Lampung">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Perkiraan Jumlah Tamu</label>
                    <input type="number" name="jumlah_tamu" value="{{ $paket->kapasitas_tamu }}" min="10" required class="wedplan-input">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Alamat Domisili Anda</label>
                    <input type="text" name="alamat_klien" class="wedplan-input" placeholder="Alamat di Bandar Lampung">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold">Catatan / Tema Acara</label>
                    <textarea name="catatan" rows="3" class="wedplan-input" placeholder="Permintaan khusus..."></textarea>
                </div>
                <button type="submit" class="wedplan-btn-primary w-full py-2.5">Kirim Pemesanan</button>
            </form>
        </div>
    </div>
@endsection
