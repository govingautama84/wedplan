<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('email', 150);
            $table->string('no_telepon', 30);
            $table->text('alamat')->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'klien_tenant_id_unique');
            $table->unique(['tenant_id', 'email'], 'klien_tenant_email_unique');
            $table->index(['tenant_id', 'nama']);
        });

        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('jabatan', 100);
            $table->string('no_telepon', 30);
            $table->string('email', 150);
            $table->boolean('status_aktif')->default(true)->index();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'pegawai_tenant_id_unique');
            $table->unique(['tenant_id', 'email'], 'pegawai_tenant_email_unique');
            $table->index(['tenant_id', 'status_aktif']);
        });

        Schema::create('kategori_paket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('nama_kategori', 120);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'kategori_paket_tenant_id_unique');
            $table->unique(['tenant_id', 'nama_kategori'], 'kategori_paket_tenant_nama_unique');
        });

        Schema::create('paket_wo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('kategori_paket_id');
            $table->string('nama_paket', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 15, 2);
            $table->unsignedInteger('kapasitas_tamu')->default(100);
            $table->text('fasilitas')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('status_tersedia')->default(true)->index();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'paket_wo_tenant_id_unique');
            $table->index(['tenant_id', 'status_tersedia']);
            $table->foreign(['tenant_id', 'kategori_paket_id'], 'fk_paket_kategori_tenant')
                ->references(['tenant_id', 'id'])->on('kategori_paket')
                ->restrictOnDelete();
        });

        Schema::create('kategori_vendor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('nama_kategori', 120);
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'kategori_vendor_tenant_id_unique');
            $table->unique(['tenant_id', 'nama_kategori'], 'kategori_vendor_tenant_nama_unique');
        });

        Schema::create('vendor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->unsignedBigInteger('kategori_vendor_id');
            $table->string('nama_vendor', 150);
            $table->string('kontak', 80);
            $table->text('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->decimal('tarif', 15, 2)->default(0);
            $table->enum('status_kerjasama', ['aktif', 'nonaktif'])->default('aktif')->index();
            $table->timestamps();

            $table->unique(['tenant_id', 'id'], 'vendor_tenant_id_unique');
            $table->index(['tenant_id', 'status_kerjasama']);
            $table->foreign(['tenant_id', 'kategori_vendor_id'], 'fk_vendor_kategori_tenant')
                ->references(['tenant_id', 'id'])->on('kategori_vendor')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor');
        Schema::dropIfExists('kategori_vendor');
        Schema::dropIfExists('paket_wo');
        Schema::dropIfExists('kategori_paket');
        Schema::dropIfExists('pegawai');
        Schema::dropIfExists('klien');
    }
};
