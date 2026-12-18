<?php

namespace Database\Seeders;

use App\Models\Acara;
use App\Models\Anggaran;
use App\Models\DetailPemesanan;
use App\Models\KategoriPaket;
use App\Models\KategoriPengeluaran;
use App\Models\KategoriVendor;
use App\Models\Klien;
use App\Models\PaketWo;
use App\Models\Pegawai;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Pengeluaran;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RundownAcara;
use App\Models\Tenant;
use App\Models\TugasPegawai;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('WedPlan#2026');

        // 1. Seed Roles
        $roles = collect([
            ['kode' => 'super_admin', 'nama_role' => 'Super Admin', 'deskripsi' => 'Pengelola utama platform WedPlan'],
            ['kode' => 'admin_wo', 'nama_role' => 'Admin WO', 'deskripsi' => 'Pengelola operasional perusahaan Wedding Organizer'],
            ['kode' => 'pegawai', 'nama_role' => 'Pegawai WO', 'deskripsi' => 'Staf pelaksana acara & tugas operasional'],
            ['kode' => 'klien', 'nama_role' => 'Klien', 'deskripsi' => 'Pelanggan layanan Wedding Organizer'],
        ])->mapWithKeys(function (array $item) {
            $role = Role::updateOrCreate(['kode' => $item['kode']], $item);
            return [$item['kode'] => $role];
        });

        // 2. Seed Permissions & Role Permissions
        $permissionsData = [
            ['kode' => 'tenant.manage', 'nama_permission' => 'Kelola & Verifikasi Tenant', 'modul' => 'tenant'],
            ['kode' => 'user.manage', 'nama_permission' => 'Kelola Pengguna Platform', 'modul' => 'user'],
            ['kode' => 'audit.view', 'nama_permission' => 'Lihat Audit Log', 'modul' => 'audit'],
            ['kode' => 'wo.profile', 'nama_permission' => 'Kelola Profil Perusahaan WO', 'modul' => 'wo'],
            ['kode' => 'pegawai.manage', 'nama_permission' => 'Kelola Pegawai WO', 'modul' => 'pegawai'],
            ['kode' => 'klien.manage', 'nama_permission' => 'Kelola Data Klien', 'modul' => 'klien'],
            ['kode' => 'paket.manage', 'nama_permission' => 'Kelola Paket Pernikahan', 'modul' => 'paket'],
            ['kode' => 'vendor.manage', 'nama_permission' => 'Kelola Mitra Vendor', 'modul' => 'vendor'],
            ['kode' => 'pemesanan.manage', 'nama_permission' => 'Kelola Pemesanan', 'modul' => 'pemesanan'],
            ['kode' => 'acara.manage', 'nama_permission' => 'Kelola Acara & Rundown', 'modul' => 'acara'],
            ['kode' => 'pembayaran.verify', 'nama_permission' => 'Verifikasi Pembayaran', 'modul' => 'pembayaran'],
            ['kode' => 'anggaran.manage', 'nama_permission' => 'Kelola Anggaran & Pengeluaran', 'modul' => 'anggaran'],
            ['kode' => 'laporan.view', 'nama_permission' => 'Lihat & Ekspor Laporan', 'modul' => 'laporan'],
            ['kode' => 'tugas.execute', 'nama_permission' => 'Perbarui Tugas & Progres Acara', 'modul' => 'tugas'],
            ['kode' => 'booking.client', 'nama_permission' => 'Pesan Paket & Unggah Bukti Bayar', 'modul' => 'klien_portal'],
        ];

        $permissions = collect($permissionsData)->mapWithKeys(function (array $item) {
            $perm = Permission::updateOrCreate(['kode' => $item['kode']], $item);
            return [$item['kode'] => $perm->id];
        });

        $roles['super_admin']->permissions()->sync([
            $permissions['tenant.manage'],
            $permissions['user.manage'],
            $permissions['audit.view'],
        ]);
        $roles['admin_wo']->permissions()->sync([
            $permissions['wo.profile'],
            $permissions['pegawai.manage'],
            $permissions['klien.manage'],
            $permissions['paket.manage'],
            $permissions['vendor.manage'],
            $permissions['pemesanan.manage'],
            $permissions['acara.manage'],
            $permissions['pembayaran.verify'],
            $permissions['anggaran.manage'],
            $permissions['laporan.view'],
            $permissions['audit.view'],
        ]);
        $roles['pegawai']->permissions()->sync([$permissions['tugas.execute']]);
        $roles['klien']->permissions()->sync([$permissions['booking.client']]);

        // 3. Super Admin Account
        $superAdmin = User::create([
            'tenant_id' => null,
            'role_id' => $roles['super_admin']->id,
            'name' => 'Raka Pratama (Super Admin)',
            'email' => 'superadmin@wedplan.id',
            'no_telepon' => '08117200100',
            'password' => $password,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // 4. Tenant WO A & WO B (Verified Active) + 1 Pending Tenant
        $tenantA = Tenant::create([
            'nama_perusahaan' => 'Siger Royal Wedding Organizer',
            'slug' => 'siger-royal-wo',
            'alamat' => 'Jl. Wolter Monginsidi No. 45, Pengajaran, Kec. Telukbetung Utara',
            'kota' => 'Kota Bandar Lampung',
            'no_telepon' => '0721482910',
            'email' => 'info@sigerroyal.id',
            'deskripsi' => 'Wedding organizer premium di Bandar Lampung dengan spesialisasi pernikahan adat Lampung Siger dan konsep modern luxury.',
            'nama_pemilik' => 'Nadia Maharani',
            'status_verifikasi' => 'approved',
            'catatan_verifikasi' => 'Terverifikasi lengkap domisili Kota Bandar Lampung.',
            'verified_at' => now()->subDays(45),
            'is_active' => true,
        ]);

        $tenantB = Tenant::create([
            'nama_perusahaan' => 'Krakatau Bliss Wedding Organizer',
            'slug' => 'krakatau-bliss-wo',
            'alamat' => 'Jl. ZA. Pagar Alam No. 112, Labuhan Ratu, Kec. Kedaton',
            'kota' => 'Kota Bandar Lampung',
            'no_telepon' => '0721784520',
            'email' => 'halo@krakataubliss.id',
            'deskripsi' => 'Partner perencana pernikahan intim, garden party, dan ballroom modern di jantung Kota Bandar Lampung.',
            'nama_pemilik' => 'Dimas Wijaya',
            'status_verifikasi' => 'approved',
            'catatan_verifikasi' => 'Dokumen usaha & izin operasional valid.',
            'verified_at' => now()->subDays(30),
            'is_active' => true,
        ]);

        Tenant::create([
            'nama_perusahaan' => 'Tapis Elegance Organizer',
            'slug' => 'tapis-elegance-wo',
            'alamat' => 'Jl. Teuku Umar No. 88, Sidodadi, Kec. Kedaton',
            'kota' => 'Kota Bandar Lampung',
            'no_telepon' => '0721709112',
            'email' => 'admin@tapiselegance.id',
            'deskripsi' => 'Layanan konsep pernikahan elegan sentuhan kain Tapis Lampung.',
            'nama_pemilik' => 'Siti Aisyah',
            'status_verifikasi' => 'pending',
            'is_active' => false,
        ]);

        $this->seedTenantData($tenantA, 'A', $roles, $password, [
            'admin_email' => 'admin@sigerroyal.id',
            'admin_name' => 'Nadia Maharani',
            'pegawai' => [
                ['nama' => 'Bima Sakti', 'jabatan' => 'Lead Event Coordinator', 'email' => 'pegawai1@sigerroyal.id', 'telp' => '081272110001'],
                ['nama' => 'Clarissa Putri', 'jabatan' => 'Vendor & Rundown Specialist', 'email' => 'pegawai2@sigerroyal.id', 'telp' => '081272110002'],
            ],
            'klien' => [
                ['nama' => 'Aldi & Citra', 'email' => 'klien1@example.com', 'telp' => '081369001001', 'alamat' => 'Jl. Kartini No. 19, Tanjung Karang Pusat, Bandar Lampung'],
                ['nama' => 'Fajar & Melati', 'email' => 'klien2@example.com', 'telp' => '081369001002', 'alamat' => 'Jl. Antasari No. 74, Sukabumi, Bandar Lampung'],
                ['nama' => 'Reza & Nabila', 'email' => 'klien3@example.com', 'telp' => '081369001003', 'alamat' => 'Jl. Pramuka No. 32, Rajabasa, Bandar Lampung'],
            ],
            'paket' => [
                ['kat' => 'Intimate Wedding', 'nama' => 'Siger Intimate Sanctuary', 'harga' => 28500000, 'tamu' => 150, 'fasilitas' => "Dekorasi pelaminan minimalis elegan\n4 Crew WO standby penuh\nKoordinasi akad & resepsi\nDokumentasi foto & video highlight\nMake Up & Busana Pengantin"],
                ['kat' => 'Traditional Wedding', 'nama' => 'Adat Lampung Pepadun Agung', 'harga' => 58000000, 'tamu' => 500, 'fasilitas' => "Pelaminan adat Lampung Siger mewah\nProsesi adat & MC berbahasa Lampung-Indonesia\n8 Crew WO profesional\nCatering 500 porsi + stall\nDokumentasi cinematic full day"],
                ['kat' => 'Wedding Premium', 'nama' => 'Royal Ballroom Grandeur', 'harga' => 92000000, 'tamu' => 800, 'fasilitas' => "Full Ballroom Decoration & Lighting\n12 Crew WO berseragam formal\nLive Band & Acoustic Entertainment\nCatering VIP & Family Table\nPrewedding + Same Day Edit Video"],
            ],
            'vendor' => [
                ['kat' => 'Dekorasi', 'nama' => 'Lembayung Floral & Decor', 'kontak' => '081271009911', 'alamat' => 'Jl. Ryacudu, Sukarame, Bandar Lampung', 'tarif' => 14500000],
                ['kat' => 'Catering', 'nama' => 'Rasa Nusantara Catering Lampung', 'kontak' => '081271009922', 'alamat' => 'Jl. Diponegoro No. 55, Teluk Betung, Bandar Lampung', 'tarif' => 26000000],
                ['kat' => 'Fotografi', 'nama' => 'Senja Visual Studio', 'kontak' => '081271009933', 'alamat' => 'Jl. Ahmad Yani No. 21, Tanjung Karang, Bandar Lampung', 'tarif' => 8500000],
                ['kat' => 'Makeup Artist', 'nama' => 'Atelier Rias Sari', 'kontak' => '081271009944', 'alamat' => 'Jl. Way Ratai, Kemiling, Bandar Lampung', 'tarif' => 7000000],
            ],
            'lokasi_list' => [
                'Ballroom Hotel Novotel Lampung',
                'Swiss-Belhotel Bandar Lampung',
                'Mahan Agung Convention Hall',
            ],
        ]);

        $this->seedTenantData($tenantB, 'B', $roles, $password, [
            'admin_email' => 'admin@krakataubliss.id',
            'admin_name' => 'Dimas Wijaya',
            'pegawai' => [
                ['nama' => 'Bagas Prakoso', 'jabatan' => 'Senior Event Director', 'email' => 'pegawai1@krakataubliss.id', 'telp' => '081273220001'],
                ['nama' => 'Dina Marlina', 'jabatan' => 'Client & Finance Liaison', 'email' => 'pegawai2@krakataubliss.id', 'telp' => '081273220002'],
            ],
            'klien' => [
                ['nama' => 'Hendra & Tania', 'email' => 'klien.b1@example.com', 'telp' => '081379002001', 'alamat' => 'Jl. Sultan Agung No. 18, Way Halim, Bandar Lampung'],
                ['nama' => 'Kevin & Aurel', 'email' => 'klien.b2@example.com', 'telp' => '081379002002', 'alamat' => 'Jl. Urip Sumoharjo No. 90, Sukarame, Bandar Lampung'],
                ['nama' => 'Yoga & Sinta', 'email' => 'klien.b3@example.com', 'telp' => '081379002003', 'alamat' => 'Jl. Imam Bonjol No. 61, Kemiling, Bandar Lampung'],
            ],
            'paket' => [
                ['kat' => 'Engagement', 'nama' => 'Blissful Lamaran Garden', 'harga' => 12500000, 'tamu' => 80, 'fasilitas' => "Backdrop lamaran rustic ivory\nMC & tata acara lamaran\n3 Crew WO\nDokumentasi foto 4 jam"],
                ['kat' => 'Modern Wedding', 'nama' => 'Krakatau Champagne Romance', 'harga' => 45000000, 'tamu' => 350, 'fasilitas' => "Dekorasi modern champagne & dusty rose\n6 Crew WO\nMUA + Gown & Suit\nPhoto & Video Cinematic\nSound system & acoustic"],
                ['kat' => 'Wedding Premium', 'nama' => 'Krakatau Grand Heritage', 'harga' => 78000000, 'tamu' => 650, 'fasilitas' => "Full venue transformation\n10 Crew WO\nCatering buffet & VIP\nMUA + 2x ganti busana\nDrone + Same Day Edit"],
            ],
            'vendor' => [
                ['kat' => 'Venue', 'nama' => 'Graha Wangsa Convention', 'kontak' => '081278001101', 'alamat' => 'Jl. Yos Sudarso, Bumi Waras, Bandar Lampung', 'tarif' => 18000000],
                ['kat' => 'Entertainment', 'nama' => 'Harmoni Lampung Acoustic', 'kontak' => '081278001102', 'alamat' => 'Jl. Arif Rahman Hakim, Way Halim, Bandar Lampung', 'tarif' => 5500000],
                ['kat' => 'Wedding Attire', 'nama' => 'Maison Tapis Bridal', 'kontak' => '081278001103', 'alamat' => 'Jl. Raden Intan No. 102, Bandar Lampung', 'tarif' => 11000000],
            ],
            'lokasi_list' => [
                'Graha Wangsa Bandar Lampung',
                'Radisson Hotel Kedaton',
                'Emersia Hotel & Resort Lampung',
            ],
        ]);
    }

    private function seedTenantData(Tenant $tenant, string $code, $roles, string $password, array $cfg): void
    {
        $adminUser = User::create([
            'tenant_id' => $tenant->id,
            'role_id' => $roles['admin_wo']->id,
            'name' => $cfg['admin_name'],
            'email' => $cfg['admin_email'],
            'no_telepon' => $tenant->no_telepon,
            'password' => $password,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Pegawai + user accounts
        $pegawaiList = [];
        foreach ($cfg['pegawai'] as $p) {
            $u = User::create([
                'tenant_id' => $tenant->id,
                'role_id' => $roles['pegawai']->id,
                'name' => $p['nama'],
                'email' => $p['email'],
                'no_telepon' => $p['telp'],
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $pegawaiList[] = Pegawai::create([
                'tenant_id' => $tenant->id,
                'user_id' => $u->id,
                'nama' => $p['nama'],
                'jabatan' => $p['jabatan'],
                'no_telepon' => $p['telp'],
                'email' => $p['email'],
                'status_aktif' => true,
            ]);
        }

        // Klien + user accounts
        $klienList = [];
        foreach ($cfg['klien'] as $k) {
            $u = User::create([
                'tenant_id' => null,
                'role_id' => $roles['klien']->id,
                'name' => $k['nama'],
                'email' => $k['email'],
                'no_telepon' => $k['telp'],
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $klienList[] = Klien::create([
                'tenant_id' => $tenant->id,
                'user_id' => $u->id,
                'nama' => $k['nama'],
                'email' => $k['email'],
                'no_telepon' => $k['telp'],
                'alamat' => $k['alamat'],
                'catatan' => 'Klien berdomisili di Kota Bandar Lampung.',
                'is_active' => true,
            ]);
        }

        // Kategori Paket & Paket
        $paketList = [];
        foreach ($cfg['paket'] as $pk) {
            $kat = KategoriPaket::create([
                'tenant_id' => $tenant->id,
                'nama_kategori' => $pk['kat'],
                'deskripsi' => 'Kategori layanan ' . $pk['kat'] . ' oleh ' . $tenant->nama_perusahaan,
            ]);

            $paketList[] = PaketWo::create([
                'tenant_id' => $tenant->id,
                'kategori_paket_id' => $kat->id,
                'nama_paket' => $pk['nama'],
                'deskripsi' => 'Paket eksklusif ' . $pk['nama'] . ' untuk hari istimewa Anda di Bandar Lampung.',
                'harga' => $pk['harga'],
                'kapasitas_tamu' => $pk['tamu'],
                'fasilitas' => $pk['fasilitas'],
                'status_tersedia' => true,
            ]);
        }

        // Kategori Vendor & Vendor
        $vendorList = [];
        foreach ($cfg['vendor'] as $vd) {
            $kat = KategoriVendor::create([
                'tenant_id' => $tenant->id,
                'nama_kategori' => $vd['kat'],
                'deskripsi' => 'Mitra vendor kategori ' . $vd['kat'],
            ]);

            $vendorList[] = Vendor::create([
                'tenant_id' => $tenant->id,
                'kategori_vendor_id' => $kat->id,
                'nama_vendor' => $vd['nama'],
                'kontak' => $vd['kontak'],
                'alamat' => $vd['alamat'],
                'deskripsi' => 'Mitra resmi terpercaya untuk kebutuhan ' . $vd['kat'] . '.',
                'tarif' => $vd['tarif'],
                'status_kerjasama' => 'aktif',
            ]);
        }

        // Kategori Pengeluaran
        $katExp = collect(['Dekorasi & Properti', 'Catering & Jamuan', 'Honor Crew & Talenta', 'Venue & Perlengkapan'])
            ->map(fn ($name) => KategoriPengeluaran::create([
                'tenant_id' => $tenant->id,
                'nama_kategori' => $name,
                'deskripsi' => 'Pos biaya operasional ' . $name,
            ]));

        // Pemesanan 1 (Lunas -> Dalam Persiapan + Acara + Rundown + Tugas + Anggaran + Pengeluaran)
        $no1 = 'WP-' . $code . '-202601';
        DB::statement('CALL sp_tambah_pemesanan(?, ?, ?, ?, ?, ?, ?, ?, ?, @out_id_1)', [
            $tenant->id,
            $klienList[0]->id,
            $paketList[1]->id,
            $no1,
            now()->addDays(25)->toDateString(),
            $cfg['lokasi_list'][0],
            $paketList[1]->kapasitas_tamu,
            'Tema warna Champagne & Dusty Rose dengan sentuhan adat Lampung.',
            $adminUser->id,
        ]);
        $pm1Id = (int) DB::selectOne('SELECT @out_id_1 AS id')->id;
        $pm1 = Pemesanan::withoutGlobalScopes()->findOrFail($pm1Id);

        // Add vendor line item & recalculate via SP
        DetailPemesanan::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm1->id,
            'vendor_id' => $vendorList[0]->id,
            'nama_item' => 'Upgrade Dekorasi Floral (' . $vendorList[0]->nama_vendor . ')',
            'tipe_item' => 'vendor',
            'qty' => 1,
            'harga_satuan' => 4500000,
            'subtotal' => 4500000,
        ]);
        DB::statement('CALL sp_hitung_total_transaksi(?, ?)', [$tenant->id, $pm1->id]);
        $pm1->refresh();

        // Pembayaran DP & Pelunasan verified via SP
        $pay1 = Pembayaran::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm1->id,
            'kode_pembayaran' => 'PAY-' . $code . '-001',
            'jenis_pembayaran' => 'DP',
            'jumlah' => 20000000,
            'tanggal_bayar' => now()->subDays(12)->toDateString(),
            'metode_pembayaran' => 'Transfer Bank BCA',
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);
        DB::statement('CALL sp_proses_pembayaran(?, ?, ?, ?, ?)', [
            $tenant->id, $pay1->id, 'terverifikasi', $adminUser->id, 'DP awal terkonfirmasi masuk rekening WO.',
        ]);

        $sisa1 = (float) DB::selectOne('SELECT fn_sisa_pembayaran(?, ?) AS sisa', [$tenant->id, $pm1->id])->sisa;
        $pay2 = Pembayaran::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm1->id,
            'kode_pembayaran' => 'PAY-' . $code . '-002',
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah' => $sisa1,
            'tanggal_bayar' => now()->subDays(4)->toDateString(),
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);
        DB::statement('CALL sp_proses_pembayaran(?, ?, ?, ?, ?)', [
            $tenant->id, $pay2->id, 'terverifikasi', $adminUser->id, 'Pelunasan penuh terverifikasi.',
        ]);

        // Acara 1 + Rundown + Tugas + Anggaran + Pengeluaran
        $acara1 = Acara::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm1->id,
            'nama_acara' => 'The Wedding of ' . $klienList[0]->nama,
            'tanggal_acara' => $pm1->tanggal_acara,
            'waktu_mulai' => '07:00:00',
            'waktu_selesai' => '15:00:00',
            'lokasi' => $pm1->lokasi_acara,
            'catatan' => 'Koordinasi loading dekorasi H-1 pukul 22.00 WIB.',
            'status_acara' => 'direncanakan',
        ]);

        $rundowns = [
            ['05:30:00', '07:00:00', 'Persiapan venue', 'Cek sound system, kursi akad, dan area VIP.', 'selesai', 1, $pegawaiList[0]->id],
            ['07:00:00', '08:00:00', 'Dekorasi & final touch', 'Final check rangkaian bunga segar & photobooth.', 'berjalan', 2, $pegawaiList[1]->id],
            ['08:00:00', '08:30:00', 'Kedatangan keluarga', 'Penyambutan keluarga inti dan pemasangan corsage.', 'belum_mulai', 3, $pegawaiList[0]->id],
            ['08:30:00', '10:00:00', 'Akad nikah', 'Prosesi ijab kabul dan foto keluarga inti.', 'belum_mulai', 4, $pegawaiList[0]->id],
            ['11:00:00', '14:30:00', 'Resepsi pernikahan', 'Kirab pengantin, jamuan tamu, dan hiburan akustik.', 'belum_mulai', 5, $pegawaiList[1]->id],
            ['14:30:00', '15:00:00', 'Penutupan acara', 'Serah terima kado/angpao dan clearing venue.', 'belum_mulai', 6, $pegawaiList[0]->id],
        ];
        foreach ($rundowns as $r) {
            RundownAcara::create([
                'tenant_id' => $tenant->id,
                'acara_id' => $acara1->id,
                'pegawai_id' => $r[6],
                'waktu_mulai' => $r[0],
                'waktu_selesai' => $r[1],
                'nama_kegiatan' => $r[2],
                'deskripsi' => $r[3],
                'progres' => $r[4],
                'urutan' => $r[5],
            ]);
        }

        TugasPegawai::create([
            'tenant_id' => $tenant->id,
            'acara_id' => $acara1->id,
            'pegawai_id' => $pegawaiList[0]->id,
            'judul_tugas' => 'Konfirmasi Technical Meeting Venue & MC',
            'deskripsi' => 'Pastikan layout meja VIP dan mic wireless akad siap H-3.',
            'batas_waktu' => now()->addDays(15),
            'status_tugas' => 'dikerjakan',
            'catatan_progres' => 'Layout ballroom sudah disetujui pihak hotel.',
        ]);

        TugasPegawai::create([
            'tenant_id' => $tenant->id,
            'acara_id' => $acara1->id,
            'pegawai_id' => $pegawaiList[1]->id,
            'judul_tugas' => 'Koordinasi Menu Test Food Catering',
            'deskripsi' => 'Finalisasi jumlah porsi buffet dan stall bersama klien.',
            'batas_waktu' => now()->addDays(12),
            'status_tugas' => 'pending',
        ]);

        $anggaran1 = Anggaran::create([
            'tenant_id' => $tenant->id,
            'acara_id' => $acara1->id,
            'total_anggaran' => 42000000,
            'catatan' => 'Pagu biaya vendor & operasional acara ' . $klienList[0]->nama,
        ]);

        Pengeluaran::create([
            'tenant_id' => $tenant->id,
            'anggaran_id' => $anggaran1->id,
            'kategori_pengeluaran_id' => $katExp[0]->id,
            'vendor_id' => $vendorList[0]->id,
            'deskripsi' => 'Down payment dekorasi pelaminan & fresh flowers',
            'jumlah' => 8500000,
            'tanggal_pengeluaran' => now()->subDays(6)->toDateString(),
        ]);

        Pengeluaran::create([
            'tenant_id' => $tenant->id,
            'anggaran_id' => $anggaran1->id,
            'kategori_pengeluaran_id' => $katExp[2]->id,
            'vendor_id' => null,
            'deskripsi' => 'Perlengkapan HT, seragam crew, dan konsumsi meeting',
            'jumlah' => 1750000,
            'tanggal_pengeluaran' => now()->subDays(2)->toDateString(),
        ]);

        // Pemesanan 2 (Menunggu Verifikasi Pembayaran DP)
        $no2 = 'WP-' . $code . '-202602';
        DB::statement('CALL sp_tambah_pemesanan(?, ?, ?, ?, ?, ?, ?, ?, ?, @out_id_2)', [
            $tenant->id,
            $klienList[1]->id,
            $paketList[2]->id,
            $no2,
            now()->addDays(52)->toDateString(),
            $cfg['lokasi_list'][1],
            $paketList[2]->kapasitas_tamu,
            'Mohon jadwal fitting busana minggu depan.',
            $klienList[1]->user_id,
        ]);
        $pm2Id = (int) DB::selectOne('SELECT @out_id_2 AS id')->id;
        DB::statement('CALL sp_update_status_pemesanan(?, ?, ?, ?, ?)', [
            $tenant->id, $pm2Id, 'Menunggu Pembayaran', $adminUser->id, 'Jadwal tersedia, silakan lakukan pembayaran DP.',
        ]);

        Pembayaran::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm2Id,
            'kode_pembayaran' => 'PAY-' . $code . '-003',
            'jenis_pembayaran' => 'DP',
            'jumlah' => 15000000,
            'tanggal_bayar' => now()->toDateString(),
            'metode_pembayaran' => 'Transfer Bank BRI',
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);

        // Pemesanan 3 (Selesai di bulan sebelumnya agar grafik pendapatan multi-bulan terlihat hidup)
        $no3 = 'WP-' . $code . '-202600';
        DB::statement('CALL sp_tambah_pemesanan(?, ?, ?, ?, ?, ?, ?, ?, ?, @out_id_3)', [
            $tenant->id,
            $klienList[2]->id,
            $paketList[0]->id,
            $no3,
            now()->subDays(18)->toDateString(),
            $cfg['lokasi_list'][2],
            $paketList[0]->kapasitas_tamu,
            'Acara intimate berjalan lancar.',
            $adminUser->id,
        ]);
        $pm3Id = (int) DB::selectOne('SELECT @out_id_3 AS id')->id;
        $pm3 = Pemesanan::withoutGlobalScopes()->findOrFail($pm3Id);

        $pay3 = Pembayaran::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm3->id,
            'kode_pembayaran' => 'PAY-' . $code . '-000',
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah' => $pm3->total_harga,
            'tanggal_bayar' => now()->subDays(28)->toDateString(),
            'metode_pembayaran' => 'Transfer Bank BCA',
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);
        DB::statement('CALL sp_proses_pembayaran(?, ?, ?, ?, ?)', [
            $tenant->id, $pay3->id, 'terverifikasi', $adminUser->id, 'Pembayaran penuh diterima sebelum acara.',
        ]);
        DB::statement('CALL sp_update_status_pemesanan(?, ?, ?, ?, ?)', [
            $tenant->id, $pm3->id, 'Selesai', $adminUser->id, 'Seluruh rangkaian acara telah selesai dengan sukses.',
        ]);

        $acara3 = Acara::create([
            'tenant_id' => $tenant->id,
            'pemesanan_id' => $pm3->id,
            'nama_acara' => 'Intimate Wedding ' . $klienList[2]->nama,
            'tanggal_acara' => $pm3->tanggal_acara,
            'waktu_mulai' => '09:00:00',
            'waktu_selesai' => '14:00:00',
            'lokasi' => $pm3->lokasi_acara,
            'status_acara' => 'selesai',
        ]);
        $anggaran3 = Anggaran::create([
            'tenant_id' => $tenant->id,
            'acara_id' => $acara3->id,
            'total_anggaran' => 18000000,
        ]);
        Pengeluaran::create([
            'tenant_id' => $tenant->id,
            'anggaran_id' => $anggaran3->id,
            'kategori_pengeluaran_id' => $katExp[1]->id,
            'vendor_id' => $vendorList[1]->id ?? null,
            'deskripsi' => 'Pelunasan vendor & konsumsi acara',
            'jumlah' => 13200000,
            'tanggal_pengeluaran' => now()->subDays(20)->toDateString(),
        ]);
    }
}
