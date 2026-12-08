-- ============================================================================
-- Migration: 2026_09_23_01_opsi2_strip_prefix_kode_baris.sql
-- Opsi 2: Pengubahan Penuh di Level Database
--
-- Menghilangkan prefix DS. dari kode_baris di:
--   - data_pilah_baris (mis. "ST935.3404050002" -> "3404050002")
--   - data_pilah_cell  (mis. "ST935.3404050002" -> "3404050002")
--
-- Mengubah UNIQUE constraint data_pilah_baris:
--   FROM: UNIQUE (kode_baris)
--   TO:   UNIQUE (kode_data_pilah, kode_baris)
--
-- URUTAN PENTING:
--   1. DROP index lama (wajib SEBELUM UPDATE karena stripped value akan clash)
--   2. UPDATE data_pilah_cell (strip prefix)
--   3. UPDATE data_pilah_baris (strip prefix)
--   4. ADD index baru (kode_data_pilah, kode_baris)
--
-- Idempoten via guard sentinel 'stunting_opsi2_strip_kode_baris_done'.
-- ============================================================================

DROP PROCEDURE IF EXISTS sp_opsi2_migrate;

DELIMITER $$
CREATE PROCEDURE sp_opsi2_migrate()
BEGIN
    DECLARE v_done INT DEFAULT 0;
    DECLARE v_has_old_idx INT DEFAULT 0;
    DECLARE v_has_new_idx INT DEFAULT 0;

    -- Cek sentinel
    SELECT COUNT(*) INTO v_done
    FROM settings
    WHERE nama_setting = 'stunting_opsi2_strip_kode_baris_done' AND nilai_setting = '1';

    IF v_done = 1 THEN
        SELECT 'Migration Opsi2 sudah pernah dijalankan - dilewati (idempoten).' AS status;
    ELSE

        -- Cek apakah UNIQUE index lama (kode_baris) masih ada
        SELECT COUNT(*) INTO v_has_old_idx
        FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'data_pilah_baris'
          AND INDEX_NAME = 'kode_baris'
          AND NON_UNIQUE = 0;

        -- Cek apakah UNIQUE index baru sudah ada
        SELECT COUNT(*) INTO v_has_new_idx
        FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'data_pilah_baris'
          AND INDEX_NAME = 'uk_baris_dp_kode'
          AND NON_UNIQUE = 0;

        START TRANSACTION;

        -- ---------------------------------------------------------------
        -- STEP 1: Drop index lama SEBELUM update data
        --         (wajib pertama karena stripped values akan clash di
        --          index lama yang hanya (kode_baris) tanpa kode_data_pilah)
        -- ---------------------------------------------------------------
        IF v_has_old_idx > 0 THEN
            ALTER TABLE data_pilah_baris DROP INDEX `kode_baris`;
        END IF;

        -- ---------------------------------------------------------------
        -- STEP 2: Update data_pilah_cell — strip prefix DS.
        --         WHERE kode_baris LIKE CONCAT(kode_data_pilah, '.%')
        --         memastikan idempoten (sudah ter-strip = tidak akan match)
        -- ---------------------------------------------------------------
        UPDATE data_pilah_cell
        SET kode_baris = SUBSTRING(kode_baris, LENGTH(kode_data_pilah) + 2)
        WHERE kode_data_pilah IS NOT NULL
          AND kode_baris LIKE CONCAT(kode_data_pilah, '.%');

        -- ---------------------------------------------------------------
        -- STEP 3: Update data_pilah_baris — strip prefix DS.
        -- ---------------------------------------------------------------
        UPDATE data_pilah_baris
        SET kode_baris = SUBSTRING(kode_baris, LENGTH(kode_data_pilah) + 2)
        WHERE kode_baris LIKE CONCAT(kode_data_pilah, '.%');

        -- ---------------------------------------------------------------
        -- STEP 4: Tambah UNIQUE index baru (kode_data_pilah, kode_baris)
        -- ---------------------------------------------------------------
        IF v_has_new_idx = 0 THEN
            ALTER TABLE data_pilah_baris
                ADD UNIQUE KEY `uk_baris_dp_kode` (`kode_data_pilah`, `kode_baris`);
        END IF;

        -- ---------------------------------------------------------------
        -- STEP 5: Sentinel
        -- ---------------------------------------------------------------
        INSERT INTO settings (nama_setting, nilai_setting, keterangan)
        VALUES (
            'stunting_opsi2_strip_kode_baris_done',
            '1',
            'Opsi2 DB: prefix DS. dihapus dari kode_baris; UNIQUE index diubah ke (kode_data_pilah,kode_baris) [2026_09_23_01]'
        )
        ON DUPLICATE KEY UPDATE nilai_setting = '1';

        COMMIT;

        SELECT 'Migration Opsi2 selesai: prefix DS. dihapus, UNIQUE index diperbarui ke (kode_data_pilah, kode_baris).' AS status;

    END IF;
END$$
DELIMITER ;

CALL sp_opsi2_migrate();
DROP PROCEDURE IF EXISTS sp_opsi2_migrate;
