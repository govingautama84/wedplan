@extends('layouts.app')

@section('title', 'Pengguna Platform — WedPlan')
@section('page_title', 'Manajemen Pengguna Platform')

@section('content')
    <div class="wedplan-card p-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="wedplan-input max-w-xs">
            <select name="role_id" class="wedplan-input max-w-[180px]">
                <option value="">Semua Role</option>
                @foreach($roles as $r)
                    <option value="{{ $r->id }}" @selected(request('role_id') == $r->id)>{{ $r->nama_role }}</option>
                @endforeach
            </select>
            <button type="submit" class="wedplan-btn-primary">Filter</button>
            <a href="{{ route('superadmin.users.index') }}" class="wedplan-btn-secondary">Reset</a>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Nama & Email</th>
                        <th class="py-3 pr-4">Role</th>
                        <th class="py-3 pr-4">Tenant WO</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-3 pr-4">
                                <div class="font-semibold text-[#43141F]">{{ $u->name }}</div>
                                <div class="text-xs text-[#766963]">{{ $u->email }}</div>
                            </td>
                            <td class="py-3 pr-4 text-xs font-medium">{{ $u->role?->nama_role }}</td>
                            <td class="py-3 pr-4 text-xs text-[#5E524D]">{{ $u->tenant?->nama_perusahaan ?? 'Platform Global' }}</td>
                            <td class="py-3 pr-4"><x-status-badge :status="$u->is_active ? 'aktif' : 'nonaktif'" /></td>
                            <td class="py-3 text-right">
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('superadmin.users.toggle', $u) }}">
                                        @csrf
                                        <button type="submit" class="wedplan-btn-secondary px-3 py-1.5 text-xs">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
@endsection
