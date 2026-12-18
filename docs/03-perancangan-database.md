# TAHAP 3 — PERANCANGAN DATABASE WEDPLAN (`wedplan_db`)

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    tenants ||--o{ users : "memiliki"
    roles ||--o{ users : "menetapkan"
    roles ||--o{ role_permissions : "punya"
    permissions ||--o{ role_permissions : "terhubung"

    tenants ||--o{ pegawai : "memiliki"
    users ||--o| pegawai : "akun"
    tenants ||--o{ klien : "memiliki"
    users ||--o{ klien : "akun_klien"

    tenants ||--o{ kategori_paket : "memiliki"
    kategori_paket ||--o{ paket_wo : "mengkategorikan"
    tenants ||--o{ paket_wo : "menawarkan"

    tenants ||--o{ kategori_vendor : "memiliki"
    kategori_vendor ||--o{ vendor : "mengkategorikan"
    tenants ||--o{ vendor : "bermitra"

    tenants ||--o{ pemesanan : "menerima"
    klien ||--o{ pemesanan : "memesan"
    paket_wo ||--o{ pemesanan : "dipilih"
    pemesanan ||--o{ detail_pemesanan : "rincian"
    vendor ||--o{ detail_pemesanan : "terlibat"

    pemesanan ||--o| acara : "menjadi"
    acara ||--o{ rundown_acara : "memiliki"
    acara ||--o{ tugas_pegawai : "memiliki"
    pegawai ||--o{ tugas_pegawai : "ditugaskan"

    pemesanan ||--o{ pembayaran : "tagihan_bayar"
    pemesanan ||--o{ dokumen_pemesanan : "berkas"
    pemesanan ||--o{ riwayat_status_pemesanan : "jejak_status"

    acara ||--o| anggaran : "pagu_anggaran"
    tenants ||--o{ kategori_pengeluaran : "memiliki"
    anggaran ||--o{ pengeluaran : "realisasi"
    kategori_pengeluaran ||--o{ pengeluaran : "kategori"

    tenants ||--o{ audit_log : "jejak_aktivitas"
    users ||--o{ audit_log : "aktor"
```

---

## 2. Normalisasi Database (Hingga 3NF)

1. **1NF (First Normal Form):** Seluruh kolom bersifat atomik (tidak ada nilai majemuk dalam satu sel). Detail item paket/vendor tambahan dipisahkan ke `detail_pemesanan`, fasilitas terstruktur atau tabel terkait, serta histori status dipisahkan ke `riwayat_status_pemesanan`.
2. **2NF (Second Normal Form):** Seluruh atribut non-key bergantung sepenuhnya pada Primary Key. Atribut paket (`harga`, `kapasitas_tamu`) disimpan pada `paket_wo`, sementara nilai transaksi pada saat pemesanan (`harga_satuan`, `subtotal`) disimpan di `detail_pemesanan` dan `pemesanan` agar perubahan harga paket di masa depan tidak merusak histori transaksi.
3. **3NF (Third Normal Form):** Tidak ada ketergantungan transitif. Data kategori paket (`kategori_paket`), kategori vendor (`kategori_vendor`), kategori pengeluaran (`kategori_pengeluaran`), serta role/permission (`roles`, `permissions`, `role_permissions`) dipisah ke tabel referensi masing-masing.

---

## 3. Strategi Multi-Tenant & Composite Foreign Key

- **Tabel Global (Shared Platform):** `roles`, `permissions`, `role_permissions`, `tenants`, `users` (`tenant_id` nullable untuk `super_admin` dan `klien` platform).
- **Tabel Operasional Terisolasi (`tenant_id` NOT NULL):** `klien`, `pegawai`, `kategori_paket`, `paket_wo`, `kategori_vendor`, `vendor`, `pemesanan`, `detail_pemesanan`, `acara`, `rundown_acara`, `tugas_pegawai`, `pembayaran`, `anggaran`, `kategori_pengeluaran`, `pengeluaran`, `dokumen_pemesanan`, `riwayat_status_pemesanan`.
- **Composite Unique Index & Composite Foreign Key:** Setiap tabel induk operasional memiliki index `UNIQUE (tenant_id, id)` sehingga tabel anak memiliki `FOREIGN KEY (tenant_id, parent_id) REFERENCES parent(tenant_id, id)`. Dengan cara ini, **MySQL/MariaDB secara fisik menolak** jika ada baris anak yang mencoba menunjuk induk dari tenant berbeda.

---

## 4. Kamus Data (23 Tabel)

| No | Nama Tabel | PK | Kolom Kunci & Tipe Data Utama | Keterangan |
|---|---|---|---|---|
| 1 | `tenants` | `id` | `nama_perusahaan`, `slug` (UNIQUE), `alamat`, `kota` (Bandar Lampung), `no_telepon`, `email` (UNIQUE), `nama_pemilik`, `status_verifikasi` (`pending`/`approved`/`rejected`), `is_active` | Data perusahaan WO |
| 2 | `roles` | `id` | `kode` (UNIQUE: `super_admin`,`admin_wo`,`pegawai`,`klien`), `nama_role`, `deskripsi` | Master peran pengguna |
| 3 | `permissions` | `id` | `kode` (UNIQUE), `nama_permission`, `modul` | Master hak akses granular |
| 4 | `role_permissions` | `id` | `role_id` (FK), `permission_id` (FK), UNIQUE(`role_id`,`permission_id`) | Relasi M:N role-permission |
| 5 | `users` | `id` | `tenant_id` (FK nullable), `role_id` (FK), `name`, `email` (UNIQUE), `password`, `no_telepon`, `is_active` | Akun autentikasi |
| 6 | `klien` | `id` | `tenant_id` (FK), `user_id` (FK nullable), `nama`, `email`, `no_telepon`, `alamat`, `catatan` | Profil klien per tenant |
| 7 | `pegawai` | `id` | `tenant_id` (FK), `user_id` (FK nullable), `nama`, `jabatan`, `no_telepon`, `email`, `status_aktif` | Staf WO per tenant |
| 8 | `kategori_paket` | `id` | `tenant_id` (FK), `nama_kategori`, `deskripsi` | Kategori paket WO |
| 9 | `paket_wo` | `id` | `tenant_id` (FK), `kategori_paket_id` (CFK), `nama_paket`, `deskripsi`, `harga` (DECIMAL 15,2), `kapasitas_tamu`, `fasilitas` (TEXT), `foto`, `status_tersedia` | Paket pernikahan WO |
| 10 | `kategori_vendor` | `id` | `tenant_id` (FK), `nama_kategori`, `deskripsi` | Kategori vendor |
| 11 | `vendor` | `id` | `tenant_id` (FK), `kategori_vendor_id` (CFK), `nama_vendor`, `kontak`, `alamat`, `deskripsi`, `tarif` (DECIMAL 15,2), `status_kerjasama` | Mitra vendor per tenant |
| 12 | `pemesanan` | `id` | `tenant_id` (FK), `nomor_pemesanan` (UNIQUE), `klien_id` (CFK), `paket_wo_id` (CFK), `tanggal_acara`, `lokasi_acara`, `jumlah_tamu`, `catatan`, `total_harga` (DECIMAL 15,2), `status_pemesanan` | Header pemesanan |
| 13 | `detail_pemesanan` | `id` | `tenant_id` (FK), `pemesanan_id` (CFK), `vendor_id` (CFK nullable), `nama_item`, `tipe_item` (`paket`/`vendor`/`tambahan`), `qty`, `harga_satuan`, `subtotal` | Rincian item & vendor pesanan |
| 14 | `acara` | `id` | `tenant_id` (FK), `pemesanan_id` (CFK UNIQUE), `nama_acara`, `tanggal_acara`, `waktu_mulai`, `waktu_selesai`, `lokasi`, `catatan`, `status_acara` | Jadwal acara terkonfirmasi |
| 15 | `rundown_acara` | `id` | `tenant_id` (FK), `acara_id` (CFK), `pegawai_id` (CFK nullable), `waktu_mulai`, `waktu_selesai`, `nama_kegiatan`, `deskripsi`, `progres` (`belum_mulai`/`berjalan`/`selesai`), `urutan` | Susunan acara & progres |
| 16 | `tugas_pegawai` | `id` | `tenant_id` (FK), `acara_id` (CFK), `pegawai_id` (CFK), `judul_tugas`, `deskripsi`, `batas_waktu`, `status_tugas` (`pending`/`dikerjakan`/`selesai`), `catatan_progres` | Penugasan staf lapangan |
| 17 | `pembayaran` | `id` | `tenant_id` (FK), `pemesanan_id` (CFK), `kode_pembayaran` (UNIQUE), `jenis_pembayaran` (`DP`/`Pembayaran Bertahap`/`Pelunasan`), `jumlah` (DECIMAL 15,2), `tanggal_bayar`, `metode_pembayaran`, `bukti_pembayaran`, `status_pembayaran`, `verified_by`, `verified_at`, `catatan_verifikasi` | Tagihan & pembayaran |
| 18 | `anggaran` | `id` | `tenant_id` (FK), `acara_id` (CFK UNIQUE), `total_anggaran` (DECIMAL 15,2), `catatan` | Pagu anggaran per acara |
| 19 | `kategori_pengeluaran` | `id` | `tenant_id` (FK), `nama_kategori`, `deskripsi` | Kategori biaya operasional |
| 20 | `pengeluaran` | `id` | `tenant_id` (FK), `anggaran_id` (CFK), `kategori_pengeluaran_id` (CFK), `vendor_id` (CFK nullable), `deskripsi`, `jumlah` (DECIMAL 15,2), `tanggal_pengeluaran`, `bukti_pengeluaran` | Realisasi pengeluaran |
| 21 | `dokumen_pemesanan` | `id` | `tenant_id` (FK), `pemesanan_id` (CFK), `nama_dokumen`, `jenis_dokumen`, `path_file`, `uploaded_by` | Dokumen kontrak/pendukung |
| 22 | `riwayat_status_pemesanan` | `id` | `tenant_id` (FK), `pemesanan_id` (CFK), `status_sebelumnya`, `status_baru`, `catatan`, `diubah_oleh` | Histori status pemesanan |
| 23 | `audit_log` | `id` | `tenant_id` (FK nullable), `user_id` (FK nullable), `aksi`, `tabel_terkait`, `record_id`, `data_lama` (JSON), `data_baru` (JSON), `ip_address` | Log audit sistem |

*(Catatan: `CFK` = Composite Foreign Key menyertakan `tenant_id` untuk menjamin isolasi antar-tenant).*

---

## 5. Rancangan Program Basis Data (Stored Procedure, Function, Trigger, View)

1. **Functions:**
   - `fn_total_biaya_pemesanan(p_tenant_id, p_pemesanan_id)`: Menghitung total biaya pemesanan dari `detail_pemesanan` (atau harga paket dasar jika detail belum ada).
   - `fn_total_pembayaran(p_tenant_id, p_pemesanan_id)`: Menjumlahkan pembayaran yang berstatus valid (`Sebagian Dibayar` / `Lunas` / terverifikasi).
   - `fn_sisa_pembayaran(p_tenant_id, p_pemesanan_id)`: Menghitung `GREATEST(0, total_harga - fn_total_pembayaran(...))`.
   - `fn_total_pengeluaran_acara(p_tenant_id, p_acara_id)`: Menghitung total realisasi `pengeluaran` untuk acara tertentu.
2. **Stored Procedures:**
   - `sp_tambah_pemesanan(...)`: Membuat pemesanan baru + item detail paket, memvalidasi kesesuaian `tenant_id` klien dan paket, dan menghitung `total_harga`.
   - `sp_proses_pembayaran(...)`: Memverifikasi atau menolak pembayaran, menghitung akumulasi terverifikasi dengan `fn_total_pembayaran`, dan menyelaraskan status pemesanan/pembayaran.
   - `sp_hitung_total_transaksi(p_tenant_id, p_pemesanan_id)`: Menghitung ulang `total_harga` pada `pemesanan` berdasarkan `detail_pemesanan`.
   - `sp_update_status_pemesanan(p_tenant_id, p_pemesanan_id, p_status_baru, p_user_id, p_catatan)`: Memperbarui status pemesanan dengan validasi tenant.
3. **Triggers:**
   - `trg_pemesanan_after_insert`: Mencatat status awal ke `riwayat_status_pemesanan` dan `audit_log`.
   - `trg_pemesanan_after_update`: Mencatat perubahan `status_pemesanan` ke `riwayat_status_pemesanan` dan `audit_log` ketika status berubah.
   - `trg_pembayaran_after_update`: Ketika status pembayaran diverifikasi/ditolak, mencatat ke `audit_log` dan memperbarui `pemesanan.status_pemesanan` secara terkoordinasi tanpa efek ganda.
   - `trg_pengeluaran_after_insert`: Mencatat entri `audit_log` saat pengeluaran dicatat.
4. **Views (Selalu Memuat `tenant_id` untuk Isolasi Query):**
   - `vw_rekap_pemesanan`: Rekap pemesanan + nama klien + paket + total bayar + sisa tagihan (dengan `tenant_id`).
   - `vw_rekap_pembayaran`: Rekap pembayaran per transaksi dan tenant.
   - `vw_rekap_pendapatan_tenant`: Agregasi pendapatan terverifikasi per tenant per bulan.
   - `vw_rekap_pengeluaran`: Rekap pengeluaran acara per kategori dan tenant.
   - `vw_rekap_acara`: Rekap jadwal acara, total rundown selesai, pagu anggaran, dan total pengeluaran (dengan `tenant_id`).
