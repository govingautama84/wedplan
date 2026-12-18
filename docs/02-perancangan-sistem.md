# TAHAP 2 — PERANCANGAN SISTEM WEDPLAN

## 1. Arsitektur Aplikasi Multi-Tenant

WedPlan menerapkan arsitektur **Shared Database – Shared Schema** di atas Laravel MVC:

```mermaid
flowchart TD
    REQ["HTTP Request (Browser)"] --> AUTH["Middleware: auth"]
    AUTH --> TENANT["Middleware: tenant.resolve & active"]
    TENANT --> ROLE["Middleware: role:super_admin|admin_wo|pegawai|klien"]
    ROLE --> CTRL["Controller & FormRequest Validation"]
    CTRL --> SCOPE["Eloquent Global Scope (TenantScope) + Ownership Policy"]
    SCOPE --> DB[("MySQL/MariaDB: wedplan_db\n(tenant_id + Composite FK + SP/Func/Trigger/View)")]
```

### Lapisan Pertahanan Isolasi Tenant
1. **Middleware `ResolveTenant`:** Memastikan pengguna internal WO (`admin_wo`, `pegawai`) memiliki `tenant_id` valid dan status tenant aktif & terverifikasi. Menolak permintaan jika tenant belum aktif/ditangguhkan.
2. **Eloquent Trait `BelongsToTenant` & `TenantScope`:** Secara otomatis menyisipkan klausa `WHERE tenant_id = auth()->user()->tenant_id` pada seluruh query model operasional untuk role `admin_wo` dan `pegawai`, serta otomatis mengisi `tenant_id` saat `creating`.
3. **Route Model Binding & Ownership Check:** Controller memverifikasi kepemilikan `tenant_id` (untuk staf WO) atau `klien.user_id` (untuk Klien) dan memaksa `403 Forbidden` jika terjadi percobaan akses lintas tenant/ID.
4. **Composite Foreign Keys di Database:** Tabel relasi anak (seperti `detail_pemesanan`, `acara`, `rundown_acara`, `pembayaran`, `pengeluaran`) mereferensikan `(tenant_id, parent_id)` ke induknya sehingga mustahil secara skema menyisipkan baris anak milik Tenant A ke induk milik Tenant B.

---

## 2. Flowchart Proses Utama

### A. Flowchart Verifikasi Tenant & Isolasi Akses
```mermaid
flowchart TD
    A["Mulai: Pendaftaran WO"] --> B{"Kota = Bandar Lampung?"}
    B -- Tidak --> C["Tolak Validasi Pendaftaran"]
    B -- Ya --> D["Simpan Tenant (status: pending, active: false)"]
    D --> E["Super Admin Review Dokumen & Profil"]
    E --> F{"Disetujui?"}
    F -- Tolak --> G["Status: rejected, Audit Log Tercatat"]
    F -- Setujui --> H["Status: approved, active: true"]
    H --> I["Admin WO Login -> Middleware Cek Tenant Aktif"]
    I --> J["Akses Dashboard & Data Terisolasi tenant_id"]
```

### B. Flowchart Pemesanan & Pembayaran Transaksional
```mermaid
flowchart TD
    K["Klien Pilih WO & Paket"] --> L["Isi Form Pemesanan"]
    L --> M["DB Transaction: Call SP sp_tambah_pemesanan"]
    M --> N["Trigger catat riwayat_status_pemesanan"]
    N --> O["Admin WO Konfirmasi -> Status: Menunggu Pembayaran"]
    O --> P["Klien Unggah Bukti Pembayaran (Status: Menunggu Verifikasi)"]
    P --> Q["Admin WO Verifikasi Pembayaran"]
    Q --> R{"Valid?"}
    R -- Ditolak --> S["Status Pembayaran: Ditolak"]
    R -- Valid --> T["DB Transaction: Call SP sp_proses_pembayaran"]
    T --> U["Hitung Total & Sisa via Function fn_total_pembayaran & fn_sisa_pembayaran"]
    U --> V{"Sisa Tagihan <= 0?"}
    V -- Tidak --> W["Status: Sebagian Dibayar"]
    V -- Ya --> X["Status: Lunas & Trigger Audit Log"]
```

---

## 3. Sequence Diagram (Pemesanan & Verifikasi Pembayaran)

```mermaid
sequenceDiagram
    actor K as Klien
    participant C as PemesananController
    participant DB as MySQL (wedplan_db)
    actor A as Admin WO

    K->>C: POST /klien/pemesanan (paket_id, tanggal, lokasi, jumlah_tamu)
    C->>C: Validasi Request & Cek Paket milik Tenant Aktif
    C->>DB: BEGIN TRANSACTION
    C->>DB: CALL sp_tambah_pemesanan(tenant_id, klien_id, paket_id, ...)
    DB->>DB: Trigger trg_pemesanan_after_insert -> audit_log & riwayat_status
    C->>DB: COMMIT
    C-->>K: Redirect ke Detail Pemesanan + Tagihan

    K->>C: POST /klien/pembayaran/{id}/upload (file bukti, nominal, jenis)
    C->>C: Validasi File (jpg/png/pdf <= 2MB) & Ownership Klien
    C->>DB: INSERT pembayaran (status='Menunggu Verifikasi')
    C-->>K: Toast: Bukti terkirim, menunggu verifikasi WO

    A->>C: POST /wo/pembayaran/{id}/verify (keputusan: verified/rejected)
    C->>C: Middleware Tenant + Policy Verification
    C->>DB: BEGIN TRANSACTION
    C->>DB: CALL sp_proses_pembayaran(tenant_id, pembayaran_id, status, admin_id)
    DB->>DB: Update status pembayaran & hitung sisa via fn_sisa_pembayaran
    DB->>DB: Trigger trg_pembayaran_after_update -> sinkron status pemesanan & audit_log
    C->>DB: COMMIT
    C-->>A: Pembayaran terverifikasi & sisa tagihan diperbarui
```

---

## 4. Activity Diagram Pengelolaan Acara & Tugas Pegawai

```mermaid
flowchart TD
    S(["Mulai"]) --> A1["Admin WO Buat Acara dari Pemesanan Terkonfirmasi"]
    A1 --> A2["Susun Rundown Acara (Waktu, Kegiatan, PJ)"]
    A2 --> A3["Tetapkan Tugas ke Pegawai WO (tenant_id sama)"]
    A3 --> P1["Pegawai WO Login & Buka Daftar Tugas"]
    P1 --> P2["Update Status Tugas (Pending -> Dikerjakan -> Selesai)"]
    P2 --> P3["Update Progres Item Rundown"]
    P3 --> E(["Acara Selesai"])
```

---

## 5. Rancangan Hak Akses (Role-Based Access Control Matrix)

| Modul / Fitur | Super Admin | Admin WO | Pegawai WO | Klien |
|---|:---:|:---:|:---:|:---:|
| Verifikasi & Kelola Tenant | CRUD / Approve | Read/Update Profil Sendiri | - | Read Daftar WO Aktif |
| Manajemen Pengguna Platform | CRUD | - | - | - |
| Manajemen Pegawai WO | - | CRUD (Tenant Sendiri) | - | - |
| Manajemen Klien | - | CRUD (Tenant Sendiri) | Read (Acara Ditugaskan) | Profil Sendiri |
| Paket Pernikahan & Kategori | - | CRUD (Tenant Sendiri) | Read | Read (WO Aktif) |
| Vendor & Kategori Vendor | - | CRUD (Tenant Sendiri) | Read (Acara) | - |
| Pemesanan | Read Statistik Agregat | CRUD & Ubah Status (Tenant Sendiri) | Read (Acara Ditugaskan) | Create & Read Milik Sendiri |
| Acara & Rundown | - | CRUD (Tenant Sendiri) | Read & Update Progres | Read Acara Milik Sendiri |
| Tugas Pegawai | - | CRUD & Assign | Read & Update Status Tugas Sendiri | - |
| Pembayaran & Verifikasi | - | Create & Verify (Tenant Sendiri) | - | Upload Bukti & Read Tagihan Sendiri |
| Anggaran & Pengeluaran | - | CRUD (Tenant Sendiri) | - | - |
| Laporan & Ekspor PDF | Statistik Platform | Laporan Penuh Tenant | - | Cetak Invoice Pemesanan Sendiri |
| Audit Log | Read Global | Read Tenant Sendiri | - | - |
