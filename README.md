# WedPlan — Wedding Organizer Management System

**Judul Akademik:**  
Pengembangan Sistem Informasi Manajemen Wedding Organizer Berbasis Web dengan Arsitektur Multi-Tenant di Kota Bandar Lampung.

**WedPlan** adalah aplikasi web full-stack berbasis **Laravel** dan **MySQL/MariaDB** dengan arsitektur **Multi-Tenant (Shared Database – Shared Schema)** untuk mengelola operasional perusahaan Wedding Organizer di Kota Bandar Lampung.

---

## Fitur Utama

### 1. Arsitektur & Isolasi Multi-Tenant
- **Shared Database – Shared Schema** menggunakan kolom `tenant_id` di seluruh tabel operasional.
- **Isolasi Berlapis:**
  - Middleware `ResolveTenant` memverifikasi tenant aktif & terverifikasi pada setiap request staf WO.
  - Eloquent Global Scope (`TenantScope`) & trait `BelongsToTenant` mengisolasi seluruh query dan mencegah modifikasi lintas tenant.
  - Validasi kepemilikan Foreign Key lintas tenant (`Rule::exists(...)->where('tenant_id', $tenantId)`).
  - **Composite Foreign Key** `(tenant_id, parent_id)` di tingkat database InnoDB mencegah keterkaitan data lintas tenant secara fisik.

### 2. Empat Hak Akses Pengguna (RBAC)
1. **Super Admin:** Dashboard platform global, grafik pertumbuhan tenant, verifikasi pendaftaran WO Bandar Lampung (`approved`/`rejected`), aktivasi/penonaktifan tenant, manajemen pengguna platform, dan audit log global.
2. **Admin WO:** Dashboard perusahaan dengan grafik pendapatan vs pengeluaran (Chart.js), manajemen profil WO, pegawai, klien, paket pernikahan, kategori layanan, vendor, pemesanan, acara & rundown, tugas pegawai, verifikasi pembayaran, anggaran & pengeluaran, serta laporan & ekspor PDF.
3. **Pegawai WO:** Dashboard tugas, jadwal acara yang ditugaskan, pembaruan progres persiapan rundown dan status tugas tanpa akses keuangan maupun pengaturan perusahaan.
4. **Klien:** Registrasi & login, direktori WO terverifikasi di Bandar Lampung, pemesanan paket pernikahan, unggah bukti pembayaran (status *Menunggu Verifikasi* hingga diverifikasi Admin WO), riwayat tagihan, jadwal acara, dan unduh Invoice PDF.

### 3. Pemrograman Basis Data (`wedplan_db`)
Implementasi lengkap terdapat pada migrasi [`2026_01_01_000003_create_database_routines_and_views.php`](database/migrations/2026_01_01_000003_create_database_routines_and_views.php) dan dokumentasi [`docs/04-dokumentasi-sql-routine-view.md`](docs/04-dokumentasi-sql-routine-view.md):
- **Stored Procedures:** `sp_tambah_pemesanan`, `sp_proses_pembayaran`, `sp_hitung_total_transaksi`, `sp_update_status_pemesanan`
- **Functions:** `fn_total_biaya_pemesanan`, `fn_total_pembayaran`, `fn_sisa_pembayaran`, `fn_total_pengeluaran_acara`
- **Triggers:** `trg_pemesanan_after_insert`, `trg_pemesanan_after_update`, `trg_pembayaran_after_update`, `trg_pengeluaran_after_insert`
- **Views:** `vw_rekap_pemesanan`, `vw_rekap_pembayaran`, `vw_rekap_pendapatan_tenant`, `vw_rekap_pengeluaran`, `vw_rekap_acara`

---

## Dokumentasi Proyek

- [Tahap 1 — Analisis Kebutuhan](docs/01-analisis-kebutuhan.md)
- [Tahap 2 — Perancangan Sistem](docs/02-perancangan-sistem.md)
- [Tahap 3 — Perancangan Database & ERD](docs/03-perancangan-database.md)
- [Tahap 5 — Dokumentasi SQL (SP, Function, Trigger, View)](docs/04-dokumentasi-sql-routine-view.md)

---

## Akun Demo Pengujian (Lokal)

Kata sandi seluruh akun demo: **`WedPlan#2026`**

| Role | Tenant | Email |
|---|---|---|
| Super Admin | Platform Global | `superadmin@wedplan.id` |
| Admin WO A | Siger Royal Wedding Organizer | `admin@sigerroyal.id` |
| Pegawai 1 WO A | Siger Royal Wedding Organizer | `pegawai1@sigerroyal.id` |
| Pegawai 2 WO A | Siger Royal Wedding Organizer | `pegawai2@sigerroyal.id` |
| Klien 1 WO A | Aldi & Citra | `klien1@example.com` |
| Admin WO B | Krakatau Bliss Wedding Organizer | `admin@krakataubliss.id` |
| Pegawai 1 WO B | Krakatau Bliss Wedding Organizer | `pegawai1@krakataubliss.id` |
| Klien 1 WO B | Hendra & Tania | `klien.b1@example.com` |

*(Tersedia juga 1 tenant status `pending`: **Tapis Elegance Organizer** untuk menguji alur verifikasi Super Admin).*

---

## Cara Instalasi & Menjalankan Secara Lokal

1. **Prasyarat:** PHP 8.3+, Composer, MySQL 8 / MariaDB 10.4+, Node.js & npm.
2. **Buat database MySQL:**
   ```sql
   CREATE DATABASE wedplan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE wedplan_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. **Konfigurasi Environment:**
   Salin `.env.example` menjadi `.env`, sesuaikan kredensial MySQL (`DB_DATABASE=wedplan_db`).
4. **Instal Dependensi & Build Frontend:**
   ```bash
   composer install
   npm install
   npm run build
   ```
5. **Key, Storage Link, Migrasi & Seeder:**
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```
6. **Jalankan Server:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.
7. **Menjalankan Pengujian Otomatis:**
   ```bash
   php vendor/phpunit/phpunit/phpunit
   ```
