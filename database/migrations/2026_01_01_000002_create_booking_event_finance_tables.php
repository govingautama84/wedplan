<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('nomor_pemesanan', 50)->unique();
            $table->unsignedBigInteger('klien_id');
            $table->unsignedBigInteger('paket_wo_id');
            $table->date('tanggal_acara')->index();
            $table->string('lokasi_acara', 255);
            $table->unsignedInteger('jumlah_tamu')->default(100);
            $table->text('catatan')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->enum('status_pemesanan', [
                'Menunggu Konfirmasi',
                'Dikonfirmasi',
                'Menunggu Pembayaran',
                'Dalam Persiapan',
                'Selesai',
                'Dibatalkan',
            ])->default('Menunggu Konfirmasi')->index();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'pemesanan_tenant_id_unique');
            $table->index(['tenant_id', 'status_pemesanan']);
            $table->index(['tenant_id', 'tanggal_acara']);

            $table->foreign(['tenant_id', 'klien_id'], 'fk_pemesanan_klien_tenant')
                ->references(['tenant_id', 'id'])->on('klien')
                ->restrictOnDelete();
            $table->foreign(['tenant_id', 'paket_wo_id'], 'fk_pemesanan_paket_tenant')
                ->references(['tenant_id', 'id'])->on('paket_wo')
                ->restrictOnDelete();
        });

        Schema::create('detail_pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('pemesanan_id');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('nama_item', 180);
            $table->enum('tipe_item', ['paket', 'vendor', 'tambahan'])->default('paket');
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'pemesanan_id']);
            $table->foreign(['tenant_id', 'pemesanan_id'], 'fk_detail_pemesanan_tenant')
                ->references(['tenant_id', 'id'])->on('pemesanan')
                ->cascadeOnDelete();
            $table->foreign(['tenant_id', 'vendor_id'], 'fk_detail_vendor_tenant')
                ->references(['tenant_id', 'id'])->on('vendor')
                ->restrictOnDelete();
        });

        Schema::create('acara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('pemesanan_id');
            $table->string('nama_acara', 180);
            $table->date('tanggal_acara')->index();
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->string('lokasi', 255);
            $table->text('catatan')->nullable();
            $table->enum('status_acara', ['direncanakan', 'berlangsung', 'selesai', 'dibatalkan'])
                ->default('direncanakan')->index();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'acara_tenant_id_unique');
            $table->unique(['tenant_id', 'pemesanan_id'], 'acara_tenant_pemesanan_unique');
            $table->foreign(['tenant_id', 'pemesanan_id'], 'fk_acara_pemesanan_tenant')
                ->references(['tenant_id', 'id'])->on('pemesanan')
                ->cascadeOnDelete();
        });

        Schema::create('rundown_acara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('acara_id');
            $table->unsignedBigInteger('pegawai_id')->nullable();
            $table->time('waktu_mulai');
            $table->time('waktu_selesai')->nullable();
            $table->string('nama_kegiatan', 180);
            $table->text('deskripsi')->nullable();
            $table->enum('progres', ['belum_mulai', 'berjalan', 'selesai'])->default('belum_mulai');
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();

            $table->index(['tenant_id', 'acara_id', 'urutan']);
            $table->foreign(['tenant_id', 'acara_id'], 'fk_rundown_acara_tenant')
                ->references(['tenant_id', 'id'])->on('acara')
                ->cascadeOnDelete();
            $table->foreign(['tenant_id', 'pegawai_id'], 'fk_rundown_pegawai_tenant')
                ->references(['tenant_id', 'id'])->on('pegawai')
                ->restrictOnDelete();
        });

        Schema::create('tugas_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('acara_id');
            $table->unsignedBigInteger('pegawai_id');
            $table->string('judul_tugas', 180);
            $table->text('deskripsi')->nullable();
            $table->dateTime('batas_waktu')->nullable();
            $table->enum('status_tugas', ['pending', 'dikerjakan', 'selesai'])->default('pending')->index();
            $table->text('catatan_progres')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'pegawai_id', 'status_tugas']);
            $table->foreign(['tenant_id', 'acara_id'], 'fk_tugas_acara_tenant')
                ->references(['tenant_id', 'id'])->on('acara')
                ->cascadeOnDelete();
            $table->foreign(['tenant_id', 'pegawai_id'], 'fk_tugas_pegawai_tenant')
                ->references(['tenant_id', 'id'])->on('pegawai')
                ->cascadeOnDelete();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('pemesanan_id');
            $table->string('kode_pembayaran', 60)->unique();
            $table->enum('jenis_pembayaran', ['DP', 'Pembayaran Bertahap', 'Pelunasan'])->default('DP');
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_bayar')->nullable();
            $table->string('metode_pembayaran', 80)->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_pembayaran', [
                'Belum Dibayar',
                'Menunggu Verifikasi',
                'Sebagian Dibayar',
                'Lunas',
                'Ditolak',
            ])->default('Belum Dibayar')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'pemesanan_id', 'status_pembayaran']);
            $table->foreign(['tenant_id', 'pemesanan_id'], 'fk_pembayaran_pemesanan_tenant')
                ->references(['tenant_id', 'id'])->on('pemesanan')
                ->cascadeOnDelete();
        });

        Schema::create('anggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('acara_id');
            $table->decimal('total_anggaran', 15, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'anggaran_tenant_id_unique');
            $table->unique(['tenant_id', 'acara_id'], 'anggaran_tenant_acara_unique');
            $table->foreign(['tenant_id', 'acara_id'], 'fk_anggaran_acara_tenant')
                ->references(['tenant_id', 'id'])->on('acara')
                ->cascadeOnDelete();
        });

        Schema::create('kategori_pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('nama_kategori', 120);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'kat_pengeluaran_tenant_id_unique');
            $table->unique(['tenant_id', 'nama_kategori'], 'kat_pengeluaran_tenant_nama_unique');
        });

        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('anggaran_id');
            $table->unsignedBigInteger('kategori_pengeluaran_id');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('deskripsi', 255);
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal_pengeluaran')->index();
            $table->string('bukti_pengeluaran')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'anggaran_id', 'tanggal_pengeluaran']);
            $table->foreign(['tenant_id', 'anggaran_id'], 'fk_pengeluaran_anggaran_tenant')
                ->references(['tenant_id', 'id'])->on('anggaran')
                ->cascadeOnDelete();
            $table->foreign(['tenant_id', 'kategori_pengeluaran_id'], 'fk_pengeluaran_kategori_tenant')
                ->references(['tenant_id', 'id'])->on('kategori_pengeluaran')
                ->restrictOnDelete();
            $table->foreign(['tenant_id', 'vendor_id'], 'fk_pengeluaran_vendor_tenant')
                ->references(['tenant_id', 'id'])->on('vendor')
                ->restrictOnDelete();
        });

        Schema::create('dokumen_pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('pemesanan_id');
            $table->string('nama_dokumen', 180);
            $table->string('jenis_dokumen', 80)->default('kontrak');
            $table->string('path_file');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tenant_id', 'pemesanan_id']);
            $table->foreign(['tenant_id', 'pemesanan_id'], 'fk_dokumen_pemesanan_tenant')
                ->references(['tenant_id', 'id'])->on('pemesanan')
                ->cascadeOnDelete();
        });

        Schema::create('riwayat_status_pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('pemesanan_id');
            $table->string('status_sebelumnya', 50)->nullable();
            $table->string('status_baru', 50);
            $table->text('catatan')->nullable();
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tenant_id', 'pemesanan_id']);
            $table->foreign(['tenant_id', 'pemesanan_id'], 'fk_riwayat_pemesanan_tenant')
                ->references(['tenant_id', 'id'])->on('pemesanan')
                ->cascadeOnDelete();
        });

        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 100)->index();
            $table->string('tabel_terkait', 100)->index();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->longText('data_lama')->nullable();
            $table->longText('data_baru')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('riwayat_status_pemesanan');
        Schema::dropIfExists('dokumen_pemesanan');
        Schema::dropIfExists('pengeluaran');
        Schema::dropIfExists('kategori_pengeluaran');
        Schema::dropIfExists('anggaran');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('tugas_pegawai');
        Schema::dropIfExists('rundown_acara');
        Schema::dropIfExists('acara');
        Schema::dropIfExists('detail_pemesanan');
        Schema::dropIfExists('pemesanan');
    }
};
