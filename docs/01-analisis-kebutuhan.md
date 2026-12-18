# TAHAP 1 — ANALISIS KEBUTUHAN SISTEM WEDPLAN

**Judul Akademik:** Pengembangan Sistem Informasi Manajemen Wedding Organizer Berbasis Web dengan Arsitektur Multi-Tenant di Kota Bandar Lampung  
**Nama Aplikasi:** WedPlan — Wedding Organizer Management System  
**Wilayah Operasional:** Kota Bandar Lampung, Provinsi Lampung, Indonesia  

---

## 1. Analisis Masalah

Perusahaan Wedding Organizer (WO) di Kota Bandar Lampung menghadapi beberapa kendala operasional utama:
1. **Pengelolaan Data Terfragmentasi:** Banyak WO masih menggunakan spreadsheet, catatan manual, dan aplikasi pesan instan untuk mencatat data klien, jadwal acara, vendor, serta pembayaran sehingga berisiko duplikasi dan kehilangan data.
2. **Kurangnya Transparansi Pembayaran & Anggaran:** Klien sulit memantau status tagihan, verifikasi bukti transfer DP/pelunasan, dan rincian progres persiapan acara; sementara pemilik WO kesulitan melacak margin anggaran vs pengeluaran aktual per acara.
3. **Ketidakpastian Koordinasi Tugas & Rundown:** Tim lapangan (pegawai WO) sering tidak memiliki akses terpusat ke rundown acara dan daftar tugas yang menjadi tanggung jawabnya.
4. **Efisiensi Platform Digital Daerah:** Membangun sistem terpisah untuk masing-masing WO di Bandar Lampung membutuhkan biaya infrastruktur dan pemeliharaan tinggi. Pendekatan **Multi-Tenant (Shared Database – Shared Schema)** memungkinkan banyak perusahaan WO beroperasi dalam satu platform dengan isolasi data yang ketat.

---

## 2. Identifikasi Pengguna (Aktor)

| No | Aktor | Ruang Lingkup | Tanggung Jawab Utama |
|---|---|---|---|
| 1 | **Super Admin** | Platform Global | Mengelola platform WedPlan, memverifikasi pendaftaran WO di Bandar Lampung, mengaktifkan/menonaktifkan tenant, mengelola pengguna platform, memantau audit log & statistik agregat tanpa memodifikasi transaksi operasional tenant. |
| 2 | **Admin WO** | Single Tenant (WO) | Mengelola profil perusahaan, pegawai, klien, paket pernikahan, kategori layanan, vendor, pemesanan, acara & rundown, verifikasi pembayaran, anggaran, pengeluaran, dan laporan keuangan tenant. |
| 3 | **Pegawai WO** | Single Tenant (WO) | Melihat jadwal acara, melihat tugas yang ditugaskan, melihat detail acara terkait, memperbarui progres persiapan dan status tugas sesuai kewenangan tanpa akses pengaturan perusahaan maupun laporan keuangan. |
| 4 | **Klien** | Lintas Publik → Pemesanan Pribadi | Melihat direktori WO terverifikasi di Bandar Lampung, melihat detail paket, melakukan pemesanan, mengirim informasi acara, mengunggah bukti pembayaran, melihat status tagihan/riwayat pembayaran, dan memantau jadwal acara miliknya sendiri. |

---

## 3. Kebutuhan Fungsional

1. **Autentikasi & Otorisasi (RBAC + Multi-Tenant):** Registrasi Klien, Registrasi Tenant WO (khusus Bandar Lampung), Login, Logout, Lupa & Reset Password, proteksi middleware autentikasi, role, dan isolasi tenant.
2. **Manajemen Tenant (Super Admin & Admin WO):** Pendaftaran WO, verifikasi (Menunggu / Disetujui / Ditolak), aktivasi/nonaktif tenant, pembaruan profil dan logo perusahaan.
3. **Dashboard Berbasis Peran:** Statistik real-time dari MySQL untuk Super Admin (pertumbuhan tenant, aktivitas), Admin WO (pendapatan, pengeluaran, grafik bulanan, jadwal terdekat), Pegawai (daftar tugas & acara), dan Klien (status pesanan & tagihan).
4. **Manajemen Klien, Paket, & Vendor (Per Tenant):** CRUD lengkap dengan pencarian, filter, paginasi, upload foto paket, dan kategorisasi layanan.
5. **Manajemen Pemesanan & Riwayat Status:** Klien memesan paket WO; sistem menghitung total harga melalui Stored Procedure/Function DB, mencatat transaksi, dan merekam setiap perubahan status secara otomatis.
6. **Manajemen Acara, Rundown, & Tugas Pegawai:** Pembuatan jadwal acara, rundown kronologis (Persiapan venue, Dekorasi, Akad, Resepsi, Penutupan), serta penugasan dan pembaruan progres pegawai.
7. **Manajemen Pembayaran (Transactional):** Pembuatan tagihan, unggah bukti transfer oleh klien, verifikasi oleh Admin WO (DP, Bertahap, Pelunasan), kalkulasi sisa tagihan via DB Function, dan jaminan ACID melalui Database Transaction.
8. **Manajemen Anggaran & Pengeluaran:** Penetapan pagu anggaran per acara, pencatatan realisasi pengeluaran berkategori, serta kalkulasi sisa anggaran.
9. **Laporan & Ekspor PDF:** Laporan klien, paket, pemesanan, pembayaran, pendapatan, pengeluaran, dan anggaran dengan filter tanggal/status serta cetak/unduh PDF.

---

## 4. Kebutuhan Non-Fungsional

1. **Keamanan & Isolasi Multi-Tenant:** Isolasi tenant ditegakkan pada level database (`tenant_id` + Composite Foreign Key), Eloquent Global Scope, middleware, dan validasi kepemilikan URL/ID agar Tenant A tidak pernah bisa membaca atau memodifikasi data Tenant B.
2. **Integritas Data Transaksional:** Menggunakan InnoDB MySQL/MariaDB dengan `DB::transaction()`, Stored Procedure, Function, Trigger, dan View.
3. **Usabilitas & Responsivitas:** Antarmuka *Modern Elegant Wedding Management Dashboard* (Soft Ivory, Champagne, Dusty Rose, Warm Beige, Deep Burgundy) responsif untuk Desktop, Laptop, Tablet, dan Smartphone.
4. **Keamanan Aplikasi:** Password hashing (`bcrypt`), CSRF token, validasi server-side, proteksi SQL Injection (PDO prepared statements), XSS escaping Blade, validasi MIME & batas ukuran unggahan (maks. 2 MB), serta Audit Log.

---

## 5. Analisis Proses Bisnis

1. **Onboarding Tenant WO:** Pemilik WO mendaftar dengan alamat Kota Bandar Lampung → status `pending` → Super Admin memverifikasi → status `approved` & `is_active = true` → Admin WO dapat mengatur paket, vendor, dan pegawai.
2. **Siklus Pemesanan hingga Pelunasan:**
   - Klien memilih WO terverifikasi di Bandar Lampung → memilih Paket Pernikahan → mengisi form pemesanan (tanggal acara, lokasi, jumlah tamu, catatan).
   - Sistem mengeksekusi Stored Procedure penambahan pemesanan di dalam Transaction → status awal `Menunggu Konfirmasi` → Trigger/riwayat mencatat status awal.
   - Admin WO mengonfirmasi pemesanan (`Dikonfirmasi` / `Menunggu Pembayaran`) dan membuat Acara serta Rundown.
   - Klien mengunggah bukti pembayaran (`Menunggu Verifikasi`) → Admin WO memeriksa mutasi lalu memverifikasi (`Sebagian Dibayar` / `Lunas`) atau menolak (`Ditolak`). Pembayaran **tidak pernah** otomatis dianggap lunas hanya karena file bukti diunggah.
   - Pegawai menjalankan tugas persiapan acara & memperbarui progres rundown hingga acara `Selesai`.
3. **Pengelolaan Anggaran Acara:** Admin WO menetapkan anggaran acara → mencatat pengeluaran per kategori → Function database menghitung total pengeluaran dan sisa anggaran secara konsisten.

---

## 6. Use Case Diagram

```mermaid
flowchart LR
    SA(["Super Admin"])
    AWO(["Admin WO"])
    PEG(["Pegawai WO"])
    KL(["Klien"])

    subgraph WedPlan Platform
        UC1["Verifikasi & Kelola Tenant WO"]
        UC2["Lihat Statistik & Audit Log Global"]
        UC3["Kelola Profil WO & Pegawai"]
        UC4["Kelola Klien, Paket & Vendor"]
        UC5["Kelola Pemesanan & Verifikasi Bayar"]
        UC6["Kelola Acara, Rundown & Anggaran"]
        UC7["Lihat & Ekspor Laporan PDF"]
        UC8["Lihat Jadwal & Update Progres Tugas"]
        UC9["Cari WO Bandar Lampung & Pesan Paket"]
        UC10["Unggah Bukti Bayar & Pantau Acara"]
    end

    SA --> UC1
    SA --> UC2
    AWO --> UC3
    AWO --> UC4
    AWO --> UC5
    AWO --> UC6
    AWO --> UC7
    PEG --> UC8
    KL --> UC9
    KL --> UC10
```

---

## 7. Batasan Sistem

1. Layanan pendaftaran tenant dibatasi secara validasi server-side hanya untuk perusahaan Wedding Organizer yang berlokasi di **Kota Bandar Lampung**.
2. Satu akun Admin WO dan Pegawai WO terikat secara eksklusif pada satu `tenant_id`.
3. Klien tidak terikat pada satu tenant untuk login, tetapi setiap transaksi pemesanan terikat ke satu `tenant_id` WO tertentu dan Klien hanya dapat melihat/mengelola pemesanan miliknya (`user_id` / `klien_id` milik sendiri).
4. Mata uang yang digunakan adalah Rupiah (IDR).
