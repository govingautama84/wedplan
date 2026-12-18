# DOKUMENTASI HAK AKSES & KEAMANAN MULTI-TENANT — WEDPLAN

## 1. Matriks Hak Akses (Role-Based Access Control)

| Fitur / Endpoint | Super Admin (`super_admin`) | Admin WO (`admin_wo`) | Pegawai WO (`pegawai`) | Klien (`klien`) |
|---|---|---|---|---|
| Landing Page & Direktori Publik | Ya | Ya | Ya | Ya |
| Dashboard Platform (`/superadmin/*`) | **Ya** | Ditolak (403) | Ditolak (403) | Ditolak (403) |
| Verifikasi & Toggle Tenant WO | **Ya** | Ditolak (403) | Ditolak (403) | Ditolak (403) |
| Manajemen Pengguna Platform | **Ya** | Ditolak (403) | Ditolak (403) | Ditolak (403) |
| Audit Log Global | **Ya** | Ditolak (403) | Ditolak (403) | Ditolak (403) |
| Dashboard & Profil WO (`/wo/dashboard`, `/wo/profil`) | Ditolak (403) | **Ya (Tenant Sendiri)** | Ditolak (403) | Ditolak (403) |
| CRUD Pegawai, Klien, Paket, Vendor | Ditolak (403) | **Ya (Tenant Sendiri)** | Ditolak (403) | Ditolak (403) |
| Kelola Pemesanan, Acara, Rundown | Ditolak (403) | **Ya (Tenant Sendiri)** | Ditolak (403) | Ditolak (403) |
| Verifikasi Pembayaran & Anggaran/Pengeluaran | Ditolak (403) | **Ya (Tenant Sendiri)** | Ditolak (403) | Ditolak (403) |
| Laporan & Ekspor PDF Tenant | Ditolak (403) | **Ya (Tenant Sendiri)** | Ditolak (403) | Ditolak (403) |
| Dashboard Pegawai, Daftar Tugas, Jadwal Acara (`/pegawai/*`) | Ditolak (403) | Ditolak (403) | **Ya (Tugas/Acara Ditugaskan)** | Ditolak (403) |
| Update Progres Tugas & Rundown Ditugaskan | Ditolak (403) | Ditolak (403) | **Ya (Milik Sendiri)** | Ditolak (403) |
| Portal Klien, Pesan Paket, Upload Bukti Bayar (`/klien/*`) | Ditolak (403) | Ditolak (403) | Ditolak (403) | **Ya (Pesanan Sendiri)** |
| Unduh Invoice PDF (`/klien/pemesanan/{id}/invoice`) | Ditolak (403) | Ditolak (403) | Ditolak (403) | **Ya (Pesanan Sendiri)** |

---

## 2. Mekanisme Pertahanan Berlapis Multi-Tenant

1. **Middleware `EnsureRole` (`app/Http/Middleware/EnsureRole.php`):** Memastikan status akun `is_active = true` dan kode role sesuai rute.
2. **Middleware `ResolveTenant` (`app/Http/Middleware/ResolveTenant.php`):** Memverifikasi bahwa pengguna `admin_wo` dan `pegawai` terikat ke tenant yang berstatus `approved` dan `is_active = true`, lalu mengisi `TenantContext`.
3. **Eloquent Global Scope (`TenantScope` + `BelongsToTenant`):**
   - Menambahkan `WHERE tenant_id = ?` secara otomatis pada seluruh query model operasional (`Klien`, `Pegawai`, `KategoriPaket`, `PaketWo`, `KategoriVendor`, `Vendor`, `Pemesanan`, `DetailPemesanan`, `Acara`, `RundownAcara`, `TugasPegawai`, `Pembayaran`, `Anggaran`, `KategoriPengeluaran`, `Pengeluaran`, `DokumenPemesanan`, `RiwayatStatusPemesanan`, `AuditLog`).
   - Memblokir `creating`, `updating`, dan `deleting` lintas tenant dengan `AuthorizationException`.
4. **Validasi Request & Foreign Key:** Menggunakan `Rule::exists(...)->where('tenant_id', $tenantId)` agar ID entitas dari tenant lain tidak pernah bisa disisipkan melalui payload form.
5. **Composite Foreign Key di MySQL:** Penolakan fisik di tingkat storage engine InnoDB jika ada upaya memasukkan relasi anak yang `tenant_id`-nya berbeda dengan induknya.
