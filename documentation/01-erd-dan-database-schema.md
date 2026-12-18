# ERD & DATABASE SCHEMA — WEDPLAN (`wedplan_db`)

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    tenants ||--o{ users : "memiliki"
    roles ||--o{ users : "menetapkan"
    roles ||--o{ role_permissions : "memiliki"
    permissions ||--o{ role_permissions : "terhubung"

    tenants ||--o{ klien : "memiliki"
    users ||--o| klien : "akun_klien"
    tenants ||--o{ pegawai : "memiliki"
    users ||--o| pegawai : "akun_pegawai"

    tenants ||--o{ kategori_paket : "memiliki"
    kategori_paket ||--o{ paket_wo : "mengkategorikan"
    tenants ||--o{ paket_wo : "menawarkan"

    tenants ||--o{ kategori_vendor : "memiliki"
    kategori_vendor ||--o{ vendor : "mengkategorikan"
    tenants ||--o{ vendor : "bermitra"

    tenants ||--o{ pemesanan : "menerima"
    klien ||--o{ pemesanan : "melakukan"
    paket_wo ||--o{ pemesanan : "dipilih"
    pemesanan ||--o{ detail_pemesanan : "rincian"
    vendor ||--o{ detail_pemesanan : "item_vendor"

    pemesanan ||--o| acara : "menjadi"
    acara ||--o{ rundown_acara : "jadwal"
    pegawai ||--o{ rundown_acara : "penanggung_jawab"
    acara ||--o{ tugas_pegawai : "daftar_tugas"
    pegawai ||--o{ tugas_pegawai : "ditugaskan"

    pemesanan ||--o{ pembayaran : "tagihan_pembayaran"
    pemesanan ||--o{ dokumen_pemesanan : "berkas"
    pemesanan ||--o{ riwayat_status_pemesanan : "riwayat"

    acara ||--o| anggaran : "pagu_biaya"
    tenants ||--o{ kategori_pengeluaran : "memiliki"
    anggaran ||--o{ pengeluaran : "realisasi"
    kategori_pengeluaran ||--o{ pengeluaran : "kategori"
    vendor ||--o{ pengeluaran : "dibayarkan_ke"

    tenants ||--o{ audit_log : "jejak_audit"
    users ||--o{ audit_log : "pelaku"
```

---

## 2. Database Schema & Isolasi Multi-Tenant

WedPlan menggunakan arsitektur **Shared Database – Shared Schema** pada engine **InnoDB** (`utf8mb4_unicode_ci`) dengan 23 tabel utama aplikasi (ditambah tabel infrastruktur Laravel `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, `password_reset_tokens`, `sessions`).

### Strategi Normalisasi (3NF)
- **1NF:** Seluruh kolom bernilai atomik; rincian item/vendor dipisah ke `detail_pemesanan`, perubahan status ke `riwayat_status_pemesanan`, dan susunan acara ke `rundown_acara`.
- **2NF:** Tidak ada ketergantungan parsial; harga saat transaksi dibekukan pada `pemesanan.total_harga` dan `detail_pemesanan.harga_satuan` sehingga perubahan harga katalog di `paket_wo` tidak mengubah histori faktur.
- **3NF:** Tidak ada ketergantungan transitif; entitas kategori (`kategori_paket`, `kategori_vendor`, `kategori_pengeluaran`) dan otorisasi (`roles`, `permissions`, `role_permissions`) dipisah ke tabel referensi tersendiri.

### Penegakan Isolasi Tingkat Skema (Composite Foreign Key)
Setiap tabel induk operasional memiliki index unik komposit `UNIQUE (tenant_id, id)`. Seluruh tabel anak operasional menerapkan **Composite Foreign Key** `(tenant_id, parent_id) REFERENCES parent(tenant_id, id)`:
- `paket_wo`: `fk_paket_kategori_tenant` -> `kategori_paket(tenant_id, id)`
- `vendor`: `fk_vendor_kategori_tenant` -> `kategori_vendor(tenant_id, id)`
- `pemesanan`: `fk_pemesanan_klien_tenant` -> `klien(tenant_id, id)` dan `fk_pemesanan_paket_tenant` -> `paket_wo(tenant_id, id)`
- `detail_pemesanan`: `fk_detail_pemesanan_tenant` -> `pemesanan(tenant_id, id)` dan `fk_detail_vendor_tenant` -> `vendor(tenant_id, id)`
- `acara`: `fk_acara_pemesanan_tenant` -> `pemesanan(tenant_id, id)`
- `rundown_acara`: `fk_rundown_acara_tenant` -> `acara(tenant_id, id)` dan `fk_rundown_pegawai_tenant` -> `pegawai(tenant_id, id)`
- `tugas_pegawai`: `fk_tugas_acara_tenant` -> `acara(tenant_id, id)` dan `fk_tugas_pegawai_tenant` -> `pegawai(tenant_id, id)`
- `pembayaran`: `fk_pembayaran_pemesanan_tenant` -> `pemesanan(tenant_id, id)`
- `anggaran`: `fk_anggaran_acara_tenant` -> `acara(tenant_id, id)`
- `pengeluaran`: `fk_pengeluaran_anggaran_tenant`, `fk_pengeluaran_kategori_tenant`, `fk_pengeluaran_vendor_tenant`
- `dokumen_pemesanan`: `fk_dokumen_pemesanan_tenant` -> `pemesanan(tenant_id, id)`
- `riwayat_status_pemesanan`: `fk_riwayat_pemesanan_tenant` -> `pemesanan(tenant_id, id)`
