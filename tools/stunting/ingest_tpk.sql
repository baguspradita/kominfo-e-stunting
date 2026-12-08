START TRANSACTION;
INSERT INTO data_pilah_verifikasi (kode_data_pilah, id_instansi, tahun, is_verified, verified_at, verified_by, operator_status)
VALUES ('ST95', 0, 2025, 1, NOW(), 'system', 2)
ON DUPLICATE KEY UPDATE is_verified = 1, verified_at = NOW(), operator_status = 2;
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.catin_sasaran', 114, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.catin_pendampingan', 102, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.catin', 89.47, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.bumil_sasaran', 868, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.bumil_pendampingan', 775, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.bumil', 89.29, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.bufas_sasaran', 247, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.bufas_pendampingan', 243, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.bufas', 98.38, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.baduta_sasaran', 9121, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.baduta_pendampingan', 3484, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.baduta', 38.2, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.balita_sasaran', 5363, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.balita_pendampingan', 3016, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404010', 'ST95.balita', 56.24, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (1, 2025, 89.47, 114, 102, 89.29, 868, 775, 98.38, 247, 243, 38.2, 9121, 3484, 56.24, 5363, 3016)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.catin_sasaran', 54, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.catin_pendampingan', 49, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.catin', 90.74, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.bumil_sasaran', 236, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.bumil_pendampingan', 237, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.bumil', 100.42, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.bufas_sasaran', 51, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.bufas_pendampingan', 51, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.bufas', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.baduta_sasaran', 2690, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.baduta_pendampingan', 2592, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.baduta', 96.36, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.balita_sasaran', 1372, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.balita_pendampingan', 1347, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404020', 'ST95.balita', 98.18, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (2, 2025, 90.74, 54, 49, 100.42, 236, 237, 100.0, 51, 51, 96.36, 2690, 2592, 98.18, 1372, 1347)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.catin_sasaran', 93, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.catin_pendampingan', 94, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.catin', 101.08, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.bumil_sasaran', 1033, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.bumil_pendampingan', 1008, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.bumil', 97.58, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.bufas_sasaran', 395, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.bufas_pendampingan', 392, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.bufas', 99.24, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.baduta_sasaran', 1481, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.baduta_pendampingan', 1034, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.baduta', 69.82, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.balita_sasaran', 1677, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.balita_pendampingan', 1214, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404030', 'ST95.balita', 72.39, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (3, 2025, 101.08, 93, 94, 97.58, 1033, 1008, 99.24, 395, 392, 69.82, 1481, 1034, 72.39, 1677, 1214)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.catin_sasaran', 197, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.catin_pendampingan', 152, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.catin', 77.16, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.bumil_sasaran', 1931, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.bumil_pendampingan', 1862, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.bumil', 96.43, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.bufas_sasaran', 493, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.bufas_pendampingan', 478, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.bufas', 96.96, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.baduta_sasaran', 17323, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.baduta_pendampingan', 12905, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.baduta', 74.5, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.balita_sasaran', 11031, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.balita_pendampingan', 9465, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404040', 'ST95.balita', 85.8, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (4, 2025, 77.16, 197, 152, 96.43, 1931, 1862, 96.96, 493, 478, 74.5, 17323, 12905, 85.8, 11031, 9465)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.catin_sasaran', 115, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.catin_pendampingan', 113, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.catin', 98.26, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.bumil_sasaran', 624, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.bumil_pendampingan', 607, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.bumil', 97.28, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.bufas_sasaran', 210, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.bufas_pendampingan', 201, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.bufas', 95.71, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.baduta_sasaran', 305, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.baduta_pendampingan', 293, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.baduta', 96.07, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.balita_sasaran', 4065, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.balita_pendampingan', 3757, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404050', 'ST95.balita', 92.42, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (5, 2025, 98.26, 115, 113, 97.28, 624, 607, 95.71, 210, 201, 96.07, 305, 293, 92.42, 4065, 3757)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.catin_sasaran', 131, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.catin_pendampingan', 131, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.catin', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.bumil_sasaran', 2002, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.bumil_pendampingan', 1994, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.bumil', 99.6, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.bufas_sasaran', 819, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.bufas_pendampingan', 809, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.bufas', 98.78, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.baduta_sasaran', 1696, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.baduta_pendampingan', 1569, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.baduta', 92.51, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.balita_sasaran', 2514, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.balita_pendampingan', 2436, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404060', 'ST95.balita', 96.9, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (6, 2025, 100.0, 131, 131, 99.6, 2002, 1994, 98.78, 819, 809, 92.51, 1696, 1569, 96.9, 2514, 2436)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.catin_sasaran', 217, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.catin_pendampingan', 195, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.catin', 89.86, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.bumil_sasaran', 1989, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.bumil_pendampingan', 1703, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.bumil', 85.62, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.bufas_sasaran', 1063, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.bufas_pendampingan', 824, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.bufas', 77.52, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.baduta_sasaran', 597, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.baduta_pendampingan', 474, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.baduta', 79.4, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.balita_sasaran', 3179, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.balita_pendampingan', 1936, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404070', 'ST95.balita', 60.9, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (7, 2025, 89.86, 217, 195, 85.62, 1989, 1703, 77.52, 1063, 824, 79.4, 597, 474, 60.9, 3179, 1936)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.catin_sasaran', 136, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.catin_pendampingan', 100, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.catin', 73.53, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.bumil_sasaran', 1319, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.bumil_pendampingan', 941, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.bumil', 71.34, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.bufas_sasaran', 332, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.bufas_pendampingan', 259, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.bufas', 78.01, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.baduta_sasaran', 15399, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.baduta_pendampingan', 3011, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.baduta', 19.55, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.balita_sasaran', 7973, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.balita_pendampingan', 2593, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404080', 'ST95.balita', 32.52, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (8, 2025, 73.53, 136, 100, 71.34, 1319, 941, 78.01, 332, 259, 19.55, 15399, 3011, 32.52, 7973, 2593)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.catin_sasaran', 223, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.catin_pendampingan', 222, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.catin', 99.55, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.bumil_sasaran', 1548, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.bumil_pendampingan', 1532, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.bumil', 98.97, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.bufas_sasaran', 387, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.bufas_pendampingan', 366, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.bufas', 94.57, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.baduta_sasaran', 18592, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.baduta_pendampingan', 5290, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.baduta', 28.45, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.balita_sasaran', 9635, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.balita_pendampingan', 6897, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404090', 'ST95.balita', 71.58, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (9, 2025, 99.55, 223, 222, 98.97, 1548, 1532, 94.57, 387, 366, 28.45, 18592, 5290, 71.58, 9635, 6897)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.catin_sasaran', 276, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.catin_pendampingan', 261, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.catin', 94.57, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.bumil_sasaran', 1534, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.bumil_pendampingan', 1128, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.bumil', 73.53, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.bufas_sasaran', 641, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.bufas_pendampingan', 406, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.bufas', 63.34, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.baduta_sasaran', 12952, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.baduta_pendampingan', 5226, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.baduta', 40.35, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.balita_sasaran', 7433, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.balita_pendampingan', 3053, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404100', 'ST95.balita', 41.07, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (10, 2025, 94.57, 276, 261, 73.53, 1534, 1128, 63.34, 641, 406, 40.35, 12952, 5226, 41.07, 7433, 3053)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.catin_sasaran', 234, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.catin_pendampingan', 227, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.catin', 97.01, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.bumil_sasaran', 1798, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.bumil_pendampingan', 1598, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.bumil', 88.88, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.bufas_sasaran', 570, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.bufas_pendampingan', 542, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.bufas', 95.09, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.baduta_sasaran', 16672, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.baduta_pendampingan', 3253, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.baduta', 19.51, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.balita_sasaran', 11628, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.balita_pendampingan', 6500, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404110', 'ST95.balita', 55.9, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (11, 2025, 97.01, 234, 227, 88.88, 1798, 1598, 95.09, 570, 542, 19.51, 16672, 3253, 55.9, 11628, 6500)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.catin_sasaran', 191, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.catin_pendampingan', 185, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.catin', 96.86, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.bumil_sasaran', 870, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.bumil_pendampingan', 850, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.bumil', 97.7, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.bufas_sasaran', 407, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.bufas_pendampingan', 396, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.bufas', 97.3, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.baduta_sasaran', 736, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.baduta_pendampingan', 732, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.baduta', 99.46, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.balita_sasaran', 823, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.balita_pendampingan', 814, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404120', 'ST95.balita', 98.91, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (12, 2025, 96.86, 191, 185, 97.7, 870, 850, 97.3, 407, 396, 99.46, 736, 732, 98.91, 823, 814)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.catin_sasaran', 124, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.catin_pendampingan', 120, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.catin', 96.77, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.bumil_sasaran', 1267, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.bumil_pendampingan', 1214, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.bumil', 95.82, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.bufas_sasaran', 661, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.bufas_pendampingan', 541, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.bufas', 81.85, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.baduta_sasaran', 1608, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.baduta_pendampingan', 1067, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.baduta', 66.36, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.balita_sasaran', 2821, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.balita_pendampingan', 2032, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404130', 'ST95.balita', 72.03, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (13, 2025, 96.77, 124, 120, 95.82, 1267, 1214, 81.85, 661, 541, 66.36, 1608, 1067, 72.03, 2821, 2032)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.catin_sasaran', 161, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.catin_pendampingan', 154, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.catin', 95.65, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.bumil_sasaran', 1588, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.bumil_pendampingan', 1435, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.bumil', 90.37, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.bufas_sasaran', 469, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.bufas_pendampingan', 449, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.bufas', 95.74, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.baduta_sasaran', 11144, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.baduta_pendampingan', 6035, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.baduta', 54.15, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.balita_sasaran', 7031, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.balita_pendampingan', 4429, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404140', 'ST95.balita', 62.99, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (14, 2025, 95.65, 161, 154, 90.37, 1588, 1435, 95.74, 469, 449, 54.15, 11144, 6035, 62.99, 7031, 4429)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.catin_sasaran', 116, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.catin_pendampingan', 110, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.catin', 94.83, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.bumil_sasaran', 914, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.bumil_pendampingan', 830, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.bumil', 90.81, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.bufas_sasaran', 289, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.bufas_pendampingan', 278, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.bufas', 96.19, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.baduta_sasaran', 1508, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.baduta_pendampingan', 442, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.baduta', 29.31, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.balita_sasaran', 939, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.balita_pendampingan', 377, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404150', 'ST95.balita', 40.15, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (15, 2025, 94.83, 116, 110, 90.81, 914, 830, 96.19, 289, 278, 29.31, 1508, 442, 40.15, 939, 377)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.catin_sasaran', 95, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.catin_pendampingan', 84, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.catin', 88.42, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.bumil_sasaran', 996, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.bumil_pendampingan', 743, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.bumil', 74.6, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.bufas_sasaran', 295, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.bufas_pendampingan', 235, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.bufas', 79.66, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.baduta_sasaran', 2984, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.baduta_pendampingan', 621, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.baduta', 20.81, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.balita_sasaran', 5734, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.balita_pendampingan', 2458, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404160', 'ST95.balita', 42.87, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (16, 2025, 88.42, 95, 84, 74.6, 996, 743, 79.66, 295, 235, 20.81, 2984, 621, 42.87, 5734, 2458)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.catin_sasaran', 48, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.catin_pendampingan', 48, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.catin', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.bumil_sasaran', 327, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.bumil_pendampingan', 327, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.bumil', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.bufas_sasaran', 84, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.bufas_pendampingan', 84, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.bufas', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.baduta_sasaran', 21, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.baduta_pendampingan', 11, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.baduta', 52.38, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.balita_sasaran', 1407, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.balita_pendampingan', 1407, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2025, 'ST95', '3404170', 'ST95.balita', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (17, 2025, 100.0, 48, 48, 100.0, 327, 327, 100.0, 84, 84, 52.38, 21, 11, 100.0, 1407, 1407)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_verifikasi (kode_data_pilah, id_instansi, tahun, is_verified, verified_at, verified_by, operator_status)
VALUES ('ST95', 0, 2026, 1, NOW(), 'system', 2)
ON DUPLICATE KEY UPDATE is_verified = 1, verified_at = NOW(), operator_status = 2;
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.catin_sasaran', 42, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.catin_pendampingan', 34, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.catin', 80.95, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.bumil_sasaran', 333, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.bumil_pendampingan', 287, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.bumil', 86.19, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.bufas_sasaran', 115, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.bufas_pendampingan', 110, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.bufas', 95.65, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.baduta_sasaran', 1820, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.baduta_pendampingan', 1038, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.baduta', 57.03, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.balita_sasaran', 3471, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.balita_pendampingan', 1469, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404010', 'ST95.balita', 42.32, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (1, 2026, 80.95, 42, 34, 86.19, 333, 287, 95.65, 115, 110, 57.03, 1820, 1038, 42.32, 3471, 1469)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.catin_sasaran', 24, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.catin_pendampingan', 18, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.catin', 75.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.bumil_sasaran', 319, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.bumil_pendampingan', 304, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.bumil', 95.3, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.bufas_sasaran', 93, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.bufas_pendampingan', 89, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.bufas', 95.7, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.baduta_sasaran', 1704, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.baduta_pendampingan', 1622, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.baduta', 95.19, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.balita_sasaran', 3076, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.balita_pendampingan', 2994, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404020', 'ST95.balita', 97.33, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (2, 2026, 75.0, 24, 18, 95.3, 319, 304, 95.7, 93, 89, 95.19, 1704, 1622, 97.33, 3076, 2994)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.catin_sasaran', 45, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.catin_pendampingan', 44, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.catin', 97.78, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.bumil_sasaran', 530, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.bumil_pendampingan', 498, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.bumil', 93.96, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.bufas_sasaran', 160, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.bufas_pendampingan', 158, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.bufas', 98.75, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.baduta_sasaran', 753, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.baduta_pendampingan', 484, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.baduta', 64.28, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.balita_sasaran', 697, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.balita_pendampingan', 393, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404030', 'ST95.balita', 56.38, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (3, 2026, 97.78, 45, 44, 93.96, 530, 498, 98.75, 160, 158, 64.28, 753, 484, 56.38, 697, 393)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.catin_sasaran', 55, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.catin_pendampingan', 47, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.catin', 85.45, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.bumil_sasaran', 740, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.bumil_pendampingan', 750, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.bumil', 101.35, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.bufas_sasaran', 163, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.bufas_pendampingan', 168, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.bufas', 103.07, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.baduta_sasaran', 3788, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.baduta_pendampingan', 3651, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.baduta', 96.38, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.balita_sasaran', 6281, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.balita_pendampingan', 5274, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404040', 'ST95.balita', 83.97, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (4, 2026, 85.45, 55, 47, 101.35, 740, 750, 103.07, 163, 168, 96.38, 3788, 3651, 83.97, 6281, 5274)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.catin_sasaran', 96, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.catin_pendampingan', 96, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.catin', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.bumil_sasaran', 611, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.bumil_pendampingan', 611, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.bumil', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.bufas_sasaran', 228, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.bufas_pendampingan', 224, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.bufas', 98.25, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.baduta_sasaran', 3240, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.baduta_pendampingan', 3058, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.baduta', 94.38, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.balita_sasaran', 211, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.balita_pendampingan', 153, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404050', 'ST95.balita', 72.51, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (5, 2026, 100.0, 96, 96, 100.0, 611, 611, 98.25, 228, 224, 94.38, 3240, 3058, 72.51, 211, 153)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.catin_sasaran', 54, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.catin_pendampingan', 45, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.catin', 83.33, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.bumil_sasaran', 721, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.bumil_pendampingan', 687, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.bumil', 95.28, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.bufas_sasaran', 241, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.bufas_pendampingan', 241, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.bufas', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.baduta_sasaran', 1026, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.baduta_pendampingan', 933, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.baduta', 90.94, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.balita_sasaran', 888, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.balita_pendampingan', 768, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404060', 'ST95.balita', 86.49, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (6, 2026, 83.33, 54, 45, 95.28, 721, 687, 100.0, 241, 241, 90.94, 1026, 933, 86.49, 888, 768)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.catin_sasaran', 93, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.catin_pendampingan', 90, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.catin', 96.77, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.bumil_sasaran', 578, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.bumil_pendampingan', 554, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.bumil', 95.85, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.bufas_sasaran', 262, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.bufas_pendampingan', 231, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.bufas', 88.17, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.baduta_sasaran', 1174, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.baduta_pendampingan', 615, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.baduta', 52.39, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.balita_sasaran', 233, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.balita_pendampingan', 109, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404070', 'ST95.balita', 46.78, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (7, 2026, 96.77, 93, 90, 95.85, 578, 554, 88.17, 262, 231, 52.39, 1174, 615, 46.78, 233, 109)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.catin_sasaran', 76, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.catin_pendampingan', 60, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.catin', 78.95, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.bumil_sasaran', 597, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.bumil_pendampingan', 465, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.bumil', 77.89, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.bufas_sasaran', 169, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.bufas_pendampingan', 144, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.bufas', 85.21, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.baduta_sasaran', 1821, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.baduta_pendampingan', 1448, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.baduta', 79.52, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.balita_sasaran', 2054, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.balita_pendampingan', 1773, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404080', 'ST95.balita', 86.32, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (8, 2026, 78.95, 76, 60, 77.89, 597, 465, 85.21, 169, 144, 79.52, 1821, 1448, 86.32, 2054, 1773)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.catin_sasaran', 79, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.catin_pendampingan', 75, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.catin', 94.94, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.bumil_sasaran', 653, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.bumil_pendampingan', 649, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.bumil', 99.39, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.bufas_sasaran', 149, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.bufas_pendampingan', 147, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.bufas', 98.66, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.baduta_sasaran', 3129, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.baduta_pendampingan', 2219, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.baduta', 70.92, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.balita_sasaran', 6587, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.balita_pendampingan', 1929, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404090', 'ST95.balita', 29.28, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (9, 2026, 94.94, 79, 75, 99.39, 653, 649, 98.66, 149, 147, 70.92, 3129, 2219, 29.28, 6587, 1929)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.catin_sasaran', 81, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.catin_pendampingan', 77, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.catin', 95.06, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.bumil_sasaran', 723, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.bumil_pendampingan', 627, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.bumil', 86.72, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.bufas_sasaran', 209, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.bufas_pendampingan', 207, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.bufas', 99.04, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.baduta_sasaran', 2896, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.baduta_pendampingan', 1940, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.baduta', 66.99, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.balita_sasaran', 4273, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.balita_pendampingan', 1462, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404100', 'ST95.balita', 34.21, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (10, 2026, 95.06, 81, 77, 86.72, 723, 627, 99.04, 209, 207, 66.99, 2896, 1940, 34.21, 4273, 1462)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.catin_sasaran', 84, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.catin_pendampingan', 80, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.catin', 95.24, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.bumil_sasaran', 635, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.bumil_pendampingan', 584, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.bumil', 91.97, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.bufas_sasaran', 182, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.bufas_pendampingan', 170, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.bufas', 93.41, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.baduta_sasaran', 3359, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.baduta_pendampingan', 1984, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.baduta', 59.07, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.balita_sasaran', 5668, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.balita_pendampingan', 1577, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404110', 'ST95.balita', 27.82, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (11, 2026, 95.24, 84, 80, 91.97, 635, 584, 93.41, 182, 170, 59.07, 3359, 1984, 27.82, 5668, 1577)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.catin_sasaran', 107, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.catin_pendampingan', 103, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.catin', 96.26, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.bumil_sasaran', 506, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.bumil_pendampingan', 488, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.bumil', 96.44, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.bufas_sasaran', 256, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.bufas_pendampingan', 248, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.bufas', 96.88, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.baduta_sasaran', 513, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.baduta_pendampingan', 503, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.baduta', 98.05, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.balita_sasaran', 400, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.balita_pendampingan', 394, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404120', 'ST95.balita', 98.5, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (12, 2026, 96.26, 107, 103, 96.44, 506, 488, 96.88, 256, 248, 98.05, 513, 503, 98.5, 400, 394)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.catin_sasaran', 46, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.catin_pendampingan', 46, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.catin', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.bumil_sasaran', 537, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.bumil_pendampingan', 521, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.bumil', 97.02, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.bufas_sasaran', 247, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.bufas_pendampingan', 231, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.bufas', 93.52, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.baduta_sasaran', 1006, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.baduta_pendampingan', 816, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.baduta', 81.11, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.balita_sasaran', 760, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.balita_pendampingan', 558, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404130', 'ST95.balita', 73.42, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (13, 2026, 100.0, 46, 46, 97.02, 537, 521, 93.52, 247, 231, 81.11, 1006, 816, 73.42, 760, 558)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.catin_sasaran', 80, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.catin_pendampingan', 79, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.catin', 98.75, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.bumil_sasaran', 601, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.bumil_pendampingan', 545, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.bumil', 90.68, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.bufas_sasaran', 180, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.bufas_pendampingan', 173, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.bufas', 96.11, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.baduta_sasaran', 2512, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.baduta_pendampingan', 1788, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.baduta', 71.18, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.balita_sasaran', 4603, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.balita_pendampingan', 2590, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404140', 'ST95.balita', 56.27, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (14, 2026, 98.75, 80, 79, 90.68, 601, 545, 96.11, 180, 173, 71.18, 2512, 1788, 56.27, 4603, 2590)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.catin_sasaran', 40, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.catin_pendampingan', 40, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.catin', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.bumil_sasaran', 347, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.bumil_pendampingan', 314, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.bumil', 90.49, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.bufas_sasaran', 116, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.bufas_pendampingan', 114, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.bufas', 98.28, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.baduta_sasaran', 361, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.baduta_pendampingan', 132, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.baduta', 36.57, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.balita_sasaran', 611, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.balita_pendampingan', 214, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404150', 'ST95.balita', 35.02, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (15, 2026, 100.0, 40, 40, 90.49, 347, 314, 98.28, 116, 114, 36.57, 361, 132, 35.02, 611, 214)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.catin_sasaran', 23, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.catin_pendampingan', 16, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.catin', 69.57, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.bumil_sasaran', 370, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.bumil_pendampingan', 294, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.bumil', 79.46, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.bufas_sasaran', 78, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.bufas_pendampingan', 68, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.bufas', 87.18, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.baduta_sasaran', 2098, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.baduta_pendampingan', 1092, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.baduta', 52.05, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.balita_sasaran', 743, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.balita_pendampingan', 155, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404160', 'ST95.balita', 20.86, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (16, 2026, 69.57, 23, 16, 79.46, 370, 294, 87.18, 78, 68, 52.05, 2098, 1092, 20.86, 743, 155)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.catin_sasaran', 19, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.catin_pendampingan', 19, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.catin', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.bumil_sasaran', 409, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.bumil_pendampingan', 409, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.bumil', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.bufas_sasaran', 80, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.bufas_pendampingan', 80, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.bufas', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.baduta_sasaran', 1658, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.baduta_pendampingan', 1658, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.baduta', 100.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.balita_sasaran', 0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.balita_pendampingan', 0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO data_pilah_cell (tahun, kode_data_pilah, kode_baris, kode_kolom, val, id_instansi)
VALUES (2026, 'ST95', '3404170', 'ST95.balita', 0.0, 0)
ON DUPLICATE KEY UPDATE val = VALUES(val);
INSERT INTO stunting_tpk (kapanewon_id, tahun, catin, catin_sasaran, catin_pendampingan, bumil, bumil_sasaran, bumil_pendampingan, bufas, bufas_sasaran, bufas_pendampingan, baduta, baduta_sasaran, baduta_pendampingan, balita, balita_sasaran, balita_pendampingan)
VALUES (17, 2026, 100.0, 19, 19, 100.0, 409, 409, 100.0, 80, 80, 100.0, 1658, 1658, 0.0, 0, 0)
ON DUPLICATE KEY UPDATE catin = VALUES(catin), catin_sasaran = VALUES(catin_sasaran), catin_pendampingan = VALUES(catin_pendampingan), bumil = VALUES(bumil), bumil_sasaran = VALUES(bumil_sasaran), bumil_pendampingan = VALUES(bumil_pendampingan), bufas = VALUES(bufas), bufas_sasaran = VALUES(bufas_sasaran), bufas_pendampingan = VALUES(bufas_pendampingan), baduta = VALUES(baduta), baduta_sasaran = VALUES(baduta_sasaran), baduta_pendampingan = VALUES(baduta_pendampingan), balita = VALUES(balita), balita_sasaran = VALUES(balita_sasaran), balita_pendampingan = VALUES(balita_pendampingan);
COMMIT;