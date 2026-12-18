@extends('layouts.app')

@section('title', 'Manajemen Vendor — WedPlan')
@section('page_title', 'Manajemen Mitra Vendor')
@section('page_subtitle', 'Dekorasi, Catering, Fotografi, MUA, Entertainment, dan Venue')

@section('content')
    <div class="wedplan-card mb-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-xl font-bold text-[#43141F]">Kategori Vendor</h2>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($kategori as $kat)
                        <span class="inline-flex items-center gap-2 rounded-full border border-[#E5D1B3] bg-[#FAF7F2] px-3 py-1 text-xs font-semibold text-[#5C1E2B]">
                            {{ $kat->nama_kategori }}
                            <form method="POST" action="{{ route('wo.vendor.kategori.destroy', $kat) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-[#8F2222]">&times;</button>
                            </form>
                        </span>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('wo.vendor.kategori.store') }}" class="flex items-center gap-2">
                @csrf
                <input type="text" name="nama_kategori" required class="wedplan-input max-w-xs" placeholder="Kategori vendor baru">
                <button type="submit" class="wedplan-btn-secondary whitespace-nowrap">+ Kategori</button>
            </form>
        </div>
    </div>

    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kontak vendor..." class="wedplan-input max-w-xs">
                <select name="kategori_id" class="wedplan-input max-w-[170px]">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" @selected(request('kategori_id') == $kat->id)>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <button type="submit" class="wedplan-btn-secondary">Filter</button>
            </form>

            <button type="button" onclick="openModal('modal-add-vendor')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Tambah Vendor
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Vendor</th>
                        <th class="py-3 pr-4">Kategori</th>
                        <th class="py-3 pr-4">Kontak & Alamat</th>
                        <th class="py-3 pr-4">Tarif Dasar</th>
                        <th class="py-3 pr-4">Kerja Sama</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($vendors as $v)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $v->nama_vendor }}</td>
                            <td class="py-3 pr-4 text-xs">{{ $v->kategori?->nama_kategori }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D]">{{ $v->kontak }}<br>{{ $v->alamat }}</td>
                            <td class="py-3 pr-4 font-semibold">Rp {{ number_format((float) $v->tarif, 0, ',', '.') }}</td>
                            <td class="py-3 pr-4"><x-status-badge :status="$v->status_kerjasama" /></td>
                            <td class="py-3 text-right space-x-1.5 whitespace-nowrap">
                                <button type="button" onclick="openModal('modal-edit-vendor-{{ $v->id }}')" class="wedplan-btn-secondary px-3 py-1.5 text-xs">Edit</button>
                                <form method="POST" action="{{ route('wo.vendor.destroy', $v) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan vendor ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-[#E6BDBD] bg-[#F6E4E4] px-3 py-1.5 text-xs font-semibold text-[#8F2222]">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <div id="modal-edit-vendor-{{ $v->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
                            <div class="wedplan-card w-full max-w-md p-6">
                                <h3 class="font-display text-2xl font-bold text-[#43141F]">Edit Vendor</h3>
                                <form method="POST" action="{{ route('wo.vendor.update', $v) }}" class="mt-4 space-y-3">
                                    @csrf @method('PUT')
                                    <select name="kategori_vendor_id" required class="wedplan-input">
                                        @foreach($kategori as $kat)
                                            <option value="{{ $kat->id }}" @selected($v->kategori_vendor_id == $kat->id)>{{ $kat->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="nama_vendor" value="{{ $v->nama_vendor }}" required class="wedplan-input">
                                    <input type="text" name="kontak" value="{{ $v->kontak }}" required class="wedplan-input">
                                    <input type="number" name="tarif" value="{{ (int) $v->tarif }}" required class="wedplan-input">
                                    <textarea name="alamat" rows="2" class="wedplan-input">{{ $v->alamat }}</textarea>
                                    <select name="status_kerjasama" class="wedplan-input">
                                        <option value="aktif" @selected($v->status_kerjasama === 'aktif')>Aktif</option>
                                        <option value="nonaktif" @selected($v->status_kerjasama === 'nonaktif')>Nonaktif</option>
                                    </select>
                                    <div class="flex justify-end gap-2 pt-2">
                                        <button type="button" onclick="closeModal('modal-edit-vendor-{{ $v->id }}')" class="wedplan-btn-secondary">Batal</button>
                                        <button type="submit" class="wedplan-btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-[#766963]">Belum ada mitra vendor.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $vendors->links() }}</div>
    </div>

    <div id="modal-add-vendor" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tambah Mitra Vendor</h3>
            <form method="POST" action="{{ route('wo.vendor.store') }}" class="mt-4 space-y-3">
                @csrf
                <select name="kategori_vendor_id" required class="wedplan-input">
                    <option value="">Pilih Kategori Vendor</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="text" name="nama_vendor" required class="wedplan-input" placeholder="Nama Vendor">
                <input type="text" name="kontak" required class="wedplan-input" placeholder="Nomor Kontak / WhatsApp">
                <input type="number" name="tarif" required class="wedplan-input" placeholder="Tarif / Estimasi Harga (Rp)">
                <textarea name="alamat" rows="2" class="wedplan-input" placeholder="Alamat di Bandar Lampung"></textarea>
                <textarea name="deskripsi" rows="2" class="wedplan-input" placeholder="Catatan layanan"></textarea>
                <input type="hidden" name="status_kerjasama" value="aktif">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-vendor')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Vendor</button>
                </div>
            </form>
        </div>
    </div>
@endsection
