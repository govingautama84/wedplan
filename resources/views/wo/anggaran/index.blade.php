@extends('layouts.app')

@section('title', 'Manajemen Anggaran & Pengeluaran — WedPlan')
@section('page_title', 'Anggaran Acara & Pengeluaran')
@section('page_subtitle', 'Kontrol pagu biaya acara vs realisasi pengeluaran (vw_rekap_acara)')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3 mb-6">
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Total Pagu Anggaran</div>
            <div class="mt-2 text-2xl font-bold text-[#43141F]">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Total Realisasi Pengeluaran</div>
            <div class="mt-2 text-2xl font-bold text-[#8F2222]">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Sisa Anggaran Keseluruhan</div>
            <div class="mt-2 text-2xl font-bold text-[#1E633D]">Rp {{ number_format($totalAnggaran - $totalPengeluaran, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12 mb-6">
        <div class="wedplan-card min-w-0 p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Anggaran Per Acara</h2>
                <button type="button" onclick="openModal('modal-add-anggaran')" class="wedplan-btn-secondary text-xs">+ Atur Anggaran</button>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[#EAE0D2] uppercase text-[#766963]">
                        <tr>
                            <th class="py-2.5 pr-3">Acara</th>
                            <th class="py-2.5 pr-3">Pagu</th>
                            <th class="py-2.5 pr-3">Pengeluaran</th>
                            <th class="py-2.5">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFE7DC]">
                        @foreach($rekapAcara as $r)
                            <tr>
                                <td class="py-2.5 pr-3 font-semibold text-[#43141F]">{{ $r->nama_acara }}</td>
                                <td class="py-2.5 pr-3">Rp {{ number_format((float) $r->pagu_anggaran, 0, ',', '.') }}</td>
                                <td class="py-2.5 pr-3 text-[#8F2222]">Rp {{ number_format((float) $r->total_pengeluaran, 0, ',', '.') }}</td>
                                <td class="py-2.5 font-bold text-[#1E633D]">Rp {{ number_format((float) $r->sisa_anggaran, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="wedplan-card min-w-0 p-6 lg:col-span-5">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Kategori Pengeluaran</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach($kategori as $kat)
                    <span class="rounded-full border border-[#E5D1B3] bg-[#FAF7F2] px-3 py-1 text-xs font-semibold text-[#5C1E2B]">{{ $kat->nama_kategori }}</span>
                @endforeach
            </div>
            <form method="POST" action="{{ route('wo.anggaran.kategori.store') }}" class="mt-4 flex gap-2">
                @csrf
                <input type="text" name="nama_kategori" required class="wedplan-input" placeholder="Kategori pengeluaran baru">
                <button type="submit" class="wedplan-btn-secondary whitespace-nowrap">+ Tambah</button>
            </form>
        </div>
    </div>

    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Catatan Pengeluaran Operasional</h2>
            <button type="button" onclick="openModal('modal-add-pengeluaran')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Catat Pengeluaran
            </button>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Tanggal</th>
                        <th class="py-3 pr-4">Acara</th>
                        <th class="py-3 pr-4">Kategori & Vendor</th>
                        <th class="py-3 pr-4">Deskripsi</th>
                        <th class="py-3 pr-4">Jumlah</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($pengeluaran as $pg)
                        <tr>
                            <td class="py-3 pr-4 text-xs">{{ $pg->tanggal_pengeluaran?->format('d M Y') }}</td>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $pg->anggaran?->acara?->nama_acara }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $pg->kategori?->nama_kategori }}<br><span class="text-[#766963]">{{ $pg->vendor?->nama_vendor ?? 'Internal' }}</span></td>
                            <td class="py-3 pr-4 text-xs">{{ $pg->deskripsi }}</td>
                            <td class="py-3 pr-4 font-bold text-[#8F2222]">Rp {{ number_format((float) $pg->jumlah, 0, ',', '.') }}</td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('wo.anggaran.pengeluaran.destroy', $pg) }}" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-[#8F2222] hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-[#766963]">Belum ada pengeluaran tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pengeluaran->links() }}</div>
    </div>

    <div id="modal-add-anggaran" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tetapkan Pagu Anggaran Acara</h3>
            <form method="POST" action="{{ route('wo.anggaran.store') }}" class="mt-4 space-y-3">
                @csrf
                <select name="acara_id" required class="wedplan-input">
                    <option value="">Pilih Acara</option>
                    @foreach($anggaranList as $ag)
                        <option value="{{ $ag->acara_id }}">{{ $ag->acara?->nama_acara }} (Update Pagu)</option>
                    @endforeach
                    @foreach($acaraTanpaAnggaran as $ac)
                        <option value="{{ $ac->id }}">{{ $ac->nama_acara }} (Baru)</option>
                    @endforeach
                </select>
                <input type="number" name="total_anggaran" required class="wedplan-input" placeholder="Total Pagu Anggaran (Rp)">
                <textarea name="catatan" rows="2" class="wedplan-input" placeholder="Catatan anggaran"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-anggaran')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-add-pengeluaran" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Catat Pengeluaran</h3>
            <form method="POST" action="{{ route('wo.anggaran.pengeluaran.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <select name="anggaran_id" required class="wedplan-input">
                    <option value="">Pilih Anggaran Acara</option>
                    @foreach($anggaranList as $ag)
                        <option value="{{ $ag->id }}">{{ $ag->acara?->nama_acara }}</option>
                    @endforeach
                </select>
                <select name="kategori_pengeluaran_id" required class="wedplan-input">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="vendor_id" class="wedplan-input">
                    <option value="">-- Vendor Terkait (Opsional) --</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}">{{ $v->nama_vendor }}</option>
                    @endforeach
                </select>
                <input type="text" name="deskripsi" required class="wedplan-input" placeholder="Keterangan Pengeluaran">
                <div class="grid grid-cols-2 gap-3">
                    <input type="number" name="jumlah" min="1000" required class="wedplan-input" placeholder="Jumlah (Rp)">
                    <input type="date" name="tanggal_pengeluaran" value="{{ now()->toDateString() }}" required class="wedplan-input">
                </div>
                <input type="file" name="bukti_pengeluaran" class="text-xs">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-pengeluaran')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection
