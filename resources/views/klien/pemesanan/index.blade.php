@extends('layouts.app')

@section('title', 'Pemesanan Saya — WedPlan')
@section('page_title', 'Riwayat Pemesanan & Tagihan')

@section('content')
    <div class="wedplan-card p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Nomor</th>
                        <th class="py-3 pr-4">Wedding Organizer</th>
                        <th class="py-3 pr-4">Paket</th>
                        <th class="py-3 pr-4">Tanggal Acara</th>
                        <th class="py-3 pr-4">Total</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($pemesanan as $pm)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F] whitespace-nowrap">{{ $pm->nomor_pemesanan }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $pm->tenant?->nama_perusahaan }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $pm->paket?->nama_paket }}</td>
                            <td class="py-3 pr-4 text-xs whitespace-nowrap">{{ $pm->tanggal_acara?->format('d M Y') }}</td>
                            <td class="py-3 pr-4 font-semibold text-[#5C1E2B] whitespace-nowrap">Rp {{ number_format((float) $pm->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3 pr-4 whitespace-nowrap"><x-status-badge :status="$pm->status_pemesanan" /></td>
                            <td class="py-3 text-right whitespace-nowrap">
                                <a href="{{ route('klien.pemesanan.show', $pm->id) }}" class="wedplan-btn-secondary px-3 py-1.5 text-xs whitespace-nowrap">Detail & Bayar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 text-center text-[#766963]">Belum ada pemesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pemesanan->links() }}</div>
    </div>
@endsection
