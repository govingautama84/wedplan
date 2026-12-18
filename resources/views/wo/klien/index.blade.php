@extends('layouts.app')

@section('title', 'Manajemen Klien — WedPlan')
@section('page_title', 'Manajemen Data Klien')
@section('page_subtitle', 'Daftar pasangan & pelanggan Wedding Organizer Anda')

@section('content')
    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, telepon..." class="wedplan-input max-w-xs">
                <select name="status" class="wedplan-input max-w-[150px]">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('status') === '1')>Aktif</option>
                    <option value="0" @selected(request('status') === '0')>Nonaktif</option>
                </select>
                <button type="submit" class="wedplan-btn-secondary">Filter</button>
            </form>

            <button type="button" onclick="openModal('modal-add-klien')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Tambah Klien
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Nama Klien</th>
                        <th class="py-3 pr-4">Kontak</th>
                        <th class="py-3 pr-4">Alamat</th>
                        <th class="py-3 pr-4">Pemesanan</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($klien as $k)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $k->nama }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D]">{{ $k->email }}<br>{{ $k->no_telepon }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D] max-w-xs truncate">{{ $k->alamat }}</td>
                            <td class="py-3 pr-4 text-xs font-semibold">{{ $k->pemesanan_count }} pesanan</td>
                            <td class="py-3 pr-4"><x-status-badge :status="$k->is_active ? 'aktif' : 'nonaktif'" /></td>
                            <td class="py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('wo.klien.show', $k) }}" class="wedplan-btn-secondary px-2.5 py-1.5 text-xs">Detail</a>
                                <button type="button" onclick="openModal('modal-edit-klien-{{ $k->id }}')" class="wedplan-btn-secondary px-2.5 py-1.5 text-xs">Edit</button>
                                <form method="POST" action="{{ route('wo.klien.destroy', $k) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan klien ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-[#E6BDBD] bg-[#F6E4E4] px-2.5 py-1.5 text-xs font-semibold text-[#8F2222]">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <div id="modal-edit-klien-{{ $k->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
                            <div class="wedplan-card w-full max-w-md p-6">
                                <h3 class="font-display text-2xl font-bold text-[#43141F]">Edit Klien</h3>
                                <form method="POST" action="{{ route('wo.klien.update', $k) }}" class="mt-4 space-y-3">
                                    @csrf @method('PUT')
                                    <input type="text" name="nama" value="{{ $k->nama }}" required class="wedplan-input">
                                    <input type="email" name="email" value="{{ $k->email }}" required class="wedplan-input">
                                    <input type="text" name="no_telepon" value="{{ $k->no_telepon }}" required class="wedplan-input">
                                    <textarea name="alamat" rows="2" class="wedplan-input">{{ $k->alamat }}</textarea>
                                    <textarea name="catatan" rows="2" class="wedplan-input" placeholder="Catatan">{{ $k->catatan }}</textarea>
                                    <select name="is_active" class="wedplan-input">
                                        <option value="1" @selected($k->is_active)>Aktif</option>
                                        <option value="0" @selected(! $k->is_active)>Nonaktif</option>
                                    </select>
                                    <div class="flex justify-end gap-2 pt-2">
                                        <button type="button" onclick="closeModal('modal-edit-klien-{{ $k->id }}')" class="wedplan-btn-secondary">Batal</button>
                                        <button type="submit" class="wedplan-btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-[#766963]">Belum ada klien terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $klien->links() }}</div>
    </div>

    <div id="modal-add-klien" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tambah Klien Baru</h3>
            <form method="POST" action="{{ route('wo.klien.store') }}" class="mt-4 space-y-3">
                @csrf
                <input type="text" name="nama" required class="wedplan-input" placeholder="Nama Klien / Pasangan">
                <input type="email" name="email" required class="wedplan-input" placeholder="Email">
                <input type="text" name="no_telepon" required class="wedplan-input" placeholder="No. Telepon / WA">
                <textarea name="alamat" rows="2" class="wedplan-input" placeholder="Alamat di Bandar Lampung"></textarea>
                <textarea name="catatan" rows="2" class="wedplan-input" placeholder="Catatan khusus"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-klien')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Klien</button>
                </div>
            </form>
        </div>
    </div>
@endsection
