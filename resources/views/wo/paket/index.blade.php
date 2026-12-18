@extends('layouts.app')

@section('title', 'Paket Pernikahan — WedPlan')
@section('page_title', 'Manajemen Paket Pernikahan & Kategori')
@section('page_subtitle', 'Kelola katalog paket pernikahan khusus perusahaan Anda')

@section('content')
    <!-- Kategori Bar -->
    <div class="wedplan-card mb-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-xl font-bold text-[#43141F]">Kategori Layanan Paket</h2>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($kategori as $kat)
                        <span class="inline-flex items-center gap-2 rounded-full border border-[#E5D1B3] bg-[#FAF7F2] px-3 py-1 text-xs font-semibold text-[#5C1E2B]">
                            {{ $kat->nama_kategori }}
                            <form method="POST" action="{{ route('wo.paket.kategori.destroy', $kat) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-[#8F2222] hover:opacity-75" title="Hapus Kategori">&times;</button>
                            </form>
                        </span>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('wo.paket.kategori.store') }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="nama_kategori" required class="wedplan-input max-w-xs" placeholder="Kategori baru (mis. Engagement)">
                <button type="submit" class="wedplan-btn-secondary whitespace-nowrap">+ Kategori</button>
            </form>
        </div>
    </div>

    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket..." class="wedplan-input max-w-xs">
                <select name="kategori_id" class="wedplan-input max-w-[180px]">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <button type="submit" class="wedplan-btn-secondary">Filter</button>
            </form>

            <button type="button" onclick="openModal('modal-add-paket')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Tambah Paket
            </button>
        </div>

        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse($paket as $pk)
                <div class="rounded-2xl border border-[#EAE0D2] bg-[#FAF7F2]/60 p-5 flex flex-col justify-between">
                    <div>
                        @if($pk->foto)
                            <img src="{{ asset('storage/' . $pk->foto) }}" class="mb-3 h-40 w-full rounded-xl object-cover border border-[#E5D1B3]">
                        @endif
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#F7EBEE] px-2.5 py-0.5 text-[11px] font-semibold text-[#5C1E2B]">{{ $pk->kategori?->nama_kategori }}</span>
                            <x-status-badge :status="$pk->status_tersedia ? 'aktif' : 'nonaktif'" />
                        </div>
                        <h3 class="mt-2 font-display text-2xl font-bold text-[#43141F]">{{ $pk->nama_paket }}</h3>
                        <p class="mt-1 text-xs text-[#766963]">Kapasitas {{ $pk->kapasitas_tamu }} tamu</p>
                        <p class="mt-2 text-xs text-[#5E524D] line-clamp-3">{{ $pk->deskripsi }}</p>
                        <div class="mt-3 text-lg font-bold text-[#5C1E2B]">Rp {{ number_format((float) $pk->harga, 0, ',', '.') }}</div>
                    </div>

                    <div class="mt-4 flex items-center gap-2 border-t border-[#EAE0D2] pt-3">
                        <button type="button" onclick="openModal('modal-edit-paket-{{ $pk->id }}')" class="wedplan-btn-secondary flex-1 text-xs">Edit</button>
                        <form method="POST" action="{{ route('wo.paket.destroy', $pk) }}" onsubmit="return confirm('Hapus atau nonaktifkan paket ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-xl border border-[#E6BDBD] bg-[#F6E4E4] px-3 py-2 text-xs font-semibold text-[#8F2222]">Hapus</button>
                        </form>
                    </div>
                </div>

                <div id="modal-edit-paket-{{ $pk->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
                    <div class="wedplan-card w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
                        <h3 class="font-display text-2xl font-bold text-[#43141F]">Edit Paket Pernikahan</h3>
                        <form method="POST" action="{{ route('wo.paket.update', $pk) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                            @csrf @method('PUT')
                            <select name="kategori_paket_id" required class="wedplan-input">
                                @foreach($kategori as $kat)
                                    <option value="{{ $kat->id }}" @selected($pk->kategori_paket_id == $kat->id)>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="nama_paket" value="{{ $pk->nama_paket }}" required class="wedplan-input">
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" name="harga" value="{{ (int) $pk->harga }}" required class="wedplan-input" placeholder="Harga">
                                <input type="number" name="kapasitas_tamu" value="{{ $pk->kapasitas_tamu }}" required class="wedplan-input" placeholder="Kapasitas Tamu">
                            </div>
                            <textarea name="deskripsi" rows="2" class="wedplan-input">{{ $pk->deskripsi }}</textarea>
                            <textarea name="fasilitas" rows="3" class="wedplan-input" placeholder="Satu fasilitas per baris">{{ $pk->fasilitas }}</textarea>
                            <input type="file" name="foto" class="text-xs">
                            <select name="status_tersedia" class="wedplan-input">
                                <option value="1" @selected($pk->status_tersedia)>Tersedia</option>
                                <option value="0" @selected(! $pk->status_tersedia)>Tidak Tersedia</option>
                            </select>
                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" onclick="closeModal('modal-edit-paket-{{ $pk->id }}')" class="wedplan-btn-secondary">Batal</button>
                                <button type="submit" class="wedplan-btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-6 text-center text-sm text-[#766963]">Belum ada paket pernikahan.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $paket->links() }}</div>
    </div>

    <div id="modal-add-paket" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-lg max-h-[90vh] overflow-y-auto p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tambah Paket Pernikahan</h3>
            <form method="POST" action="{{ route('wo.paket.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                @csrf
                <select name="kategori_paket_id" required class="wedplan-input">
                    <option value="">Pilih Kategori Paket</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="text" name="nama_paket" required class="wedplan-input" placeholder="Nama Paket">
                <div class="grid grid-cols-2 gap-3">
                    <input type="number" name="harga" required class="wedplan-input" placeholder="Harga (Rp)">
                    <input type="number" name="kapasitas_tamu" required class="wedplan-input" placeholder="Kapasitas Tamu">
                </div>
                <textarea name="deskripsi" rows="2" class="wedplan-input" placeholder="Deskripsi paket..."></textarea>
                <textarea name="fasilitas" rows="3" class="wedplan-input" placeholder="Daftar fasilitas (satu item per baris)"></textarea>
                <div>
                    <label class="block text-xs text-[#766963] mb-1">Foto Paket (opsional, maks 2MB)</label>
                    <input type="file" name="foto" class="text-xs">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-paket')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Paket</button>
                </div>
            </form>
        </div>
    </div>
@endsection
