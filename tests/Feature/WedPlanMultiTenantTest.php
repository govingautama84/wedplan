<?php

namespace Tests\Feature;

use App\Models\Acara;
use App\Models\Anggaran;
use App\Models\KategoriPaket;
use App\Models\KategoriVendor;
use App\Models\Klien;
use App\Models\PaketWo;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Tenant;
use App\Models\TugasPegawai;
use App\Models\User;
use App\Models\Vendor;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WedPlanMultiTenantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_role_based_login_and_dashboard_redirection(): void
    {
        $cases = [
            ['email' => 'superadmin@wedplan.id', 'target' => '/superadmin/dashboard'],
            ['email' => 'admin@sigerroyal.id', 'target' => '/wo/dashboard'],
            ['email' => 'pegawai1@sigerroyal.id', 'target' => '/pegawai/dashboard'],
            ['email' => 'klien1@example.com', 'target' => '/klien/dashboard'],
        ];

        foreach ($cases as $c) {
            $res = $this->post('/login', [
                'email' => $c['email'],
                'password' => 'WedPlan#2026',
            ]);
            $res->assertRedirect($c['target']);
            $this->post('/logout');
        }
    }

    public function test_tenant_registration_restricted_to_bandar_lampung_and_requires_superadmin_verification(): void
    {
        $badRes = $this->post('/register-wo', [
            'nama_perusahaan' => 'Jakarta Royal WO',
            'nama_pemilik' => 'Budi',
            'email_perusahaan' => 'wo@jakarta.test',
            'no_telepon' => '0812000111',
            'kota' => 'Jakarta Selatan',
            'alamat' => 'Jl. Sudirman',
            'email_admin' => 'admin@jakarta.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $badRes->assertSessionHasErrors('kota');

        $okRes = $this->post('/register-wo', [
            'nama_perusahaan' => 'Pahoman Bridal & WO',
            'nama_pemilik' => 'Ratna Sari',
            'email_perusahaan' => 'halo@pahomanwo.id',
            'no_telepon' => '0721555111',
            'kota' => 'Kota Bandar Lampung',
            'alamat' => 'Jl. Gatot Subroto, Pahoman, Bandar Lampung',
            'deskripsi' => 'WO khusus area Pahoman.',
            'email_admin' => 'admin@pahomanwo.id',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $okRes->assertRedirect('/wo/dashboard');

        // While pending, accessing /wo/dashboard must return 403 tenant-status page
        $this->get('/wo/dashboard')->assertStatus(403);
        $this->post('/logout');

        // Super Admin verifies and activates the tenant
        $superAdmin = User::where('email', 'superadmin@wedplan.id')->firstOrFail();
        $tenant = Tenant::where('email', 'halo@pahomanwo.id')->firstOrFail();

        $this->actingAs($superAdmin)
            ->post(route('superadmin.tenants.verify', $tenant), [
                'keputusan' => 'approved',
                'catatan_verifikasi' => 'Valid Bandar Lampung',
            ])
            ->assertSessionHasNoErrors();

        $tenant->refresh();
        $this->assertEquals('approved', $tenant->status_verifikasi);
        $this->assertTrue($tenant->is_active);

        $newAdmin = User::where('email', 'admin@pahomanwo.id')->firstOrFail();
        $this->actingAs($newAdmin)->get('/wo/dashboard')->assertStatus(200);
    }

    public function test_strict_multi_tenant_isolation_between_wo_a_and_wo_b(): void
    {
        $adminA = User::where('email', 'admin@sigerroyal.id')->firstOrFail();
        $adminB = User::where('email', 'admin@krakataubliss.id')->firstOrFail();
        $pegawaiA = User::where('email', 'pegawai1@sigerroyal.id')->firstOrFail();
        $superAdmin = User::where('email', 'superadmin@wedplan.id')->firstOrFail();
        $klien1 = User::where('email', 'klien1@example.com')->firstOrFail();

        $tenantAId = $adminA->tenant_id;
        $tenantBId = $adminB->tenant_id;

        $klienB = Klien::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();
        $paketB = PaketWo::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();
        $vendorB = Vendor::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();
        $pemesananB = Pemesanan::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();
        $pembayaranB = Pembayaran::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();
        $acaraB = Acara::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();

        // Admin WO A cannot read, edit, or delete WO B resources
        $this->actingAs($adminA)->get(route('wo.klien.show', $klienB->id))->assertStatus(404);
        $this->actingAs($adminA)->put(route('wo.klien.update', $klienB->id), [
            'nama' => 'Hack',
            'email' => 'hack@test.id',
            'no_telepon' => '0812',
            'is_active' => 1,
        ])->assertStatus(404);
        $this->actingAs($adminA)->delete(route('wo.klien.destroy', $klienB->id))->assertStatus(404);
        $this->actingAs($adminA)->delete(route('wo.paket.destroy', $paketB->id))->assertStatus(404);
        $this->actingAs($adminA)->delete(route('wo.vendor.destroy', $vendorB->id))->assertStatus(404);
        $this->actingAs($adminA)->get(route('wo.pemesanan.show', $pemesananB->id))->assertStatus(404);
        $this->actingAs($adminA)->get(route('wo.acara.show', $acaraB->id))->assertStatus(404);
        $this->actingAs($adminA)->post(route('wo.pembayaran.verify', $pembayaranB->id), [
            'keputusan' => 'terverifikasi',
        ])->assertStatus(404);

        // Admin WO A index must not display WO B client name
        $indexRes = $this->actingAs($adminA)->get(route('wo.klien.index'));
        $indexRes->assertStatus(200);
        $indexRes->assertDontSee($klienB->nama);

        // Pegawai WO A cannot access Admin WO settings or finance, nor WO B tasks
        $this->actingAs($pegawaiA)->get(route('wo.anggaran.index'))->assertStatus(403);
        $this->actingAs($pegawaiA)->get(route('wo.profile.edit'))->assertStatus(403);
        $tugasB = TugasPegawai::withoutGlobalScopes()->where('tenant_id', $tenantBId)->firstOrFail();
        $this->actingAs($pegawaiA)->patch(route('pegawai.tugas.update', $tugasB->id), [
            'status_tugas' => 'selesai',
        ])->assertStatus(404);

        // Super Admin cannot hit tenant operational /wo/klien route
        $this->actingAs($superAdmin)->get(route('wo.klien.index'))->assertStatus(403);

        // Klien 1 cannot view Klien B1's booking
        $this->actingAs($klien1)->get(route('klien.pemesanan.show', $pemesananB->id))->assertStatus(404);

        // Database-level Composite Foreign Key rejects cross-tenant child insert
        $this->expectException(QueryException::class);
        DB::table('pemesanan')->insert([
            'tenant_id' => $tenantAId,
            'nomor_pemesanan' => 'CROSS-TENANT-TEST',
            'klien_id' => $klienB->id,
            'paket_wo_id' => $paketB->id,
            'tanggal_acara' => now()->addDays(10)->toDateString(),
            'lokasi_acara' => 'Test',
            'jumlah_tamu' => 100,
            'total_harga' => 1000000,
            'status_pemesanan' => 'Menunggu Konfirmasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_booking_payment_verification_procedures_functions_triggers_and_views(): void
    {
        Storage::fake('public');

        $klien1 = User::where('email', 'klien1@example.com')->firstOrFail();
        $adminA = User::where('email', 'admin@sigerroyal.id')->firstOrFail();
        $paketA = PaketWo::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();

        // 1. Klien creates booking (executes sp_tambah_pemesanan + trg_pemesanan_after_insert)
        $res = $this->actingAs($klien1)->post(route('klien.paket.pesan', $paketA), [
            'tanggal_acara' => now()->addDays(40)->toDateString(),
            'lokasi_acara' => 'Ballroom Emersia Bandar Lampung',
            'jumlah_tamu' => 200,
            'catatan' => 'Testing SP dan Trigger',
        ]);
        $res->assertRedirect();

        $pemesanan = Pemesanan::withoutGlobalScopes()
            ->where('tenant_id', $adminA->tenant_id)
            ->where('lokasi_acara', 'Ballroom Emersia Bandar Lampung')
            ->latest('id')
            ->firstOrFail();

        $this->assertEquals('Menunggu Konfirmasi', $pemesanan->status_pemesanan);
        $this->assertDatabaseHas('riwayat_status_pemesanan', [
            'tenant_id' => $adminA->tenant_id,
            'pemesanan_id' => $pemesanan->id,
            'status_baru' => 'Menunggu Konfirmasi',
        ]);

        // 2. Klien uploads payment proof -> must NOT reduce remaining balance until Admin WO verifies
        $file = UploadedFile::fake()->image('bukti-transfer.jpg');
        $this->actingAs($klien1)->post(route('klien.pemesanan.pembayaran', $pemesanan->id), [
            'jenis_pembayaran' => 'Pelunasan',
            'jumlah' => (int) $paketA->harga,
            'tanggal_bayar' => now()->toDateString(),
            'metode_pembayaran' => 'Transfer Bank BCA',
            'bukti_pembayaran' => $file,
        ])->assertSessionHasNoErrors();

        $sisaSebelum = (float) DB::selectOne(
            'SELECT fn_sisa_pembayaran(?, ?) AS sisa',
            [$adminA->tenant_id, $pemesanan->id]
        )->sisa;
        $this->assertEquals((float) $paketA->harga, $sisaSebelum);

        $pembayaran = Pembayaran::withoutGlobalScopes()
            ->where('pemesanan_id', $pemesanan->id)
            ->firstOrFail();
        $this->assertEquals('Menunggu Verifikasi', $pembayaran->status_pembayaran);

        // 3. Admin WO verifies payment -> sp_proses_pembayaran + trg_pembayaran_after_update
        $this->actingAs($adminA)->post(route('wo.pembayaran.verify', $pembayaran->id), [
            'keputusan' => 'terverifikasi',
            'catatan_verifikasi' => 'Mutasi terkonfirmasi',
        ])->assertSessionHasNoErrors();

        $pembayaran->refresh();
        $pemesanan->refresh();

        $this->assertEquals('Lunas', $pembayaran->status_pembayaran);
        $this->assertEquals('Dalam Persiapan', $pemesanan->status_pemesanan);

        $sisaSesudah = (float) DB::selectOne(
            'SELECT fn_sisa_pembayaran(?, ?) AS sisa',
            [$adminA->tenant_id, $pemesanan->id]
        )->sisa;
        $this->assertEquals(0.0, $sisaSesudah);

        // 4. Verify SQL Views return tenant-scoped results
        $viewRow = DB::table('vw_rekap_pemesanan')
            ->where('tenant_id', $adminA->tenant_id)
            ->where('id', $pemesanan->id)
            ->first();
        $this->assertNotNull($viewRow);
        $this->assertEquals(0.0, (float) $viewRow->sisa_tagihan);
    }

    public function test_admin_wo_crud_and_pdf_reports_work(): void
    {
        $adminA = User::where('email', 'admin@sigerroyal.id')->firstOrFail();
        $katPaket = KategoriPaket::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();
        $katVendor = KategoriVendor::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();

        $this->actingAs($adminA)->post(route('wo.klien.store'), [
            'nama' => 'Tania & Riko',
            'email' => 'taniariko@example.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Sukarame, Bandar Lampung',
        ])->assertSessionHasNoErrors();

        $this->actingAs($adminA)->post(route('wo.paket.store'), [
            'kategori_paket_id' => $katPaket->id,
            'nama_paket' => 'Paket Garden Lampung',
            'harga' => 35000000,
            'kapasitas_tamu' => 250,
            'status_tersedia' => 1,
        ])->assertSessionHasNoErrors();

        $this->actingAs($adminA)->post(route('wo.vendor.store'), [
            'kategori_vendor_id' => $katVendor->id,
            'nama_vendor' => 'Bunga Tapis Florist',
            'kontak' => '081299988877',
            'tarif' => 6000000,
            'status_kerjasama' => 'aktif',
        ])->assertSessionHasNoErrors();

        $pdfRes = $this->actingAs($adminA)->get(route('wo.laporan.pdf', ['jenis' => 'pemesanan']));
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
    }

    public function test_all_role_pages_render_without_errors(): void
    {
        // Public routes
        $this->get('/')->assertStatus(200);
        $this->get('/direktori-wo/siger-royal-wo')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/register-wo')->assertStatus(200);
        $this->get('/forgot-password')->assertStatus(200);

        // Super Admin pages
        $superAdmin = User::where('email', 'superadmin@wedplan.id')->firstOrFail();
        $tenantA = Tenant::where('slug', 'siger-royal-wo')->firstOrFail();
        $this->actingAs($superAdmin)->get(route('superadmin.dashboard'))->assertStatus(200);
        $this->actingAs($superAdmin)->get(route('superadmin.tenants.index'))->assertStatus(200);
        $this->actingAs($superAdmin)->get(route('superadmin.tenants.show', $tenantA))->assertStatus(200);
        $this->actingAs($superAdmin)->get(route('superadmin.users.index'))->assertStatus(200);
        $this->actingAs($superAdmin)->get(route('superadmin.audit.index'))->assertStatus(200);

        // Admin WO A pages
        $adminA = User::where('email', 'admin@sigerroyal.id')->firstOrFail();
        $klienA = Klien::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();
        $pemesananA = Pemesanan::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();
        $acaraA = Acara::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();

        $this->actingAs($adminA)->get(route('wo.dashboard'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.profile.edit'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.pegawai.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.klien.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.klien.show', $klienA))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.paket.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.vendor.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.pemesanan.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.pemesanan.show', $pemesananA))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.acara.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.acara.show', $acaraA))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.pembayaran.index'))->assertStatus(200);
        $this->actingAs($adminA)->get(route('wo.anggaran.index'))->assertStatus(200);
        foreach (['pemesanan', 'pembayaran', 'pendapatan', 'pengeluaran', 'anggaran', 'klien', 'paket'] as $jenis) {
            $this->actingAs($adminA)->get(route('wo.laporan.index', ['jenis' => $jenis]))->assertStatus(200);
        }
        $this->actingAs($adminA)->get(route('wo.audit.index'))->assertStatus(200);

        // Pegawai WO A pages
        $pegawaiA = User::where('email', 'pegawai1@sigerroyal.id')->firstOrFail();
        $this->actingAs($pegawaiA)->get(route('pegawai.dashboard'))->assertStatus(200);
        $this->actingAs($pegawaiA)->get(route('pegawai.tugas.index'))->assertStatus(200);
        $this->actingAs($pegawaiA)->get(route('pegawai.acara.index'))->assertStatus(200);
        $this->actingAs($pegawaiA)->get(route('pegawai.acara.show', $acaraA))->assertStatus(200);

        // Klien pages
        $klien1 = User::where('email', 'klien1@example.com')->firstOrFail();
        $paketA = PaketWo::withoutGlobalScopes()->where('tenant_id', $adminA->tenant_id)->firstOrFail();
        $this->actingAs($klien1)->get(route('klien.dashboard'))->assertStatus(200);
        $this->actingAs($klien1)->get(route('klien.wo.index'))->assertStatus(200);
        $this->actingAs($klien1)->get(route('klien.wo.show', 'siger-royal-wo'))->assertStatus(200);
        $this->actingAs($klien1)->get(route('klien.paket.show', $paketA))->assertStatus(200);
        $this->actingAs($klien1)->get(route('klien.pemesanan.index'))->assertStatus(200);
        $this->actingAs($klien1)->get(route('klien.pemesanan.show', $pemesananA->id))->assertStatus(200);
        $pdfInvoice = $this->actingAs($klien1)->get(route('klien.pemesanan.invoice', $pemesananA->id));
        $pdfInvoice->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfInvoice->headers->get('content-type'));
    }
}
