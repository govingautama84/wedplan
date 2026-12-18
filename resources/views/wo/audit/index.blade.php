@extends('layouts.app')

@section('title', 'Aktivitas & Audit Log — WedPlan')
@section('page_title', 'Aktivitas Pegawai & Audit Log Tenant')

@section('content')
    <div class="wedplan-card p-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aksi atau tabel..." class="wedplan-input max-w-xs">
            <button type="submit" class="wedplan-btn-primary">Cari</button>
            <a href="{{ route('wo.audit.index') }}" class="wedplan-btn-secondary">Reset</a>
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EAE0D2] uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Waktu</th>
                        <th class="py-3 pr-4">Pengguna</th>
                        <th class="py-3 pr-4">Aksi</th>
                        <th class="py-3 pr-4">Tabel / ID</th>
                        <th class="py-3">Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @forelse($logs as $log)
                        <tr>
                            <td class="py-3 pr-4 whitespace-nowrap text-[#766963]">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="py-3 pr-4 font-semibold">{{ $log->user?->name ?? 'Trigger DB' }}</td>
                            <td class="py-3 pr-4"><span class="rounded bg-[#F7EBEE] px-2 py-0.5 font-semibold text-[#5C1E2B]">{{ $log->aksi }}</span></td>
                            <td class="py-3 pr-4">{{ $log->tabel_terkait }} #{{ $log->record_id }}</td>
                            <td class="py-3 max-w-md truncate text-[#5E524D]">{{ $log->data_baru }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-[#766963]">Belum ada catatan aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
@endsection
