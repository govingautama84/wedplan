@extends('layouts.app')

@section('title', 'Detail Pemesanan — WedPlan')
@section('page_title', 'Pemesanan ' . $pemesanan->nomor_pemesanan)
@section('page_subtitle', 'Rincian paket, vendor tambahan, tagihan, dan riwayat status')

@section('content')
    <a href="{{ route('wo.pemesanan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C1E2B] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali ke Pemesanan
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 min-w-0 lg:col-span-8">
            <div class="wedplan-card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EFE7DC] pb-4">
                    <div>
                        <div class="text-xs text-[#766963]">Klien: <strong>{{ $pemesanan->klien?->nama }}</strong></div>
                        <h2 class="font-display text-2xl font-bold text-[#43141F]">{{ $pemesanan->paket?->nama_paket }}</h2>
                    </div>
                    <x-status-badge :status="$pemesanan->status_pemesanan" />
                </div>

                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs text-[#766963]">Tanggal Acara</dt><dd class="font-semibold">{{ $pemesanan->tanggal_acara?->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-[#766963]">Jumlah Tamu</dt><dd class="font-semibold">{{ $pemesanan->jumlah_tamu }} Orang</dd></div>
                    <div><dt class="text-xs text-[#766963]">Lokasi</dt><dd class="font-semibold">{{ $pemesanan->lokasi_acara }}</dd></div>
                </dl>

                @if($pemesanan->catatan)
                    <p class="mt-3 rounded-xl bg-[#FAF7F2] p-3 text-xs text-[#5E524D]">Catatan: {{ $pemesanan->catatan }}</p>
                @endif
            </div>

            <!-- Rincian Item & Tambah Vendor -->
            <div class="wedplan-card p-6">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-2xl font-bold text-[#43141F]">Rincian Item & Vendor</h3>
                    <button type="button" onclick="openModal('modal-add-item')" class="wedplan-btn-secondary text-xs">+ Tambah Vendor/Item</button>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                            <tr>
                                <th class="py-2 pr-4">Item</th>
                                <th class="py-2 pr-4">Tipe</th>
                                <th class="py-2 pr-4">Qty</th>
                                <th class="py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFE7DC]">
                            @foreach($pemesanan->details as $d)
                                <tr>
                                    <td class="py-2.5 pr-4 font-medium">{{ $d->nama_item }}</td>
                                    <td class="py-2.5 pr-4 text-xs uppercase text-[#766963]">{{ $d->tipe_item }}</td>
                                    <td class="py-2.5 pr-4">{{ $d->qty }}</td>
                                    <td class="py-2.5 text-right font-semibold whitespace-nowrap">Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pembayaran -->
            <div class="wedplan-card p-6">
                <h3 class="font-display text-2xl font-bold text-[#43141F]">Riwayat Pembayaran</h3>
                <div class="mt-3 grid grid-cols-1 gap-3 text-center text-xs sm:grid-cols-3">
                    <div class="rounded-xl bg-[#FAF7F2] p-3"><div class="text-[#766963]">Total Biaya</div><div class="mt-1 text-base font-bold text-[#43141F]">Rp {{ number_format((float) $summary->total_biaya, 0, ',', '.') }}</div></div>
                    <div class="rounded-xl bg-[#E5F2EA] p-3"><div class="text-[#1E633D]">Terverifikasi</div><div class="mt-1 text-base font-bold text-[#1E633D]">Rp {{ number_format((float) $summary->total_bayar, 0, ',', '.') }}</div></div>
                    <div class="rounded-xl bg-[#F7EBEE] p-3"><div class="text-[#5C1E2B]">Sisa Tagihan</div><div class="mt-1 text-base font-bold text-[#5C1E2B]">Rp {{ number_format((float) $summary->sisa_tagihan, 0, ',', '.') }}</div></div>
                </div>

                <div class="mt-4 space-y-2.5">
                    @forelse($pemesanan->pembayaran as $pb)
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#EFE7DC] p-3 text-xs">
                            <div>
                                <div class="font-bold text-[#43141F]">{{ $pb->kode_pembayaran }} ({{ $pb->jenis_pembayaran }})</div>
                                <div class="text-[#766963]">Rp {{ number_format((float) $pb->jumlah, 0, ',', '.') }} • {{ $pb->metode_pembayaran }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-status-badge :status="$pb->status_pembayaran" />
                                @if($pb->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $pb->bukti_pembayaran) }}" target="_blank" class="text-[#5C1E2B] underline">Bukti</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#766963]">Belum ada catatan pembayaran.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar Aksi Status, Dokumen & Riwayat -->
        <div class="space-y-6 lg:col-span-4">
            <div class="wedplan-card p-6">
                <h3 class="font-display text-xl font-bold text-[#43141F]">Perbarui Status Pemesanan</h3>
                <form method="POST" action="{{ route('wo.pemesanan.status', $pemesanan) }}" class="mt-3 space-y-3">
                    @csrf
                    <select name="status_pemesanan" class="wedplan-input">
                        @foreach(['Menunggu Konfirmasi', 'Dikonfirmasi', 'Menunggu Pembayaran', 'Dalam Persiapan', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected($pemesanan->status_pemesanan === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="catatan" class="wedplan-input" placeholder="Catatan perubahan status...">
                    <button type="submit" class="wedplan-btn-primary w-full">Simpan Status</button>
                </form>
            </div>

            <div class="wedplan-card p-6">
                <h3 class="font-display text-xl font-bold text-[#43141F]">Dokumen Pemesanan</h3>
                <form method="POST" action="{{ route('wo.pemesanan.dokumen.store', $pemesanan) }}" enctype="multipart/form-data" class="mt-3 space-y-2.5">
                    @csrf
                    <input type="text" name="nama_dokumen" required class="wedplan-input" placeholder="Nama Dokumen">
                    <input type="text" name="jenis_dokumen" value="Kontrak" required class="wedplan-input" placeholder="Jenis (Kontrak/MoU)">
                    <input type="file" name="file" required class="text-xs">
                    <button type="submit" class="wedplan-btn-secondary w-full text-xs">Unggah Dokumen</button>
                </form>
                <div class="mt-3 space-y-1.5 text-xs">
                    @foreach($pemesanan->dokumen as $dok)
                        <a href="{{ asset('storage/' . $dok->path_file) }}" target="_blank" class="flex items-center justify-between rounded-lg bg-[#FAF7F2] px-3 py-2 text-[#5C1E2B] hover:underline">
                            <span>{{ $dok->nama_dokumen }}</span>
                            <i data-lucide="download" class="h-3.5 w-3.5"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="wedplan-card p-6">
                <h3 class="font-display text-xl font-bold text-[#43141F]">Riwayat Status (Trigger DB)</h3>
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

    <div id="modal-add-item" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tambah Item / Vendor</h3>
            <form method="POST" action="{{ route('wo.pemesanan.items.store', $pemesanan) }}" class="mt-4 space-y-3">
                @csrf
                <select name="tipe_item" class="wedplan-input">
                    <option value="vendor">Vendor Tambahan</option>
                    <option value="tambahan">Layanan Tambahan</option>
                </select>
                <select name="vendor_id" class="wedplan-input">
                    <option value="">-- Pilih Vendor (Opsional) --</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}">{{ $v->nama_vendor }} (Rp {{ number_format((float) $v->tarif, 0, ',', '.') }})</option>
                    @endforeach
                </select>
                <input type="text" name="nama_item" required class="wedplan-input" placeholder="Nama Item / Tambahan">
                <div class="grid grid-cols-2 gap-3">
                    <input type="number" name="qty" value="1" min="1" required class="wedplan-input" placeholder="Qty">
                    <input type="number" name="harga_satuan" required class="wedplan-input" placeholder="Harga Satuan">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-item')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
