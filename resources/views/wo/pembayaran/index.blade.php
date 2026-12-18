@extends('layouts.app')

@section('title', 'Manajemen Pembayaran — WedPlan')
@section('page_title', 'Manajemen Pembayaran & Verifikasi')
@section('page_subtitle', 'Verifikasi bukti transfer klien melalui Stored Procedure dan Database Transaction')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3 mb-6">
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Menunggu Verifikasi</div>
            <div class="mt-2 font-display text-3xl font-bold text-[#7A5320]">{{ $summary['menunggu_verifikasi'] }} Transaksi</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Total Pembayaran Terverifikasi</div>
            <div class="mt-2 text-2xl font-bold text-[#1E633D]">Rp {{ number_format($summary['total_terverifikasi'], 0, ',', '.') }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Pembayaran Ditolak</div>
            <div class="mt-2 font-display text-3xl font-bold text-[#8F2222]">{{ $summary['total_ditolak'] }} Transaksi</div>
        </div>
    </div>

    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode bayar, no. pesan, klien..." class="wedplan-input max-w-xs">
                <select name="status" class="wedplan-input max-w-[190px]">
                    <option value="">Semua Status</option>
                    @foreach(['Belum Dibayar', 'Menunggu Verifikasi', 'Sebagian Dibayar', 'Lunas', 'Ditolak'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="wedplan-btn-secondary">Filter</button>
            </form>

            <button type="button" onclick="openModal('modal-add-pembayaran')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Catat Tagihan / Bayar
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Kode</th>
                        <th class="py-3 pr-4">Pemesanan / Klien</th>
                        <th class="py-3 pr-4">Jenis & Metode</th>
                        <th class="py-3 pr-4">Nominal</th>
                        <th class="py-3 pr-4">Bukti</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($pembayaran as $pb)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $pb->kode_pembayaran }}</td>
                            <td class="py-3 pr-4 text-xs">
                                <a href="{{ route('wo.pemesanan.show', $pb->pemesanan_id) }}" class="font-semibold text-[#5C1E2B] hover:underline">{{ $pb->pemesanan?->nomor_pemesanan }}</a>
                                <div class="text-[#766963]">{{ $pb->pemesanan?->klien?->nama }}</div>
                            </td>
                            <td class="py-3 pr-4 text-xs">{{ $pb->jenis_pembayaran }}<br><span class="text-[#766963]">{{ $pb->metode_pembayaran }}</span></td>
                            <td class="py-3 pr-4 font-bold">Rp {{ number_format((float) $pb->jumlah, 0, ',', '.') }}</td>
                            <td class="py-3 pr-4 text-xs">
                                @if($pb->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $pb->bukti_pembayaran) }}" target="_blank" class="text-[#5C1E2B] underline">Lihat Bukti</a>
                                @else
                                    <span class="text-[#766963]">-</span>
                                @endif
                            </td>
                            <td class="py-3 pr-4"><x-status-badge :status="$pb->status_pembayaran" /></td>
                            <td class="py-3 text-right space-x-1.5 whitespace-nowrap">
                                @if(in_array($pb->status_pembayaran, ['Menunggu Verifikasi', 'Belum Dibayar']))
                                    <form method="POST" action="{{ route('wo.pembayaran.verify', $pb) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="keputusan" value="terverifikasi">
                                        <button type="submit" class="rounded-xl bg-[#1E633D] px-3 py-1.5 text-xs font-semibold text-white">Verifikasi</button>
                                    </form>
                                    <form method="POST" action="{{ route('wo.pembayaran.verify', $pb) }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="keputusan" value="ditolak">
                                        <button type="submit" class="rounded-xl border border-[#E6BDBD] bg-[#F6E4E4] px-3 py-1.5 text-xs font-semibold text-[#8F2222]">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-[#766963]">Oleh {{ $pb->verifier?->name ?? 'Admin' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 text-center text-[#766963]">Belum ada transaksi pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pembayaran->links() }}</div>
    </div>

    <div id="modal-add-pembayaran" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Catat Tagihan / Pembayaran</h3>
            <form method="POST" action="{{ route('wo.pembayaran.store') }}" class="mt-4 space-y-3">
                @csrf
                <select name="pemesanan_id" required class="wedplan-input">
                    <option value="">Pilih Pemesanan</option>
                    @foreach($pemesananList as $pm)
                        <option value="{{ $pm->id }}">{{ $pm->nomor_pemesanan }} — {{ $pm->klien?->nama }} (Sisa: Rp {{ number_format($pm->sisa_tagihan, 0, ',', '.') }})</option>
                    @endforeach
                </select>
                <select name="jenis_pembayaran" required class="wedplan-input">
                    <option value="DP">DP</option>
                    <option value="Pembayaran Bertahap">Pembayaran Bertahap</option>
                    <option value="Pelunasan">Pelunasan</option>
                </select>
                <input type="number" name="jumlah" min="1000" required class="wedplan-input" placeholder="Nominal (Rp)">
                <input type="date" name="tanggal_bayar" value="{{ now()->toDateString() }}" class="wedplan-input">
                <input type="text" name="metode_pembayaran" value="Transfer Bank BCA" required class="wedplan-input" placeholder="Metode Pembayaran">
                <select name="status_awal" required class="wedplan-input">
                    <option value="Belum Dibayar">Buat Tagihan (Belum Dibayar)</option>
                    <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                    <option value="Verifikasi Langsung">Catat & Verifikasi Langsung</option>
                </select>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-pembayaran')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
