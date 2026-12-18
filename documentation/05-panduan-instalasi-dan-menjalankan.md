# PANDUAN INSTALASI DAN MENJALANKAN APLIKASI WEDPLAN

## 1. Kebutuhan Lingkungan
- **PHP:** 8.3+ (ekstensi `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `fileinfo`, `gd`, `intl`, `zip`)
- **Database:** MySQL 8.0+ atau MariaDB 10.4+ (XAMPP)
- **Dependency Manager:** Composer & Node.js / npm
- **Web Browser:** Chrome / Edge / Firefox modern

---

## 2. Langkah Instalasi Awal
1. Masuk ke direktori proyek:
   ```powershell
   cd C:\Users\USER\.gemini\antigravity\scratch\wedplan
   ```
2. Buat database di MySQL/MariaDB:
   ```sql
   CREATE DATABASE IF NOT EXISTS wedplan_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE IF NOT EXISTS wedplan_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Sesuaikan file `.env` (sudah terkonfigurasi untuk `wedplan_db` dengan user `root` tanpa password).
4. Instal dependensi PHP & frontend (jika belum):
   ```powershell
   composer install
   npm install
   npm run build
   ```
5. Jalankan key, storage link, migrasi, dan seeder demo:
   ```powershell
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```

---

## 3. Menjalankan Aplikasi (Cara Cepat Satu Klik)
Jalankan file **`start-wedplan.bat`** di folder proyek. Skrip ini otomatis:
1. Mengecek port MySQL `3306` dan menyalakan `mysqld.exe` XAMPP bila belum berjalan.
2. Membuka browser ke `http://127.0.0.1:8000`.
3. Menjalankan server Laravel (`php artisan serve --host=127.0.0.1 --port=8000`).

---

## 4. Kredensial Demo (Password: `WedPlan#2026`)
- **Super Admin:** `superadmin@wedplan.id`
- **Admin WO A (Siger Royal WO):** `admin@sigerroyal.id`
- **Pegawai WO A:** `pegawai1@sigerroyal.id`, `pegawai2@sigerroyal.id`
- **Klien WO A:** `klien1@example.com`, `klien2@example.com`, `klien3@example.com`
- **Admin WO B (Krakatau Bliss WO):** `admin@krakataubliss.id`
- **Pegawai WO B:** `pegawai1@krakataubliss.id`, `pegawai2@krakataubliss.id`
- **Klien WO B:** `klien.b1@example.com`, `klien.b2@example.com`, `klien.b3@example.com`
