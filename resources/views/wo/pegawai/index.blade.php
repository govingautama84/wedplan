@extends('layouts.app')

@section('title', 'Manajemen Pegawai — WedPlan')
@section('page_title', 'Manajemen Pegawai WO')
@section('page_subtitle', 'Kelola tim pelaksana acara untuk tenant Anda')

@section('content')
    <div class="wedplan-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, jabatan, email..." class="wedplan-input max-w-xs">
                <select name="status" class="wedplan-input max-w-[150px]">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(request('status') === '1')>Aktif</option>
                    <option value="0" @selected(request('status') === '0')>Nonaktif</option>
                </select>
                <button type="submit" class="wedplan-btn-secondary">Cari</button>
            </form>

            <button type="button" onclick="openModal('modal-add-pegawai')" class="wedplan-btn-primary">
                <i data-lucide="plus" class="h-4 w-4"></i> Tambah Pegawai
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Nama Pegawai</th>
                        <th class="py-3 pr-4">Jabatan</th>
                        <th class="py-3 pr-4">Kontak</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($pegawai as $p)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $p->nama }}</td>
                            <td class="py-3 pr-4 text-[#5E524D]">{{ $p->jabatan }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D]">{{ $p->email }}<br>{{ $p->no_telepon }}</td>
                            <td class="py-3 pr-4"><x-status-badge :status="$p->status_aktif ? 'aktif' : 'nonaktif'" /></td>
                            <td class="py-3 text-right space-x-2">
                                <button type="button" onclick="openModal('modal-edit-pegawai-{{ $p->id }}')" class="wedplan-btn-secondary px-3 py-1.5 text-xs">Edit</button>
                                <form method="POST" action="{{ route('wo.pegawai.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus atau nonaktifkan pegawai ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-[#E6BDBD] bg-[#F6E4E4] px-3 py-1.5 text-xs font-semibold text-[#8F2222]">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <div id="modal-edit-pegawai-{{ $p->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
                            <div class="wedplan-card w-full max-w-md p-6">
                                <h3 class="font-display text-2xl font-bold text-[#43141F]">Edit Pegawai</h3>
                                <form method="POST" action="{{ route('wo.pegawai.update', $p) }}" class="mt-4 space-y-3">
                                    @csrf @method('PUT')
                                    <input type="text" name="nama" value="{{ $p->nama }}" required class="wedplan-input" placeholder="Nama">
                                    <input type="text" name="jabatan" value="{{ $p->jabatan }}" required class="wedplan-input" placeholder="Jabatan">
                                    <input type="email" name="email" value="{{ $p->email }}" required class="wedplan-input" placeholder="Email">
                                    <input type="text" name="no_telepon" value="{{ $p->no_telepon }}" required class="wedplan-input" placeholder="No. Telepon">
                                    <select name="status_aktif" class="wedplan-input">
                                        <option value="1" @selected($p->status_aktif)>Aktif</option>
                                        <option value="0" @selected(! $p->status_aktif)>Nonaktif</option>
                                    </select>
                                    <div class="flex justify-end gap-2 pt-2">
                                        <button type="button" onclick="closeModal('modal-edit-pegawai-{{ $p->id }}')" class="wedplan-btn-secondary">Batal</button>
                                        <button type="submit" class="wedplan-btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-[#766963]">Belum ada pegawai terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pegawai->links() }}</div>
    </div>

    <div id="modal-add-pegawai" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
        <div class="wedplan-card w-full max-w-md p-6">
            <h3 class="font-display text-2xl font-bold text-[#43141F]">Tambah Pegawai Baru</h3>
            <form method="POST" action="{{ route('wo.pegawai.store') }}" class="mt-4 space-y-3">
                @csrf
                <input type="text" name="nama" required class="wedplan-input" placeholder="Nama Lengkap">
                <input type="text" name="jabatan" required class="wedplan-input" placeholder="Jabatan (mis. Event Coordinator)">
                <input type="email" name="email" required class="wedplan-input" placeholder="Email Login Pegawai">
                <input type="text" name="no_telepon" required class="wedplan-input" placeholder="No. Telepon / WA">
                <input type="password" name="password" required class="wedplan-input" placeholder="Kata Sandi Login (min. 8 karakter)">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-add-pegawai')" class="wedplan-btn-secondary">Batal</button>
                    <button type="submit" class="wedplan-btn-primary">Simpan Pegawai</button>
                </div>
            </form>
        </div>
    </div>
@endsection
