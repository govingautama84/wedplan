<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $pemesanan->nomor_pemesanan }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2B2422; }
        .top { border-bottom: 2px solid #5C1E2B; padding-bottom: 10px; margin-bottom: 16px; }
        .brand { font-size: 20px; font-weight: bold; color: #5C1E2B; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #DDD0BE; padding: 6px 8px; text-align: left; }
        th { background: #EFE7DC; color: #43141F; }
        .summary { margin-top: 16px; text-align: right; }
    </style>
</head>
<body>
    <div class="top">
        <div class="brand">WedPlan — {{ $pemesanan->tenant?->nama_perusahaan }}</div>
        <div>{{ $pemesanan->tenant?->alamat }}, {{ $pemesanan->tenant?->kota }}</div>
        <h2 style="margin: 8px 0 2px 0;">INVOICE PEMESANAN #{{ $pemesanan->nomor_pemesanan }}</h2>
    </div>
    <p><strong>Klien:</strong> {{ $pemesanan->klien?->nama }} ({{ $pemesanan->klien?->no_telepon }})</p>
    <p><strong>Acara:</strong> {{ $pemesanan->tanggal_acara?->format('d M Y') }} di {{ $pemesanan->lokasi_acara }}</p>
    <p><strong>Status:</strong> {{ $pemesanan->status_pemesanan }}</p>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Tipe</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemesanan->details as $d)
                <tr>
                    <td>{{ $d->nama_item }}</td>
                    <td>{{ strtoupper($d->tipe_item) }}</td>
                    <td>{{ $d->qty }}</td>
                    <td>Rp {{ number_format((float) $d->harga_satuan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <div>Total Tagihan: <strong>Rp {{ number_format((float) $summary->total_biaya, 0, ',', '.') }}</strong></div>
        <div>Terbayar Terverifikasi: <strong>Rp {{ number_format((float) $summary->total_bayar, 0, ',', '.') }}</strong></div>
        <div style="font-size: 14px; color: #5C1E2B; margin-top: 4px;">Sisa Tagihan: <strong>Rp {{ number_format((float) $summary->sisa_tagihan, 0, ',', '.') }}</strong></div>
    </div>
</body>
</html>
