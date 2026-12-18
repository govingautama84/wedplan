# DOKUMENTASI PENGUJIAN — WEDPLAN

Pengujian aplikasi WedPlan dilakukan dalam dua lapisan:
1. **Pengujian Otomatis Terintegrasi (PHPUnit + MySQL `wedplan_test`)** pada:
   - `tests/Feature/ExampleTest.php`
   - `tests/Unit/ExampleTest.php`
   - `tests/Feature/WedPlanMultiTenantTest.php`
   - `tests/Feature/WedPlanFullAuditTest.php`
2. **Pengujian Langsung di Browser (Desktop `1280×800` & Smartphone `375×812`)** pada server aktif `http://127.0.0.1:8000` dengan database `wedplan_db`.

---

## 1. Ringkasan Eksekusi PHPUnit Terakhir

Perintah eksekusi:
```powershell
php vendor/phpunit/phpunit/phpunit --testdox
```

Hasil: **`OK (14 tests, 181 assertions)`** (durasi `15.763s`).

| Test Case | Cakupan Pengujian | Hasil |
|---|---|---|
| `ExampleTest::test_the_application_returns_a_successful_response` | Landing page `/` memuat data WO Bandar Lampung | **PASS** |
| `WedPlanMultiTenantTest::test_role_based_login_and_dashboard_redirection` | Login & redirect 4 role (`super_admin`, `admin_wo`, `pegawai`, `klien`) | **PASS** |
| `WedPlanMultiTenantTest::test_tenant_registration_restricted_to_bandar_lampung_and_requires_superadmin_verification` | Penolakan kota non-Bandar Lampung, status `pending` (403), verifikasi `approved` oleh Super Admin (200) | **PASS** |
| `WedPlanMultiTenantTest::test_strict_multi_tenant_isolation_between_wo_a_and_wo_b` | WO A diblokir dari data WO B (404), Pegawai diblokir dari keuangan/profil WO (403), Super Admin diblokir dari rute operasional WO (403), Composite FK DB menolak insert lintas tenant | **PASS** |
| `WedPlanFullAuditTest::test_bidirectional_multi_tenant_isolation_wo_b_cannot_access_wo_a` | Isolasi dua arah: Admin WO B & Klien B1 diblokir dari seluruh data/invoice WO A (404) | **PASS** |
| `WedPlanMultiTenantTest::test_booking_payment_verification_procedures_functions_triggers_and_views` | `sp_tambah_pemesanan`, upload bukti (tidak langsung mengurangi tagihan), `sp_proses_pembayaran`, `fn_sisa_pembayaran`, `trg_pemesanan_after_insert`, `trg_pembayaran_after_update`, `vw_rekap_pemesanan` | **PASS** |
| `WedPlanFullAuditTest::test_auth_client_registration_and_password_reset_flow` | Registrasi klien + lupa password + reset password | **PASS** |
| `WedPlanFullAuditTest::test_super_admin_tenant_toggle_user_toggle_and_operational_restriction` | Aktivasi/nonaktif tenant & toggle user oleh Super Admin | **PASS** |
| `WedPlanFullAuditTest::test_full_crud_all_wo_modules_and_pegawai_execution` | CRUD Profil WO, Pegawai, Klien, Paket+Kategori, Vendor+Kategori, Pemesanan+Item+Dokumen+Status, Pembayaran (tolak/verifikasi), Acara+Rundown+Tugas, update Pegawai, Anggaran+Pengeluaran (`fn_total_pengeluaran_acara`, `trg_pengeluaran_after_insert`), Delete | **PASS** |
| `WedPlanFullAuditTest::test_database_transaction_rollback_and_all_five_views` | Rollback `DB::transaction()` saat exception + penolakan `sp_tambah_pemesanan` lintas tenant | **PASS** |
| `WedPlanFullAuditTest::test_all_five_database_views_return_tenant_scoped_rows` | Query `vw_rekap_pemesanan`, `vw_rekap_pembayaran`, `vw_rekap_pendapatan_tenant`, `vw_rekap_pengeluaran`, `vw_rekap_acara` terisolasi `tenant_id` | **PASS** |
| `WedPlanMultiTenantTest::test_admin_wo_crud_and_pdf_reports_work` | CRUD Klien/Paket/Vendor & ekspor PDF laporan (`application/pdf`) | **PASS** |
| `WedPlanMultiTenantTest::test_all_role_pages_render_without_errors` | Render HTTP 200 seluruh rute publik, Super Admin, Admin WO (termasuk 7 jenis laporan), Pegawai, Klien, dan Invoice PDF | **PASS** |

---

## 2. Ringkasan Verifikasi Browser & Responsivitas

- **Smartphone (`375×812`):**
  - `/`, `/login`, `/wo/dashboard`, `/wo/klien` (HTTP `200 OK`, `0` error console, `0` failed request).
  - Sidebar mobile hamburger membuka & menutup normal; modal `+ Tambah Klien` dan `Edit Klien` tampil pas di viewport `375px`; overflow horizontal pada `/wo/dashboard` diperbaiki sehingga `scrollWidth` card dan canvas pas `328px` / `278.7px`.
- **Desktop (`1280×800`):**
  - `/superadmin/dashboard` (Chart.js `Pertumbuhan Tenant WO`, sticky sidebar `height: 800px` tetap di `y: 0` saat scroll halaman `1464px`), `/superadmin/tenants` (tombol `Detail` & `Nonaktifkan` sejajar rapi).
  - `/pegawai/dashboard`, `/pegawai/tugas`, `/pegawai/acara` (`200 OK`, tanpa overflow).
  - `/klien/dashboard`, `/klien/wo`, `/klien/pemesanan` (`200 OK`, kolom tabel sejajar rapi).
