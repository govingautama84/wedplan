<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ ucfirst($jenis) }} — {{ $tenant->nama_perusahaan }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2B2422; }
        .header { border-bottom: 2px solid #5C1E2B; padding-bottom: 10px; margin-bottom: 16px; }
        .brand { font-size: 20px; font-weight: bold; color: #5C1E2B; }
        .sub { font-size: 10px; color: #766963; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #DDD0BE; padding: 6px 8px; text-align: left; }
        th { background-color: #EFE7DC; color: #43141F; font-size: 10px; text-transform: uppercase; }
        .total { margin-top: 12px; text-align: right; font-size: 13px; font-weight: bold; color: #5C1E2B; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">WedPlan — {{ $tenant->nama_perusahaan }}</div>
        <div class="sub">{{ $tenant->alamat }}, {{ $tenant->kota }} • Telp: {{ $tenant->no_telepon }}</div>
        <h2 style="margin: 8px 0 2px 0;">Laporan {{ ucfirst($jenis) }}</h2>
        <div class="sub">Periode: {{ $startDate ?? 'Semua' }} s/d {{ $endDate ?? 'Sekarang' }} • Dicetak {{ now()->format('d/m/Y H:i') }} WIB</div>
    </div>

    @include('wo.laporan._table')

    @if($totalNominal > 0)
        <div class="total">Total Akumulasi: Rp {{ number_format($totalNominal, 0, ',', '.') }}</div>
    @endif
</body>
</html>
