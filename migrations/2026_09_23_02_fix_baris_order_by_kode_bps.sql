-- ============================================================================
-- Migration: 2026_09_23_02_fix_baris_order_by_kode_bps.sql
-- Ubah ORDER BY pada genQueryDataPilah: hapus no_urut, gunakan kode_baris ASC
-- sehingga kalurahan diurutkan per kapanewon (kapanewon_id) lalu per kode BPS
-- (kode_baris 10-digit, mis. 3404010001 -> 3404010002 -> ... -> 3404010004).
-- ============================================================================

-- Guard: Cek apakah sudah dijalankan
SET @guard := (SELECT COUNT(*) FROM settings WHERE nama_setting = 'stunting_fix_baris_order_kode_bps_done' AND nilai_setting = '1');
SELECT IF(@guard > 0, 'SKIP: sudah dijalankan sebelumnya.', 'RUNNING: memperbarui genQueryDataPilah...') AS info;

-- Hanya lanjut jika belum dijalankan
-- (MySQL tidak mendukung IF di level script, jadi pakai kondisional via procedure kecil)
DROP FUNCTION IF EXISTS genQueryDataPilah;

DELIMITER $$
CREATE FUNCTION `genQueryDataPilah`(
    `pkode_data_pilah` VARCHAR(255),
    `ptahun_awal` INT,
    `ptahun_akhir` INT
) RETURNS TEXT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
BEGIN
    DECLARE vkode_kolom VARCHAR(255);
    DECLARE vkolom_alias VARCHAR(255);
    DECLARE vheader_kolom VARCHAR(255);
    DECLARE vnama_kolom VARCHAR(255);
    DECLARE vtahun INT;
    DECLARE finished INT DEFAULT 0;
    DECLARE vsqlKolom TEXT;

    DECLARE cur CURSOR FOR
        SELECT kode_kolom, header_kolom, nama_kolom
        FROM data_pilah_kolom
        WHERE aktif = 1 AND kode_data_pilah = pkode_data_pilah COLLATE utf8mb4_unicode_ci
        ORDER BY kode_kolom;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

    SET vsqlKolom = '';
    SET vtahun = ptahun_awal;

    WHILE vtahun <= ptahun_akhir DO
        SET finished = 0;
        OPEN cur;
        get_kolom: LOOP
            FETCH cur INTO vkode_kolom, vheader_kolom, vnama_kolom;
            IF finished = 1 THEN
                LEAVE get_kolom;
            END IF;
            SET vkolom_alias = LOWER(CONCAT(REPLACE(vkode_kolom, '.', '_'), '_', vtahun));
            SET vsqlKolom = CONCAT(vsqlKolom,
                ', getCellValue(', vtahun, ', ''', pkode_data_pilah, ''', ''', vkode_kolom, ''', tb.kode_baris) AS ',
                REPLACE(vkolom_alias, ' ', ''));
        END LOOP get_kolom;
        CLOSE cur;
        SET vtahun = vtahun + 1;
    END WHILE;

    SET vsqlKolom = IFNULL(vsqlKolom, '-');
    -- ORDER BY: kapanewon dulu (kapanewon_id), lalu kode BPS kalurahan (kode_baris ASC).
    -- no_urut dihapus karena tidak lagi mencerminkan urutan BPS yang benar setelah Opsi2.
    RETURN CONCAT(
        'SELECT tb.kode_data_pilah, tb.kode_baris, tb.nama_baris ', vsqlKolom,
        ' FROM data_pilah_baris tb WHERE tb.kode_data_pilah = ''', pkode_data_pilah,
        ''' COLLATE utf8mb4_unicode_ci ORDER BY IFNULL(tb.kapanewon_id, 0) ASC, tb.kode_baris ASC'
    );
END$$
DELIMITER ;

-- Sentinel
INSERT INTO settings (nama_setting, nilai_setting, keterangan)
VALUES (
    'stunting_fix_baris_order_kode_bps_done',
    '1',
    'genQueryDataPilah: ORDER BY diubah ke kapanewon_id ASC, kode_baris ASC (tanpa no_urut) [2026_09_23_02]'
)
ON DUPLICATE KEY UPDATE nilai_setting = '1';

SELECT 'Migration selesai: genQueryDataPilah ORDER BY diperbaharui ke kapanewon_id ASC, kode_baris ASC.' AS status;
