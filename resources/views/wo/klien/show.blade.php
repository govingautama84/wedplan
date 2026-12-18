@extends('layouts.app')

@section('title', 'Detail Klien — WedPlan')
@section('page_title', $klien->nama)
@section('page_subtitle', 'Profil klien dan riwayat pemesanan')

@section('content')
    <a href="{{ route('wo.klien.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Daftar Klien
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card p-6 lg:col-span-4 space-y-3 text-sm">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Informasi Klien</h2>
            <div><span class="text-xs text-[#766963]">Email</span><div class="font-semibold">{{ $klien->email }}</div></div>
            <div><span class="text-xs text-[#766963]">Telepon</span><div class="font-semibold">{{ $klien->no_telepon }}</div></div>
            <div><span class="text-xs text-[#766963]">Alamat</span><div>{{ $klien->alamat ?? '-' }}</div></div>
            <div><span class="text-xs text-[#766963]">Catatan</span><div>{{ $klien->catatan ?? '-' }}</div></div>
            <div><x-status-badge :status="$klien->is_active ? 'aktif' : 'nonaktif'" /></div>
        </div>

        <div class="wedplan-card p-6 lg:col-span-8">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Riwayat Pemesanan</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                        <tr>
                            <th class="py-2.5 pr-4">Nomor</th>
                            <th class="py-2.5 pr-4">Paket</th>
                            <th class="py-2.5 pr-4">Tanggal Acara</th>
                            <th class="py-2.5 pr-4">Total</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFE7DC]">
                        @forelse($klien->pemesanan as $pm)
                            <tr>
                                <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $pm->nomor_pemesanan }}</td>
                                <td class="py-3 pr-4">{{ $pm->paket?->nama_paket }}</td>
                                <td class="py-3 pr-4 text-xs">{{ $pm->tanggal_acara?->format('d M Y') }}</td>
                                <td class="py-3 pr-4 font-semibold">Rp {{ number_format((float) $pm->total_harga, 0, ',', '.') }}</td>
                                <td class="py-3 pr-4"><x-status-badge :status="$pm->status_pemesanan" /></td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('wo.pemesanan.show', $pm) }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-[#766963]">Belum ada riwayat pemesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
