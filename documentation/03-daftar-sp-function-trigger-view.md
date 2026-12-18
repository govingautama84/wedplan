# PEMROGRAMAN BASIS DATA — STORED PROCEDURE, FUNCTION, TRIGGER, DAN VIEW (`wedplan_db`)

Seluruh objek SQL berikut didefinisikan pada migrasi `database/migrations/2026_01_01_000003_create_database_routines_and_views.php` dan aktif pada database `wedplan_db`.

---

## 1. Daftar Stored Procedure

| No | Nama Procedure | Parameter | Fungsi & Logika Bisnis |
|---|---|---|---|
| 1 | `sp_tambah_pemesanan` | `IN p_tenant_id`, `IN p_klien_id`, `IN p_paket_wo_id`, `IN p_nomor_pemesanan`, `IN p_tanggal_acara`, `IN p_lokasi_acara`, `IN p_jumlah_tamu`, `IN p_catatan`, `IN p_actor_id`, `OUT p_pemesanan_id` | Memvalidasi kesesuaian `tenant_id` pada `klien` dan `paket_wo` (mengirim `SIGNAL SQLSTATE '45000'` jika lintas tenant), menyisipkan `pemesanan` baru berstatus `'Menunggu Konfirmasi'`, menyisipkan item paket ke `detail_pemesanan`, dan memanggil `sp_hitung_total_transaksi`. |
| 2 | `sp_hitung_total_transaksi` | `IN p_tenant_id`, `IN p_pemesanan_id` | Menghitung ulang total biaya melalui `fn_total_biaya_pemesanan` dan memperbarui kolom `pemesanan.total_harga`. |
| 3 | `sp_update_status_pemesanan` | `IN p_tenant_id`, `IN p_pemesanan_id`, `IN p_status_baru`, `IN p_actor_id`, `IN p_catatan` | Mengatur variabel sesi `@wedplan_actor_id` dan `@wedplan_status_note` lalu memperbarui `status_pemesanan` milik tenant tersebut. |
| 4 | `sp_proses_pembayaran` | `IN p_tenant_id`, `IN p_pembayaran_id`, `IN p_keputusan`, `IN p_verified_by`, `IN p_catatan` | Memvalidasi kepemilikan `pembayaran` pada `p_tenant_id`. Jika `'ditolak'`, status menjadi `'Ditolak'`. Jika `'terverifikasi'`, mengevaluasi sisa tagihan dengan `fn_sisa_pembayaran` untuk menetapkan `'Sebagian Dibayar'` atau `'Lunas'`. |

---

## 2. Daftar Function

| No | Nama Function | Parameter | Return | Fungsi |
|---|---|---|---|---|
| 1 | `fn_total_biaya_pemesanan` | `(p_tenant_id, p_pemesanan_id)` | `DECIMAL(15,2)` | Menjumlahkan `detail_pemesanan.subtotal` untuk tenant & pemesanan terkait (fallback ke harga paket di `paket_wo` jika detail kosong). |
| 2 | `fn_total_pembayaran` | `(p_tenant_id, p_pemesanan_id)` | `DECIMAL(15,2)` | Menjumlahkan `pembayaran.jumlah` yang sudah berstatus terverifikasi (`'Sebagian Dibayar'`, `'Lunas'`). |
| 3 | `fn_sisa_pembayaran` | `(p_tenant_id, p_pemesanan_id)` | `DECIMAL(15,2)` | Mengembalikan `GREATEST(0.00, total_harga - fn_total_pembayaran(p_tenant_id, p_pemesanan_id))`. |
| 4 | `fn_total_pengeluaran_acara` | `(p_tenant_id, p_acara_id)` | `DECIMAL(15,2)` | Menjumlahkan seluruh realisasi `pengeluaran.jumlah` yang terhubung ke `anggaran` acara pada tenant terkait. |

---

## 3. Daftar Trigger

| No | Nama Trigger | Event & Timing | Tabel | Fungsi |
|---|---|---|---|---|
| 1 | `trg_pemesanan_after_insert` | `AFTER INSERT` | `pemesanan` | Mencatat status awal ke `riwayat_status_pemesanan` dan entri `CREATE_PEMESANAN` ke `audit_log`. |
| 2 | `trg_pemesanan_after_update` | `AFTER UPDATE` | `pemesanan` | Berjalan hanya jika `OLD.status_pemesanan <> NEW.status_pemesanan`; mencatat riwayat status dan entri `UPDATE_STATUS_PEMESANAN` ke `audit_log`. |
| 3 | `trg_pembayaran_after_update` | `AFTER UPDATE` | `pembayaran` | Mencatat `UPDATE_STATUS_PEMBAYARAN` ke `audit_log` dan jika pembayaran terverifikasi membuat `fn_sisa_pembayaran <= 0`, otomatis menaikkan status pemesanan menjadi `'Dalam Persiapan'`. |
| 4 | `trg_pengeluaran_after_insert` | `AFTER INSERT` | `pengeluaran` | Mencatat `CREATE_PENGELUARAN` ke `audit_log` setiap pengeluaran baru ditambahkan. |

---

## 4. Daftar View

Seluruh View selalu mengekspose kolom `tenant_id` untuk wajib difilter `WHERE tenant_id = ?` di level query aplikasi:

| No | Nama View | Sumber Data | Kegunaan |
|---|---|---|---|
| 1 | `vw_rekap_pemesanan` | `pemesanan`, `tenants`, `klien`, `paket_wo` + `fn_total_pembayaran`, `fn_sisa_pembayaran` | Rekap pemesanan lengkap per tenant beserta total terbayar dan sisa tagihan. |
| 2 | `vw_rekap_pembayaran` | `pembayaran`, `pemesanan`, `klien` | Rekap transaksi pembayaran per tenant. |
| 3 | `vw_rekap_pendapatan_tenant` | `pembayaran`, `tenants` | Agregasi pendapatan terverifikasi per bulan per tenant (digunakan pada Chart.js dashboard & laporan). |
| 4 | `vw_rekap_pengeluaran` | `pengeluaran`, `anggaran`, `acara`, `kategori_pengeluaran`, `vendor` | Rekap rincian pengeluaran acara per kategori dan vendor. |
| 5 | `vw_rekap_acara` | `acara`, `pemesanan`, `klien`, `anggaran`, `rundown_acara` + `fn_total_pengeluaran_acara` | Rekap jadwal acara, progres rundown, pagu anggaran, realisasi pengeluaran, dan sisa anggaran. |
