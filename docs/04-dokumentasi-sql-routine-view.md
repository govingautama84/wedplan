# DOKUMENTASI SQL — STORED PROCEDURE, FUNCTION, TRIGGER, DAN VIEW (`wedplan_db`)

Dokumen ini menjelaskan seluruh objek pemrograman basis data yang diimplementasikan pada migrasi `2026_01_01_000003_create_database_routines_and_views.php`.

---

## 1. Stored Functions

1. **`fn_total_biaya_pemesanan(p_tenant_id, p_pemesanan_id)`**
   - Menghitung total nominal dari `detail_pemesanan` berdasarkan `tenant_id` dan `pemesanan_id`. Jika baris detail belum tersedia, fallback ke harga paket pada `paket_wo` milik tenant yang sama.
2. **`fn_total_pembayaran(p_tenant_id, p_pemesanan_id)`**
   - Menjumlahkan kolom `jumlah` pada `pembayaran` yang berstatus terverifikasi (`'Sebagian Dibayar'` atau `'Lunas'`) untuk pemesanan dan tenant tertentu. Bukti bayar berstatus `'Menunggu Verifikasi'` atau `'Ditolak'` **tidak** dihitung.
3. **`fn_sisa_pembayaran(p_tenant_id, p_pemesanan_id)`**
   - Mengembalikan `GREATEST(0.00, total_harga - fn_total_pembayaran(...))` sehingga sisa tagihan selalu konsisten dan tidak pernah bernilai negatif.
4. **`fn_total_pengeluaran_acara(p_tenant_id, p_acara_id)`**
   - Menjumlahkan seluruh realisasi `pengeluaran` yang terhubung ke `anggaran` suatu `acara` pada `tenant_id` terkait.

---

## 2. Stored Procedures

1. **`sp_hitung_total_transaksi(p_tenant_id, p_pemesanan_id)`**
   - Memanggil `fn_total_biaya_pemesanan` dan menyelaraskan `pemesanan.total_harga`.
2. **`sp_tambah_pemesanan(...)`**
   - Memvalidasi keberadaan `klien` dan `paket_wo` pada `tenant_id` yang sama (`SIGNAL SQLSTATE '45000'` jika lintas tenant).
   - Menyisipkan record `pemesanan` baru dengan status awal `'Menunggu Konfirmasi'`, menyisipkan item paket ke `detail_pemesanan`, lalu memanggil `sp_hitung_total_transaksi`.
3. **`sp_update_status_pemesanan(p_tenant_id, p_pemesanan_id, p_status_baru, p_actor_id, p_catatan)`**
   - Mengatur variabel sesi `@wedplan_actor_id` dan `@wedplan_status_note`, lalu memperbarui status pemesanan milik tenant terkait.
4. **`sp_proses_pembayaran(p_tenant_id, p_pembayaran_id, p_keputusan, p_verified_by, p_catatan)`**
   - Memvalidasi kepemilikan `pembayaran` terhadap `p_tenant_id`.
   - Jika `p_keputusan = 'ditolak'`, mengubah status menjadi `'Ditolak'`.
   - Jika `p_keputusan = 'terverifikasi'`, mengevaluasi sisa tagihan menggunakan `fn_sisa_pembayaran` untuk menentukan status `'Sebagian Dibayar'` atau `'Lunas'`.

---

## 3. Triggers (Tanpa Efek Samping Ganda)

1. **`trg_pemesanan_after_insert`**: Mencatat status awal ke `riwayat_status_pemesanan` dan `audit_log` setiap pemesanan baru dibuat.
2. **`trg_pemesanan_after_update`**: Hanya berjalan jika `OLD.status_pemesanan <> NEW.status_pemesanan`; mencatat transisi status ke `riwayat_status_pemesanan` dan `audit_log`.
3. **`trg_pembayaran_after_update`**: Mencatat verifikasi/penolakan ke `audit_log`. Jika pembayaran terverifikasi membuat `fn_sisa_pembayaran <= 0`, trigger secara otomatis meningkatkan status pemesanan menjadi `'Dalam Persiapan'`.
4. **`trg_pengeluaran_after_insert`**: Mencatat aktivitas penambahan pengeluaran ke `audit_log`.

---

## 4. Database Views (Dengan Isolasi `tenant_id`)

Seluruh View mengekspos kolom `tenant_id` agar setiap pemanggilan dari Laravel **wajib** menyertakan filter `WHERE tenant_id = ?`:
1. `vw_rekap_pemesanan`
2. `vw_rekap_pembayaran`
3. `vw_rekap_pendapatan_tenant`
4. `vw_rekap_pengeluaran`
5. `vw_rekap_acara`
