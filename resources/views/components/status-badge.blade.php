@props(['status'])

@php
    $map = [
        'Menunggu Konfirmasi' => 'bg-[#F3E7D3] text-[#7A5320] border-[#E5D1B3]',
        'Dikonfirmasi' => 'bg-[#E9EEF7] text-[#284B80] border-[#C9D6EE]',
        'Menunggu Pembayaran' => 'bg-[#F8EAE4] text-[#9A4B2A] border-[#EBC9B8]',
        'Dalam Persiapan' => 'bg-[#F4E6E6] text-[#5C1E2B] border-[#DFB9BA]',
        'Selesai' => 'bg-[#E5F2EA] text-[#1E633D] border-[#BCE0CA]',
        'Dibatalkan' => 'bg-[#F6E4E4] text-[#8F2222] border-[#E6BDBD]',
        'Belum Dibayar' => 'bg-[#EFE7DC] text-[#6E605A] border-[#DDD0BE]',
        'Menunggu Verifikasi' => 'bg-[#F3E7D3] text-[#7A5320] border-[#E5D1B3]',
        'Sebagian Dibayar' => 'bg-[#E9EEF7] text-[#284B80] border-[#C9D6EE]',
        'Lunas' => 'bg-[#E5F2EA] text-[#1E633D] border-[#BCE0CA]',
        'Ditolak' => 'bg-[#F6E4E4] text-[#8F2222] border-[#E6BDBD]',
        'approved' => 'bg-[#E5F2EA] text-[#1E633D] border-[#BCE0CA]',
        'pending' => 'bg-[#F3E7D3] text-[#7A5320] border-[#E5D1B3]',
        'rejected' => 'bg-[#F6E4E4] text-[#8F2222] border-[#E6BDBD]',
        'direncanakan' => 'bg-[#E9EEF7] text-[#284B80] border-[#C9D6EE]',
        'berlangsung' => 'bg-[#F4E6E6] text-[#5C1E2B] border-[#DFB9BA]',
        'selesai' => 'bg-[#E5F2EA] text-[#1E633D] border-[#BCE0CA]',
        'dibatalkan' => 'bg-[#F6E4E4] text-[#8F2222] border-[#E6BDBD]',
        'dikerjakan' => 'bg-[#E9EEF7] text-[#284B80] border-[#C9D6EE]',
        'berjalan' => 'bg-[#F3E7D3] text-[#7A5320] border-[#E5D1B3]',
        'belum_mulai' => 'bg-[#EFE7DC] text-[#6E605A] border-[#DDD0BE]',
        'aktif' => 'bg-[#E5F2EA] text-[#1E633D] border-[#BCE0CA]',
        'nonaktif' => 'bg-[#EFE7DC] text-[#6E605A] border-[#DDD0BE]',
    ];
    $style = $map[$status] ?? 'bg-[#EFE7DC] text-[#4E423E] border-[#DDD0BE]';
@endphp

<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $style }}">
    {{ ucwords(str_replace('_', ' ', (string) $status)) }}
</span>
