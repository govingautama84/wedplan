@extends('layouts.app')

@section('title', 'Detail Pemesanan — WedPlan')
@section('page_title', 'Pemesanan ' . $pemesanan->nomor_pemesanan)
@section('page_subtitle', $pemesanan->tenant?->nama_perusahaan . ' • ' . $pemesanan->paket?->nama_paket)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <a href="{{ route('klien.pemesanan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Pemesanan Saya
        </a>
        <a href="{{ route('klien.pemesanan.invoice', $pemesanan->id) }}" class="wedplan-btn-secondary text-xs">
            <i data-lucide="file-down" class="h-4 w-4"></i> Unduh Invoice PDF
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 min-w-0 lg:col-span-7">
            <div class="wedplan-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-[#43141F]">Ringkasan Tagihan</h2>
                    <x-status-badge :status="$pemesanan->status_pemesanan" />
                </div>

                <div class="mt-4 grid grid-cols-1 gap-3 text-center text-xs sm:grid-cols-3">
                    <div class="rounded-xl bg-[#FAF7F2] p-3"><div class="text-[#766963]">Total Tagihan</div><div class="mt-1 text-base font-bold text-[#43141F]">Rp {{ number_format((float) $summary->total_biaya, 0, ',', '.') }}</div></div>
                    <div class="rounded-xl bg-[#E5F2EA] p-3"><div class="text-[#1E633D]">Terverifikasi</div><div class="mt-1 text-base font-bold text-[#1E633D]">Rp {{ number_format((float) $summary->total_bayar, 0, ',', '.') }}</div></div>
                    <div class="rounded-xl bg-[#F7EBEE] p-3"><div class="text-[#5C1E2B]">Sisa Tagihan</div><div class="mt-1 text-base font-bold text-[#5C1E2B]">Rp {{ number_format((float) $summary->sisa_tagihan, 0, ',', '.') }}</div></div>
                </div>

                <div class="mt-4 space-y-2 text-xs">
                    @forelse($pemesanan->pembayaran as $pb)
                        <div class="flex items-center justify-between rounded-xl border border-[#EFE7DC] p-3">
                            <div>
                                <div class="font-bold text-[#43141F]">{{ $pb->kode_pembayaran }} ({{ $pb->jenis_pembayaran }})</div>
                                <div class="text-[#766963]">Rp {{ number_format((float) $pb->jumlah, 0, ',', '.') }} • {{ $pb->tanggal_bayar?->format('d M Y') }}</div>
                                @if($pb->catatan_verifikasi)
                                    <div class="text-[11px] text-[#5E524D]">Catatan WO: {{ $pb->catatan_verifikasi }}</div>
                                @endif
                            </div>
                            <x-status-badge :status="$pb->status_pembayaran" />
                        </div>
                    @empty
                        <p class="text-[#766963]">Belum ada pembayaran yang dikirimkan.</p>
                    @endforelse
                </div>
            </div>

            @if($pemesanan->acara)
                <div class="wedplan-card p-6">
                    <h2 class="font-display text-2xl font-bold text-[#43141F]">Jadwal & Rundown Acara</h2>
                    <p class="text-xs text-[#766963] mt-1">{{ $pemesanan->acara->nama_acara }} • {{ $pemesanan->acara->tanggal_acara?->format('d M Y') }} • {{ $pemesanan->acara->lokasi }}</p>
                    <div class="mt-4 space-y-2.5 text-xs">
                        @foreach($pemesanan->acara->rundown as $rd)
                            <div class="flex items-center justify-between rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] px-3.5 py-2.5">
                                <div>
                                    <span class="font-bold text-[#5C1E2B]">{{ substr($rd->waktu_mulai, 0, 5) }}</span>
                                    <span class="ml-2 font-semibold text-[#43141F]">{{ $rd->nama_kegiatan }}</span>
                                </div>
                                <x-status-badge :status="$rd->progres" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6 lg:col-span-5">
            @if((float) $summary->sisa_tagihan > 0 && $pemesanan->status_pemesanan !== 'Dibatalkan')
                <div class="wedplan-card p-6">
                    <h2 class="font-display text-2xl font-bold text-[#43141F]">Unggah Bukti Pembayaran</h2>
                    <p class="mt-1 text-xs text-[#766963]">Pembayaran akan diverifikasi oleh Admin WO sebelum saldo tagihan berkurang.</p>
                    <form method="POST" action="{{ route('klien.pemesanan.pembayaran', $pemesanan->id) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                        @csrf
                        <select name="jenis_pembayaran" required class="wedplan-input">
                            <option value="DP">DP</option>
                            <option value="Pembayaran Bertahap">Pembayaran Bertahap</option>
                            <option value="Pelunasan">Pelunasan</option>
                        </select>
                        <input type="number" name="jumlah" min="10000" max="{{ (int) $summary->sisa_tagihan }}" value="{{ (int) $summary->sisa_tagihan }}" required class="wedplan-input" placeholder="Nominal Transfer (Rp)">
                        <input type="date" name="tanggal_bayar" value="{{ now()->toDateString() }}" required class="wedplan-input">
                        <input type="text" name="metode_pembayaran" value="Transfer Bank BCA" required class="wedplan-input" placeholder="Bank / Metode Transfer">
                        <div>
                            <label class="mb-1 block text-xs font-semibold">File Bukti Transfer (JPG/PNG/PDF, maks 2MB)</label>
                            <input type="file" name="bukti_pembayaran" required class="text-xs">
                        </div>
                        <button type="submit" class="wedplan-btn-primary w-full">Kirim Bukti Pembayaran</button>
                    </form>
                </div>
            @endif

            <div class="wedplan-card p-6">
                <h3 class="font-display text-xl font-bold text-[#43141F]">Riwayat Status Pemesanan</h3>
                <div class="mt-3 space-y-2.5 text-xs">
                    @foreach($pemesanan->riwayatStatus as $rw)
                        <div class="border-l-2 border-[#C98A8B] pl-3">
                            <div class="font-semibold text-[#43141F]">{{ $rw->status_baru }}</div>
                            <div class="text-[#766963]">{{ $rw->catatan }}</div>
                            <div class="text-[10px] text-[#766963]">{{ $rw->created_at?->format('d/m/Y H:i') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
