@extends('layouts.app')

@section('title', 'Dashboard Admin WO — WedPlan')
@section('page_title', 'Dashboard ' . $tenant->nama_perusahaan)
@section('page_subtitle', 'Statistik operasional, jadwal acara, dan kinerja keuangan tenant Anda')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Klien', 'val' => $stats['total_klien'], 'icon' => 'heart-handshake', 'bg' => 'bg-[#F7EBEE] text-[#5C1E2B]'],
            ['label' => 'Paket Pernikahan', 'val' => $stats['total_paket'], 'icon' => 'gift', 'bg' => 'bg-[#F3E7D3] text-[#7A5320]'],
            ['label' => 'Total Pemesanan', 'val' => $stats['total_pemesanan'], 'icon' => 'calendar-heart', 'bg' => 'bg-[#E9EEF7] text-[#284B80]'],
            ['label' => 'Menunggu Konfirmasi', 'val' => $stats['pemesanan_pending'], 'icon' => 'clock-4', 'bg' => 'bg-[#F8EAE4] text-[#9A4B2A]'],
        ] as $card)
            <div class="wedplan-card p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#766963]">{{ $card['label'] }}</span>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl {{ $card['bg'] }}">
                        <i data-lucide="{{ $card['icon'] }}" class="h-4 w-4"></i>
                    </div>
                </div>
                <div class="mt-3 font-display text-3xl font-bold text-[#43141F]">{{ $card['val'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-3">
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Acara Mendatang</div>
            <div class="mt-2 font-display text-3xl font-bold text-[#43141F]">{{ $stats['acara_mendatang'] }} Acara</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Total Pendapatan Terverifikasi</div>
            <div class="mt-2 text-2xl font-bold text-[#1E633D]">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
        </div>
        <div class="wedplan-card p-5">
            <div class="text-xs font-semibold text-[#766963]">Total Pengeluaran Operasional</div>
            <div class="mt-2 text-2xl font-bold text-[#8F2222]">Rp {{ number_format($stats['total_pengeluaran'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <div class="wedplan-card min-w-0 p-6 lg:col-span-7">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="font-display text-2xl font-bold text-[#43141F]">Grafik Pendapatan vs Pengeluaran</h2>
                    <p class="text-xs text-[#766963]">Data agregasi dari database view tenant aktif</p>
                </div>
                <a href="{{ route('wo.laporan.index') }}" class="shrink-0 whitespace-nowrap text-xs font-semibold text-[#5C1E2B] hover:underline">Buka Laporan &rarr;</a>
            </div>
            <div class="relative mt-4 h-72 w-full max-w-full overflow-hidden">
                <canvas id="woFinanceChart"></canvas>
            </div>
        </div>

        <div class="wedplan-card min-w-0 p-6 lg:col-span-5">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-[#43141F]">Jadwal Acara Terdekat</h2>
                <a href="{{ route('wo.acara.index') }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Kelola</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse($jadwalTerdekat as $ac)
                    <a href="{{ route('wo.acara.show', $ac) }}" class="block rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] p-3.5 hover:border-[#5C1E2B] transition">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-sm text-[#43141F]">{{ $ac->nama_acara }}</span>
                            <x-status-badge :status="$ac->status_acara" />
                        </div>
                        <div class="mt-1 text-xs text-[#766963]">
                            {{ $ac->tanggal_acara?->translatedFormat('d M Y') }} • {{ $ac->lokasi }}
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-[#766963]">Belum ada jadwal acara mendatang.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="wedplan-card mt-6 p-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-2xl font-bold text-[#43141F]">Aktivitas Terbaru Tenant</h2>
            <a href="{{ route('wo.audit.index') }}" class="text-xs font-semibold text-[#5C1E2B] hover:underline">Lihat Audit Log</a>
        </div>
        <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
            @forelse($aktivitasTerbaru as $log)
                <div class="flex items-center justify-between rounded-xl border border-[#EFE7DC] bg-[#FAF7F2] px-4 py-2.5 text-xs">
                    <div>
                        <span class="font-bold text-[#5C1E2B]">{{ $log->aksi }}</span>
                        <span class="text-[#766963]"> • {{ $log->tabel_terkait }} #{{ $log->record_id }}</span>
                        <div class="text-[11px] text-[#766963]">Oleh: {{ $log->user?->name ?? 'Sistem/Trigger' }}</div>
                    </div>
                    <span class="text-[11px] text-[#766963]">{{ $log->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-xs text-[#766963]">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('woFinanceChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Pendapatan (Rp)',
                            data: @json($chartPendapatan),
                            backgroundColor: 'rgba(92, 30, 43, 0.85)',
                            borderRadius: 6,
                        },
                        {
                            label: 'Pengeluaran (Rp)',
                            data: @json($chartPengeluaran),
                            backgroundColor: 'rgba(201, 138, 139, 0.75)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    });
</script>
@endpush
