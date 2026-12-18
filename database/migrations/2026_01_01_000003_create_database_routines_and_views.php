<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $this->dropRoutines();

        // 1. FUNCTIONS
        DB::unprepared(<<<'SQL'
            CREATE FUNCTION fn_total_biaya_pemesanan(p_tenant_id BIGINT UNSIGNED, p_pemesanan_id BIGINT UNSIGNED)
            RETURNS DECIMAL(15,2)
            DETERMINISTIC
            READS SQL DATA
            BEGIN
                DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;

                SELECT COALESCE(SUM(subtotal), 0.00)
                INTO v_total
                FROM detail_pemesanan
                WHERE tenant_id = p_tenant_id
                  AND pemesanan_id = p_pemesanan_id;

                IF v_total = 0.00 THEN
                    SELECT COALESCE(p.harga, 0.00)
                    INTO v_total
                    FROM pemesanan pm
                    JOIN paket_wo p ON p.id = pm.paket_wo_id AND p.tenant_id = pm.tenant_id
                    WHERE pm.tenant_id = p_tenant_id
                      AND pm.id = p_pemesanan_id
                    LIMIT 1;
                END IF;

                RETURN COALESCE(v_total, 0.00);
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE FUNCTION fn_total_pembayaran(p_tenant_id BIGINT UNSIGNED, p_pemesanan_id BIGINT UNSIGNED)
            RETURNS DECIMAL(15,2)
            DETERMINISTIC
            READS SQL DATA
            BEGIN
                DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;

                SELECT COALESCE(SUM(jumlah), 0.00)
                INTO v_total
                FROM pembayaran
                WHERE tenant_id = p_tenant_id
                  AND pemesanan_id = p_pemesanan_id
                  AND status_pembayaran IN ('Sebagian Dibayar', 'Lunas');

                RETURN COALESCE(v_total, 0.00);
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE FUNCTION fn_sisa_pembayaran(p_tenant_id BIGINT UNSIGNED, p_pemesanan_id BIGINT UNSIGNED)
            RETURNS DECIMAL(15,2)
            DETERMINISTIC
            READS SQL DATA
            BEGIN
                DECLARE v_tagihan DECIMAL(15,2) DEFAULT 0.00;
                DECLARE v_terbayar DECIMAL(15,2) DEFAULT 0.00;

                SELECT COALESCE(total_harga, 0.00)
                INTO v_tagihan
                FROM pemesanan
                WHERE tenant_id = p_tenant_id
                  AND id = p_pemesanan_id
                LIMIT 1;

                SET v_terbayar = fn_total_pembayaran(p_tenant_id, p_pemesanan_id);

                RETURN GREATEST(0.00, COALESCE(v_tagihan, 0.00) - COALESCE(v_terbayar, 0.00));
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE FUNCTION fn_total_pengeluaran_acara(p_tenant_id BIGINT UNSIGNED, p_acara_id BIGINT UNSIGNED)
            RETURNS DECIMAL(15,2)
            DETERMINISTIC
            READS SQL DATA
            BEGIN
                DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;

                SELECT COALESCE(SUM(pg.jumlah), 0.00)
                INTO v_total
                FROM pengeluaran pg
                JOIN anggaran a ON a.id = pg.anggaran_id AND a.tenant_id = pg.tenant_id
                WHERE pg.tenant_id = p_tenant_id
                  AND a.acara_id = p_acara_id;

                RETURN COALESCE(v_total, 0.00);
            END
        SQL);

        // 2. STORED PROCEDURES
        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE sp_hitung_total_transaksi(
                IN p_tenant_id BIGINT UNSIGNED,
                IN p_pemesanan_id BIGINT UNSIGNED
            )
            BEGIN
                DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;
                SET v_total = fn_total_biaya_pemesanan(p_tenant_id, p_pemesanan_id);

                UPDATE pemesanan
                SET total_harga = v_total,
                    updated_at = NOW()
                WHERE tenant_id = p_tenant_id
                  AND id = p_pemesanan_id;
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE sp_tambah_pemesanan(
                IN p_tenant_id BIGINT UNSIGNED,
                IN p_klien_id BIGINT UNSIGNED,
                IN p_paket_wo_id BIGINT UNSIGNED,
                IN p_nomor_pemesanan VARCHAR(50),
                IN p_tanggal_acara DATE,
                IN p_lokasi_acara VARCHAR(255),
                IN p_jumlah_tamu INT UNSIGNED,
                IN p_catatan TEXT,
                IN p_actor_id BIGINT UNSIGNED,
                OUT p_pemesanan_id BIGINT UNSIGNED
            )
            BEGIN
                DECLARE v_nama_paket VARCHAR(150);
                DECLARE v_harga_paket DECIMAL(15,2);
                DECLARE v_klien_exists INT DEFAULT 0;

                SELECT COUNT(*) INTO v_klien_exists
                FROM klien
                WHERE id = p_klien_id AND tenant_id = p_tenant_id;

                IF v_klien_exists = 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Klien tidak ditemukan pada tenant ini';
                END IF;

                SELECT nama_paket, harga
                INTO v_nama_paket, v_harga_paket
                FROM paket_wo
                WHERE id = p_paket_wo_id AND tenant_id = p_tenant_id
                LIMIT 1;

                IF v_nama_paket IS NULL THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paket pernikahan tidak ditemukan pada tenant ini';
                END IF;

                SET @wedplan_actor_id = p_actor_id;

                INSERT INTO pemesanan (
                    tenant_id, nomor_pemesanan, klien_id, paket_wo_id,
                    tanggal_acara, lokasi_acara, jumlah_tamu, catatan,
                    total_harga, status_pemesanan, created_at, updated_at
                ) VALUES (
                    p_tenant_id, p_nomor_pemesanan, p_klien_id, p_paket_wo_id,
                    p_tanggal_acara, p_lokasi_acara, p_jumlah_tamu, p_catatan,
                    v_harga_paket, 'Menunggu Konfirmasi', NOW(), NOW()
                );

                SET p_pemesanan_id = LAST_INSERT_ID();

                INSERT INTO detail_pemesanan (
                    tenant_id, pemesanan_id, vendor_id, nama_item, tipe_item,
                    qty, harga_satuan, subtotal, catatan, created_at, updated_at
                ) VALUES (
                    p_tenant_id, p_pemesanan_id, NULL, v_nama_paket, 'paket',
                    1, v_harga_paket, v_harga_paket, 'Paket utama pernikahan', NOW(), NOW()
                );

                CALL sp_hitung_total_transaksi(p_tenant_id, p_pemesanan_id);
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE sp_update_status_pemesanan(
                IN p_tenant_id BIGINT UNSIGNED,
                IN p_pemesanan_id BIGINT UNSIGNED,
                IN p_status_baru VARCHAR(50),
                IN p_actor_id BIGINT UNSIGNED,
                IN p_catatan TEXT
            )
            BEGIN
                SET @wedplan_actor_id = p_actor_id;
                SET @wedplan_status_note = p_catatan;

                UPDATE pemesanan
                SET status_pemesanan = p_status_baru,
                    updated_at = NOW()
                WHERE tenant_id = p_tenant_id
                  AND id = p_pemesanan_id;

                SET @wedplan_status_note = NULL;
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE PROCEDURE sp_proses_pembayaran(
                IN p_tenant_id BIGINT UNSIGNED,
                IN p_pembayaran_id BIGINT UNSIGNED,
                IN p_keputusan VARCHAR(30),
                IN p_verified_by BIGINT UNSIGNED,
                IN p_catatan TEXT
            )
            BEGIN
                DECLARE v_pemesanan_id BIGINT UNSIGNED;
                DECLARE v_sisa DECIMAL(15,2) DEFAULT 0.00;
                DECLARE v_status_akhir VARCHAR(40);

                SELECT pemesanan_id
                INTO v_pemesanan_id
                FROM pembayaran
                WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id
                LIMIT 1;

                IF v_pemesanan_id IS NULL THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data pembayaran tidak ditemukan pada tenant ini';
                END IF;

                SET @wedplan_actor_id = p_verified_by;

                IF p_keputusan = 'ditolak' THEN
                    UPDATE pembayaran
                    SET status_pembayaran = 'Ditolak',
                        verified_by = p_verified_by,
                        verified_at = NOW(),
                        catatan_verifikasi = p_catatan,
                        updated_at = NOW()
                    WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id;
                ELSE
                    UPDATE pembayaran
                    SET status_pembayaran = 'Sebagian Dibayar',
                        verified_by = p_verified_by,
                        verified_at = NOW(),
                        catatan_verifikasi = p_catatan,
                        updated_at = NOW()
                    WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id;

                    SET v_sisa = fn_sisa_pembayaran(p_tenant_id, v_pemesanan_id);
                    IF v_sisa <= 0.00 THEN
                        SET v_status_akhir = 'Lunas';
                    ELSE
                        SET v_status_akhir = 'Sebagian Dibayar';
                    END IF;

                    IF v_status_akhir = 'Lunas' THEN
                        UPDATE pembayaran
                        SET status_pembayaran = 'Lunas',
                            updated_at = NOW()
                        WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id;
                    END IF;
                END IF;
            END
        SQL);

        // 3. TRIGGERS
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_pemesanan_after_insert
            AFTER INSERT ON pemesanan
            FOR EACH ROW
            BEGIN
                INSERT INTO riwayat_status_pemesanan (
                    tenant_id, pemesanan_id, status_sebelumnya, status_baru, catatan, diubah_oleh, created_at, updated_at
                ) VALUES (
                    NEW.tenant_id, NEW.id, NULL, NEW.status_pemesanan, 'Pemesanan dibuat', @wedplan_actor_id, NOW(), NOW()
                );

                INSERT INTO audit_log (
                    tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
                ) VALUES (
                    NEW.tenant_id, @wedplan_actor_id, 'CREATE_PEMESANAN', 'pemesanan', NEW.id,
                    NULL,
                    CONCAT('{"nomor_pemesanan":"', NEW.nomor_pemesanan, '","status":"', NEW.status_pemesanan, '","total_harga":', NEW.total_harga, '}'),
                    NOW(), NOW()
                );
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_pemesanan_after_update
            AFTER UPDATE ON pemesanan
            FOR EACH ROW
            BEGIN
                IF OLD.status_pemesanan <> NEW.status_pemesanan THEN
                    INSERT INTO riwayat_status_pemesanan (
                        tenant_id, pemesanan_id, status_sebelumnya, status_baru, catatan, diubah_oleh, created_at, updated_at
                    ) VALUES (
                        NEW.tenant_id, NEW.id, OLD.status_pemesanan, NEW.status_pemesanan,
                        COALESCE(@wedplan_status_note, 'Perubahan status pemesanan'),
                        @wedplan_actor_id, NOW(), NOW()
                    );

                    INSERT INTO audit_log (
                        tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
                    ) VALUES (
                        NEW.tenant_id, @wedplan_actor_id, 'UPDATE_STATUS_PEMESANAN', 'pemesanan', NEW.id,
                        CONCAT('{"status":"', OLD.status_pemesanan, '"}'),
                        CONCAT('{"status":"', NEW.status_pemesanan, '"}'),
                        NOW(), NOW()
                    );
                END IF;
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_pembayaran_after_update
            AFTER UPDATE ON pembayaran
            FOR EACH ROW
            BEGIN
                DECLARE v_sisa DECIMAL(15,2);
                DECLARE v_status_pesan VARCHAR(50);

                IF OLD.status_pembayaran <> NEW.status_pembayaran THEN
                    INSERT INTO audit_log (
                        tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
                    ) VALUES (
                        NEW.tenant_id, COALESCE(NEW.verified_by, @wedplan_actor_id), 'UPDATE_STATUS_PEMBAYARAN', 'pembayaran', NEW.id,
                        CONCAT('{"status":"', OLD.status_pembayaran, '"}'),
                        CONCAT('{"status":"', NEW.status_pembayaran, '","jumlah":', NEW.jumlah, '}'),
                        NOW(), NOW()
                    );

                    IF NEW.status_pembayaran IN ('Sebagian Dibayar', 'Lunas') THEN
                        SET v_sisa = fn_sisa_pembayaran(NEW.tenant_id, NEW.pemesanan_id);
                        SELECT status_pemesanan INTO v_status_pesan
                        FROM pemesanan
                        WHERE id = NEW.pemesanan_id AND tenant_id = NEW.tenant_id
                        LIMIT 1;

                        IF v_sisa <= 0.00 AND v_status_pesan IN ('Menunggu Konfirmasi', 'Dikonfirmasi', 'Menunggu Pembayaran') THEN
                            SET @wedplan_actor_id = COALESCE(NEW.verified_by, @wedplan_actor_id);
                            SET @wedplan_status_note = 'Pembayaran lunas terverifikasi otomatis masuk tahap persiapan';
                            UPDATE pemesanan
                            SET status_pemesanan = 'Dalam Persiapan',
                                updated_at = NOW()
                            WHERE id = NEW.pemesanan_id AND tenant_id = NEW.tenant_id;
                            SET @wedplan_status_note = NULL;
                        END IF;
                    END IF;
                END IF;
            END
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_pengeluaran_after_insert
            AFTER INSERT ON pengeluaran
            FOR EACH ROW
            BEGIN
                INSERT INTO audit_log (
                    tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
                ) VALUES (
                    NEW.tenant_id, @wedplan_actor_id, 'CREATE_PENGELUARAN', 'pengeluaran', NEW.id,
                    NULL,
                    CONCAT('{"anggaran_id":', NEW.anggaran_id, ',"jumlah":', NEW.jumlah, '}'),
                    NOW(), NOW()
                );
            END
        SQL);

        // 4. VIEWS (Every view explicitly projects tenant_id to enforce tenant-scoped querying)
        DB::unprepared(<<<'SQL'
            CREATE VIEW vw_rekap_pemesanan AS
            SELECT
                pm.id,
                pm.tenant_id,
                t.nama_perusahaan,
                pm.nomor_pemesanan,
                pm.klien_id,
                k.nama AS nama_klien,
                pm.paket_wo_id,
                pk.nama_paket,
                pm.tanggal_acara,
                pm.lokasi_acara,
                pm.jumlah_tamu,
                pm.total_harga,
                fn_total_pembayaran(pm.tenant_id, pm.id) AS total_dibayar,
                fn_sisa_pembayaran(pm.tenant_id, pm.id) AS sisa_tagihan,
                pm.status_pemesanan,
                pm.created_at
            FROM pemesanan pm
            JOIN tenants t ON t.id = pm.tenant_id
            JOIN klien k ON k.id = pm.klien_id AND k.tenant_id = pm.tenant_id
            JOIN paket_wo pk ON pk.id = pm.paket_wo_id AND pk.tenant_id = pm.tenant_id
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE VIEW vw_rekap_pembayaran AS
            SELECT
                pb.id,
                pb.tenant_id,
                pb.pemesanan_id,
                pm.nomor_pemesanan,
                k.nama AS nama_klien,
                pb.kode_pembayaran,
                pb.jenis_pembayaran,
                pb.jumlah,
                pb.tanggal_bayar,
                pb.metode_pembayaran,
                pb.status_pembayaran,
                pb.verified_at,
                pb.created_at
            FROM pembayaran pb
            JOIN pemesanan pm ON pm.id = pb.pemesanan_id AND pm.tenant_id = pb.tenant_id
            JOIN klien k ON k.id = pm.klien_id AND k.tenant_id = pm.tenant_id
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE VIEW vw_rekap_pendapatan_tenant AS
            SELECT
                pb.tenant_id,
                t.nama_perusahaan,
                DATE_FORMAT(COALESCE(pb.tanggal_bayar, DATE(pb.created_at)), '%Y-%m') AS periode_bulan,
                COUNT(pb.id) AS jumlah_transaksi,
                COALESCE(SUM(pb.jumlah), 0.00) AS total_pendapatan
            FROM pembayaran pb
            JOIN tenants t ON t.id = pb.tenant_id
            WHERE pb.status_pembayaran IN ('Sebagian Dibayar', 'Lunas')
            GROUP BY pb.tenant_id, t.nama_perusahaan, DATE_FORMAT(COALESCE(pb.tanggal_bayar, DATE(pb.created_at)), '%Y-%m')
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE VIEW vw_rekap_pengeluaran AS
            SELECT
                pg.id,
                pg.tenant_id,
                pg.anggaran_id,
                a.acara_id,
                ac.nama_acara,
                kp.nama_kategori AS kategori_pengeluaran,
                v.nama_vendor,
                pg.deskripsi,
                pg.jumlah,
                pg.tanggal_pengeluaran
            FROM pengeluaran pg
            JOIN anggaran a ON a.id = pg.anggaran_id AND a.tenant_id = pg.tenant_id
            JOIN acara ac ON ac.id = a.acara_id AND ac.tenant_id = a.tenant_id
            JOIN kategori_pengeluaran kp ON kp.id = pg.kategori_pengeluaran_id AND kp.tenant_id = pg.tenant_id
            LEFT JOIN vendor v ON v.id = pg.vendor_id AND v.tenant_id = pg.tenant_id
        SQL);

        DB::unprepared(<<<'SQL'
            CREATE VIEW vw_rekap_acara AS
            SELECT
                ac.id,
                ac.tenant_id,
                ac.pemesanan_id,
                pm.nomor_pemesanan,
                k.nama AS nama_klien,
                ac.nama_acara,
                ac.tanggal_acara,
                ac.waktu_mulai,
                ac.waktu_selesai,
                ac.lokasi,
                ac.status_acara,
                COALESCE(ag.total_anggaran, 0.00) AS pagu_anggaran,
                fn_total_pengeluaran_acara(ac.tenant_id, ac.id) AS total_pengeluaran,
                (COALESCE(ag.total_anggaran, 0.00) - fn_total_pengeluaran_acara(ac.tenant_id, ac.id)) AS sisa_anggaran,
                (SELECT COUNT(*) FROM rundown_acara r WHERE r.acara_id = ac.id AND r.tenant_id = ac.tenant_id) AS total_rundown,
                (SELECT COUNT(*) FROM rundown_acara r WHERE r.acara_id = ac.id AND r.tenant_id = ac.tenant_id AND r.progres = 'selesai') AS rundown_selesai
            FROM acara ac
            JOIN pemesanan pm ON pm.id = ac.pemesanan_id AND pm.tenant_id = ac.tenant_id
            JOIN klien k ON k.id = pm.klien_id AND k.tenant_id = pm.tenant_id
            LEFT JOIN anggaran ag ON ag.acara_id = ac.id AND ag.tenant_id = ac.tenant_id
        SQL);
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $this->dropRoutines();
    }

    private function dropRoutines(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS vw_rekap_acara');
        DB::unprepared('DROP VIEW IF EXISTS vw_rekap_pengeluaran');
        DB::unprepared('DROP VIEW IF EXISTS vw_rekap_pendapatan_tenant');
        DB::unprepared('DROP VIEW IF EXISTS vw_rekap_pembayaran');
        DB::unprepared('DROP VIEW IF EXISTS vw_rekap_pemesanan');

        DB::unprepared('DROP TRIGGER IF EXISTS trg_pengeluaran_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pembayaran_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pemesanan_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_pemesanan_after_insert');

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_proses_pembayaran');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_update_status_pemesanan');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_tambah_pemesanan');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_hitung_total_transaksi');

        DB::unprepared('DROP FUNCTION IF EXISTS fn_total_pengeluaran_acara');
        DB::unprepared('DROP FUNCTION IF EXISTS fn_sisa_pembayaran');
        DB::unprepared('DROP FUNCTION IF EXISTS fn_total_pembayaran');
        DB::unprepared('DROP FUNCTION IF EXISTS fn_total_biaya_pemesanan');
    }
};
