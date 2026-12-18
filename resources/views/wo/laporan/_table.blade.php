<table class="w-full text-left text-xs border-collapse">
    <thead class="border-b border-[#EAE0D2] uppercase text-[#766963]">
        @if($jenis === 'klien')
            <tr>
                <th class="py-2.5 pr-3">Nama Klien</th>
                <th class="py-2.5 pr-3">Email</th>
                <th class="py-2.5 pr-3">No. Telepon</th>
                <th class="py-2.5 pr-3">Jumlah Pemesanan</th>
                <th class="py-2.5">Status</th>
            </tr>
        @elseif($jenis === 'paket')
            <tr>
                <th class="py-2.5 pr-3">Nama Paket</th>
                <th class="py-2.5 pr-3">Kategori</th>
                <th class="py-2.5 pr-3">Kapasitas</th>
                <th class="py-2.5 pr-3">Harga</th>
                <th class="py-2.5">Total Dipesan</th>
            </tr>
        @elseif($jenis === 'pembayaran')
            <tr>
                <th class="py-2.5 pr-3">Kode</th>
                <th class="py-2.5 pr-3">No. Pemesanan</th>
                <th class="py-2.5 pr-3">Klien</th>
                <th class="py-2.5 pr-3">Jenis</th>
                <th class="py-2.5 pr-3">Tanggal</th>
                <th class="py-2.5 pr-3">Nominal</th>
                <th class="py-2.5">Status</th>
            </tr>
        @elseif($jenis === 'pendapatan')
            <tr>
                <th class="py-2.5 pr-3">Periode Bulan</th>
                <th class="py-2.5 pr-3">Jumlah Transaksi Valid</th>
                <th class="py-2.5">Total Pendapatan</th>
            </tr>
        @elseif($jenis === 'pengeluaran')
            <tr>
                <th class="py-2.5 pr-3">Tanggal</th>
                <th class="py-2.5 pr-3">Acara</th>
                <th class="py-2.5 pr-3">Kategori</th>
                <th class="py-2.5 pr-3">Vendor</th>
                <th class="py-2.5 pr-3">Deskripsi</th>
                <th class="py-2.5">Jumlah</th>
            </tr>
        @elseif($jenis === 'anggaran')
            <tr>
                <th class="py-2.5 pr-3">Acara</th>
                <th class="py-2.5 pr-3">Klien</th>
                <th class="py-2.5 pr-3">Tanggal</th>
                <th class="py-2.5 pr-3">Pagu Anggaran</th>
                <th class="py-2.5 pr-3">Pengeluaran</th>
                <th class="py-2.5">Sisa Anggaran</th>
            </tr>
        @else
            <tr>
                <th class="py-2.5 pr-3">Nomor</th>
                <th class="py-2.5 pr-3">Klien</th>
                <th class="py-2.5 pr-3">Paket</th>
                <th class="py-2.5 pr-3">Tanggal Acara</th>
                <th class="py-2.5 pr-3">Total Harga</th>
                <th class="py-2.5 pr-3">Terbayar</th>
                <th class="py-2.5 pr-3">Sisa</th>
                <th class="py-2.5">Status</th>
            </tr>
        @endif
    </thead>
    <tbody class="divide-y divide-[#EFE7DC]">
        @forelse($rows as $row)
            @if($jenis === 'klien')
                <tr>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->nama }}</td>
                    <td class="py-2.5 pr-3">{{ $row->email }}</td>
                    <td class="py-2.5 pr-3">{{ $row->no_telepon }}</td>
                    <td class="py-2.5 pr-3">{{ $row->pemesanan_count }}</td>
                    <td class="py-2.5">{{ $row->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @elseif($jenis === 'paket')
                <tr>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->nama_paket }}</td>
                    <td class="py-2.5 pr-3">{{ $row->kategori?->nama_kategori }}</td>
                    <td class="py-2.5 pr-3">{{ $row->kapasitas_tamu }}</td>
                    <td class="py-2.5 pr-3">Rp {{ number_format((float) $row->harga, 0, ',', '.') }}</td>
                    <td class="py-2.5">{{ $row->pemesanan_count }} kali</td>
                </tr>
            @elseif($jenis === 'pembayaran')
                <tr>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->kode_pembayaran }}</td>
                    <td class="py-2.5 pr-3">{{ $row->nomor_pemesanan }}</td>
                    <td class="py-2.5 pr-3">{{ $row->nama_klien }}</td>
                    <td class="py-2.5 pr-3">{{ $row->jenis_pembayaran }}</td>
                    <td class="py-2.5 pr-3">{{ $row->tanggal_bayar }}</td>
                    <td class="py-2.5 pr-3 font-semibold">Rp {{ number_format((float) $row->jumlah, 0, ',', '.') }}</td>
                    <td class="py-2.5">{{ $row->status_pembayaran }}</td>
                </tr>
            @elseif($jenis === 'pendapatan')
                <tr>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->periode_bulan }}</td>
                    <td class="py-2.5 pr-3">{{ $row->jumlah_transaksi }} transaksi</td>
                    <td class="py-2.5 font-semibold">Rp {{ number_format((float) $row->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
            @elseif($jenis === 'pengeluaran')
                <tr>
                    <td class="py-2.5 pr-3">{{ $row->tanggal_pengeluaran }}</td>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->nama_acara }}</td>
                    <td class="py-2.5 pr-3">{{ $row->kategori_pengeluaran }}</td>
                    <td class="py-2.5 pr-3">{{ $row->nama_vendor ?? 'Internal' }}</td>
                    <td class="py-2.5 pr-3">{{ $row->deskripsi }}</td>
                    <td class="py-2.5 font-semibold">Rp {{ number_format((float) $row->jumlah, 0, ',', '.') }}</td>
                </tr>
            @elseif($jenis === 'anggaran')
                <tr>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->nama_acara }}</td>
                    <td class="py-2.5 pr-3">{{ $row->nama_klien }}</td>
                    <td class="py-2.5 pr-3">{{ $row->tanggal_acara }}</td>
                    <td class="py-2.5 pr-3">Rp {{ number_format((float) $row->pagu_anggaran, 0, ',', '.') }}</td>
                    <td class="py-2.5 pr-3">Rp {{ number_format((float) $row->total_pengeluaran, 0, ',', '.') }}</td>
                    <td class="py-2.5 font-semibold">Rp {{ number_format((float) $row->sisa_anggaran, 0, ',', '.') }}</td>
                </tr>
            @else
                <tr>
                    <td class="py-2.5 pr-3 font-semibold">{{ $row->nomor_pemesanan }}</td>
                    <td class="py-2.5 pr-3">{{ $row->nama_klien }}</td>
                    <td class="py-2.5 pr-3">{{ $row->nama_paket }}</td>
                    <td class="py-2.5 pr-3">{{ $row->tanggal_acara }}</td>
                    <td class="py-2.5 pr-3">Rp {{ number_format((float) $row->total_harga, 0, ',', '.') }}</td>
                    <td class="py-2.5 pr-3">Rp {{ number_format((float) $row->total_dibayar, 0, ',', '.') }}</td>
                    <td class="py-2.5 pr-3">Rp {{ number_format((float) $row->sisa_tagihan, 0, ',', '.') }}</td>
                    <td class="py-2.5">{{ $row->status_pemesanan }}</td>
                </tr>
            @endif
        @empty
            <tr><td colspan="8" class="py-6 text-center text-[#766963]">Tidak ada data untuk filter ini.</td></tr>
        @endforelse
    </tbody>
</table>
