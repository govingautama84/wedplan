@extends('layouts.app')

@section('title', 'Manajemen Tenant WO — WedPlan')
@section('page_title', 'Manajemen Tenant Wedding Organizer')
@section('page_subtitle', 'Verifikasi pendaftaran dan kelola status aktif perusahaan WO Bandar Lampung')

@section('content')
    <div class="wedplan-card p-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama WO, pemilik, atau email..." class="wedplan-input max-w-xs">
            <select name="status" class="wedplan-input max-w-[180px]">
                <option value="">Semua Verifikasi</option>
                <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi</option>
                <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
            </select>
            <button type="submit" class="wedplan-btn-primary">Filter</button>
            <a href="{{ route('superadmin.tenants.index') }}" class="wedplan-btn-secondary">Reset</a>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Perusahaan WO</th>
                        <th class="py-3 pr-4">Kontak</th>
                        <th class="py-3 pr-4">Pengguna / Pesanan</th>
                        <th class="py-3 pr-4">Verifikasi</th>
                        <th class="py-3 pr-4">Aktif</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($tenants as $t)
                        <tr>
                            <td class="py-3.5 pr-4">
                                <div class="font-semibold text-[#43141F]">{{ $t->nama_perusahaan }}</div>
                                <div class="text-xs text-[#766963]">{{ $t->nama_pemilik }} • {{ $t->kota }}</div>
                            </td>
                            <td class="py-3.5 pr-4 text-xs text-[#5E524D]">
                                <div>{{ $t->email }}</div>
                                <div>{{ $t->no_telepon }}</div>
                            </td>
                            <td class="py-3.5 pr-4 text-xs text-[#5E524D]">
                                {{ $t->users_count }} akun • {{ $t->pemesanan_count }} pemesanan
                            </td>
                            <td class="py-3.5 pr-4"><x-status-badge :status="$t->status_verifikasi" /></td>
                            <td class="py-3.5 pr-4"><x-status-badge :status="$t->is_active ? 'aktif' : 'nonaktif'" /></td>
                            <td class="py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('superadmin.tenants.show', $t) }}" class="wedplan-btn-secondary px-3 py-1.5 text-xs">Detail</a>
                                    @if($t->status_verifikasi === 'approved')
                                        <form method="POST" action="{{ route('superadmin.tenants.toggle', $t) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="wedplan-btn-primary px-3 py-1.5 text-xs">
                                                {{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-[#766963]">Tidak ada tenant ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $tenants->links() }}</div>
    </div>
@endsection
