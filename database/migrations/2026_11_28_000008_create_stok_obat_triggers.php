<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * TRIGGER DATABASE
 *
 * 1. trg_detail_pemberian_after_insert
 *    Setiap obat diberikan ke siswa (detail_pemberian_obat), otomatis tercatat
 *    sebagai transaksi_obat jenis "keluar".
 * 2. trg_detail_pemberian_after_delete
 *    Jika pemberian obat dibatalkan, otomatis tercatat transaksi "masuk" (retur).
 * 3. trg_transaksi_obat_before_insert
 *    Menolak transaksi keluar bila stok obat tidak mencukupi (memicu rollback).
 * 4. trg_transaksi_obat_after_insert
 *    Menyesuaikan stok di tabel obat (masuk = +, keluar = -).
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->down();

        if (DB::getDriverName() === 'sqlite') {
            $this->sqlite();

            return;
        }

        DB::unprepared("
            CREATE TRIGGER trg_transaksi_obat_before_insert
            BEFORE INSERT ON transaksi_obat
            FOR EACH ROW
            BEGIN
                DECLARE stok_sekarang INT;
                IF NEW.jenis_transaksi = 'keluar' THEN
                    SELECT stok INTO stok_sekarang FROM obat WHERE id = NEW.obat_id;
                    IF stok_sekarang < NEW.jumlah THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok obat tidak mencukupi';
                    END IF;
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_transaksi_obat_after_insert
            AFTER INSERT ON transaksi_obat
            FOR EACH ROW
            BEGIN
                IF NEW.jenis_transaksi = 'masuk' THEN
                    UPDATE obat SET stok = stok + NEW.jumlah, updated_at = NOW() WHERE id = NEW.obat_id;
                ELSE
                    UPDATE obat SET stok = stok - NEW.jumlah, updated_at = NOW() WHERE id = NEW.obat_id;
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_detail_pemberian_after_insert
            AFTER INSERT ON detail_pemberian_obat
            FOR EACH ROW
            BEGIN
                INSERT INTO transaksi_obat (obat_id, jenis_transaksi, jumlah, tanggal, keterangan, created_at, updated_at)
                VALUES (NEW.obat_id, 'keluar', NEW.jumlah, CURDATE(), CONCAT('Pemberian obat kunjungan #', NEW.kunjungan_id), NOW(), NOW());
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_detail_pemberian_after_delete
            AFTER DELETE ON detail_pemberian_obat
            FOR EACH ROW
            BEGIN
                INSERT INTO transaksi_obat (obat_id, jenis_transaksi, jumlah, tanggal, keterangan, created_at, updated_at)
                VALUES (OLD.obat_id, 'masuk', OLD.jumlah, CURDATE(), CONCAT('Retur/pembatalan obat kunjungan #', OLD.kunjungan_id), NOW(), NOW());
            END
        ");
    }

    private function sqlite(): void
    {
        DB::unprepared("
            CREATE TRIGGER trg_transaksi_obat_before_insert
            BEFORE INSERT ON transaksi_obat
            WHEN NEW.jenis_transaksi = 'keluar' AND (SELECT stok FROM obat WHERE id = NEW.obat_id) < NEW.jumlah
            BEGIN
                SELECT RAISE(ABORT, 'Stok obat tidak mencukupi');
            END;
        ");
        DB::unprepared("
            CREATE TRIGGER trg_transaksi_obat_after_insert
            AFTER INSERT ON transaksi_obat
            BEGIN
                UPDATE obat SET stok = stok + (CASE WHEN NEW.jenis_transaksi = 'masuk' THEN NEW.jumlah ELSE -NEW.jumlah END)
                WHERE id = NEW.obat_id;
            END;
        ");
        DB::unprepared("
            CREATE TRIGGER trg_detail_pemberian_after_insert
            AFTER INSERT ON detail_pemberian_obat
            BEGIN
                INSERT INTO transaksi_obat (obat_id, jenis_transaksi, jumlah, tanggal, keterangan, created_at, updated_at)
                VALUES (NEW.obat_id, 'keluar', NEW.jumlah, DATE('now'), 'Pemberian obat kunjungan #' || NEW.kunjungan_id, DATETIME('now'), DATETIME('now'));
            END;
        ");
        DB::unprepared("
            CREATE TRIGGER trg_detail_pemberian_after_delete
            AFTER DELETE ON detail_pemberian_obat
            BEGIN
                INSERT INTO transaksi_obat (obat_id, jenis_transaksi, jumlah, tanggal, keterangan, created_at, updated_at)
                VALUES (OLD.obat_id, 'masuk', OLD.jumlah, DATE('now'), 'Retur/pembatalan obat kunjungan #' || OLD.kunjungan_id, DATETIME('now'), DATETIME('now'));
            END;
        ");
    }

    public function down(): void
    {
        foreach ([
            'trg_transaksi_obat_before_insert',
            'trg_transaksi_obat_after_insert',
            'trg_detail_pemberian_after_insert',
            'trg_detail_pemberian_after_delete',
        ] as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger}");
        }
    }
};
