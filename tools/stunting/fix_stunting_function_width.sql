-- =============================================================
-- tools/stunting/fix_stunting_function_width.sql
-- Stored function legacy SIGAS genQueryDataPilah/getCellValue memakai
-- VARCHAR(10) untuk kode_data_pilah/kode_kolom/kode_baris. Kode stunting
-- 'ST92.prevalensi' (15 char) terpotong -> sel terbaca NULL di modul
-- FormatData/FormatDatagenderFix/VerifikasiDataMatrix.
-- Perlebar parameter ke VARCHAR(255) (sama dgn lebar kolom tabel).
--
-- BUKAN file migrations/ (runner melarang stored function/DELIMITER).
-- Jalankan manual:
--   mysql -u root basefw-stunting < tools/stunting/fix_stunting_function_width.sql
-- =============================================================

DROP FUNCTION IF EXISTS genQueryDataPilah;
DELIMITER $$
CREATE FUNCTION `genQueryDataPilah`(`pkode_data_pilah` VARCHAR(255), `ptahun_awal` INT, `ptahun_akhir` INT) RETURNS text CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci READS SQL DATA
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
            SET vsqlKolom = CONCAT(vsqlKolom, ', getCellValue(', vtahun, ', ''', pkode_data_pilah, ''', ''', vkode_kolom, ''', tb.kode_baris) AS ', REPLACE(vkolom_alias, ' ', ''));
        END LOOP get_kolom;
        CLOSE cur;
        SET vtahun = vtahun + 1;
    END WHILE;

    SET vsqlKolom = IFNULL(vsqlKolom, '-');
    RETURN CONCAT('SELECT tb.kode_data_pilah, tb.kode_baris, tb.nama_baris ', vsqlKolom,
                  ' FROM data_pilah_baris tb WHERE tb.kode_data_pilah=''', pkode_data_pilah,
                  ''' COLLATE utf8mb4_unicode_ci ORDER BY IFNULL(tb.kapanewon_id, 0) ASC, tb.no_urut ASC, tb.kode_baris ASC');
END$$
DELIMITER ;

DROP FUNCTION IF EXISTS getCellValue;
DELIMITER $$
CREATE FUNCTION `getCellValue`(`ptahun` INT, `pkode_data_pilah` VARCHAR(255), `pkode_kolom` VARCHAR(255), `pkode_baris` VARCHAR(255)) RETURNS double READS SQL DATA
BEGIN
    DECLARE hasil DOUBLE;
    SELECT tc.val INTO hasil FROM data_pilah_cell tc
    WHERE tc.tahun = ptahun
      AND tc.kode_baris = pkode_baris COLLATE utf8mb4_unicode_ci
      AND tc.kode_kolom = pkode_kolom COLLATE utf8mb4_unicode_ci
    LIMIT 1;
    RETURN hasil;
END$$
DELIMITER ;
