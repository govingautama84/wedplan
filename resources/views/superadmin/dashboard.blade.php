@extends('layouts.app')

@section('title', 'Dashboard Super Admin — WedPlan')
@section('page_title', 'Dashboard Platform WedPlan')
@section('page_subtitle', 'Ringkasan seluruh tenant Wedding Organizer Kota Bandar Lampung')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach([
            ['label' => 'Total Tenant', 'val' => $stats['total_tenant'], 'icon' => 'building-2', 'bg' => 'bg-[#F7EBEE] text-[#5C1E2B]'],
            ['label' => 'Tenant Aktif', 'val' => $stats['tenant_aktif'], 'icon' => 'badge-check', 'bg' => 'bg-[#E5F2EA] text-[#1E633D]'],
            ['label' => 'Menunggu Verifikasi', 'val' => $stats['tenant_pending'], 'icon' => 'clock', 'bg' => 'bg-[#F3E7D3] text-[#7A5320]'],
            ['label' => 'Total Pengguna', 'val' => $stats['total_users'], 'icon' => 'users', 'bg' => 'bg-[#E9EEF7] text-[#284B80]'],
            ['label' => 'Total Pemesanan', 'val' => $stats['total_pemesanan'], 'icon' => 'calendar-heart', 'bg' => 'bg-[#F4E6E6] text-[#5C1E2B]'],
        ] as $card)
            <div class="wedplan-card min-w-0 p-5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold leading-tight text-[#766963]">{{ $card['label'] }}</span>
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $card['bg'] }}">
                        <i data-lucide="{{ $card['icon'] }}" class="h-4 w-4"></i>
                    </div>
                </div>
                <div class="mt-3 font-display text-3xl font-bold text-[#43141F]">{{ $card['val'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card min-w-0 p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl font-bold text-[#43141F]">Pertumbuhan Tenant WO</h2>
                    <p class="text-xs text-[#766963]">Jumlah pendaftaran perusahaan Wedding Organizer per bulan</p>
                </div>
            </div>
            <div class="relative mt-4 h-64 w-full max-w-full overflow-hidden">
                <canvas id="tenantGrowthChart"></canvas>
            </div>
        </div>

        <div class="wedplan-card min-w-0 p-6 lg:col-span-5">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Aktivitas Terbaru</h2>
                <a href="{{ route('superadmin.audit.index') }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Lihat semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse($recentLogs as $log)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] px-3.5 py-2.5 text-xs">
                        <div>
                            <div class="font-semibold text-[#43141F]">{{ $log->aksi }}</div>
                            <div class="text-[#766963]">
                                {{ $log->tenant?->nama_perusahaan ?? 'Platform Global' }} • {{ $log->user?->name ?? 'Sistem' }}
                            </div>
                        </div>
                        <span class="shrink-0 text-[11px] text-[#766963]">{{ $log->created_at?->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-xs text-[#766963]">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="wedplan-card mt-6 p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Pendaftaran Perusahaan Terbaru</h2>
            <a href="{{ route('superadmin.tenants.index') }}" class="wedplan-btn-secondary text-xs">Kelola Tenant</a>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#EAE0D2] text-xs uppercase text-[#766963]">
                    <tr>
                        <th class="py-3 pr-4">Perusahaan WO</th>
                        <th class="py-3 pr-4">Pemilik</th>
                        <th class="py-3 pr-4">Kota</th>
                        <th class="py-3 pr-4">Verifikasi</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE7DC]">
                    @foreach($latestTenants as $t)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#43141F]">{{ $t->nama_perusahaan }}</td>
                            <td class="py-3 pr-4 text-[#5E524D]">{{ $t->nama_pemilik }}</td>
                            <td class="py-3 pr-4 text-[#5E524D]">{{ $t->kota }}</td>
                            <td class="py-3 pr-4"><x-status-badge :status="$t->status_verifikasi" /></td>
                            <td class="py-3 pr-4"><x-status-badge :status="$t->is_active ? 'aktif' : 'nonaktif'" /></td>
                            <td class="py-3 text-right">
                                <a href="{{ route('superadmin.tenants.show', $t) }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Detail &rarr;</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('tenantGrowthChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Tenant Terdaftar',
                        data: @json($chartValues),
                        backgroundColor: 'rgba(92, 30, 43, 0.85)',
                        borderColor: '#43141F',
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    });
</script>
@endpush
