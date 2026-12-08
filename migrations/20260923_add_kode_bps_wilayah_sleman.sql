-- 20260923_add_kode_bps_wilayah_sleman.sql
-- Integrasi kode wilayah resmi BPS Kabupaten Sleman (17 Kapanewon & 86 Kalurahan)

-- 1. Skema ref_kapanewon: tambah kode_bps CHAR(7) NULL UNIQUE AFTER id
ALTER TABLE `ref_kapanewon`
  ADD COLUMN `kode_bps` CHAR(7) NULL UNIQUE AFTER `id`;

-- 2. Skema ref_kalurahan: tambah kode_bps CHAR(10) NULL UNIQUE AFTER id, kode_bps_kapanewon CHAR(7) NULL AFTER kode_bps
ALTER TABLE `ref_kalurahan`
  ADD COLUMN `kode_bps` CHAR(10) NULL UNIQUE AFTER `id`,
  ADD COLUMN `kode_bps_kapanewon` CHAR(7) NULL AFTER `kode_bps`,
  ADD KEY `ref_kalurahan_kode_bps_kapanewon_idx` (`kode_bps_kapanewon`);

-- 3. Seeding kode_bps untuk 17 Kapanewon
UPDATE `ref_kapanewon` SET `kode_bps` = '3404010' WHERE `id` = 1 AND `nama_key` = 'MOYUDAN';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404020' WHERE `id` = 2 AND `nama_key` = 'MINGGIR';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404030' WHERE `id` = 3 AND `nama_key` = 'SEYEGAN';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404040' WHERE `id` = 4 AND `nama_key` = 'GODEAN';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404050' WHERE `id` = 5 AND `nama_key` = 'GAMPING';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404060' WHERE `id` = 6 AND `nama_key` = 'MLATI';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404070' WHERE `id` = 7 AND `nama_key` = 'DEPOK';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404080' WHERE `id` = 8 AND `nama_key` = 'BERBAH';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404090' WHERE `id` = 9 AND `nama_key` = 'PRAMBANAN';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404100' WHERE `id` = 10 AND `nama_key` = 'KALASAN';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404110' WHERE `id` = 11 AND `nama_key` = 'NGEMPLAK';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404120' WHERE `id` = 12 AND `nama_key` = 'NGAGLIK';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404130' WHERE `id` = 13 AND `nama_key` = 'SLEMAN';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404140' WHERE `id` = 14 AND `nama_key` = 'TEMPEL';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404150' WHERE `id` = 15 AND `nama_key` = 'TURI';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404160' WHERE `id` = 16 AND `nama_key` = 'PAKEM';
UPDATE `ref_kapanewon` SET `kode_bps` = '3404170' WHERE `id` = 17 AND `nama_key` = 'CANGKRINGAN';

-- 4. Seeding kode_bps dan kode_bps_kapanewon untuk 86 Kalurahan
-- Kapanewon 3404010 (Moyudan)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404010001', `kode_bps_kapanewon` = '3404010' WHERE `id` = 1 AND `nama_key` = 'SUMBERRAHAYU';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404010002', `kode_bps_kapanewon` = '3404010' WHERE `id` = 2 AND `nama_key` = 'SUMBERSARI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404010003', `kode_bps_kapanewon` = '3404010' WHERE `id` = 3 AND `nama_key` = 'SUMBERAGUNG';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404010004', `kode_bps_kapanewon` = '3404010' WHERE `id` = 4 AND `nama_key` = 'SUMBERARUM';

-- Kapanewon 3404020 (Minggir)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404020001', `kode_bps_kapanewon` = '3404020' WHERE `id` = 5 AND `nama_key` = 'SENDANGMULYO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404020002', `kode_bps_kapanewon` = '3404020' WHERE `id` = 6 AND `nama_key` = 'SENDANGARUM';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404020003', `kode_bps_kapanewon` = '3404020' WHERE `id` = 7 AND `nama_key` = 'SENDANGREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404020004', `kode_bps_kapanewon` = '3404020' WHERE `id` = 8 AND `nama_key` = 'SENDANGSARI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404020005', `kode_bps_kapanewon` = '3404020' WHERE `id` = 9 AND `nama_key` = 'SENDANGAGUNG';

-- Kapanewon 3404030 (Seyegan)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404030001', `kode_bps_kapanewon` = '3404030' WHERE `id` = 10 AND `nama_key` = 'MARGOLUWIH';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404030002', `kode_bps_kapanewon` = '3404030' WHERE `id` = 11 AND `nama_key` = 'MARGODADI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404030003', `kode_bps_kapanewon` = '3404030' WHERE `id` = 12 AND `nama_key` = 'MARGOMULYO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404030004', `kode_bps_kapanewon` = '3404030' WHERE `id` = 13 AND `nama_key` = 'MARGOAGUNG';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404030005', `kode_bps_kapanewon` = '3404030' WHERE `id` = 14 AND `nama_key` = 'MARGOKATON';

-- Kapanewon 3404040 (Godean)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040001', `kode_bps_kapanewon` = '3404040' WHERE `id` = 19 AND `nama_key` = 'SIDOREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040002', `kode_bps_kapanewon` = '3404040' WHERE `id` = 15 AND `nama_key` = 'SIDOLUHUR';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040003', `kode_bps_kapanewon` = '3404040' WHERE `id` = 16 AND `nama_key` = 'SIDOMULYO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040004', `kode_bps_kapanewon` = '3404040' WHERE `id` = 17 AND `nama_key` = 'SIDOAGUNG';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040005', `kode_bps_kapanewon` = '3404040' WHERE `id` = 20 AND `nama_key` = 'SIDOKARTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040006', `kode_bps_kapanewon` = '3404040' WHERE `id` = 21 AND `nama_key` = 'SIDOARUM';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404040007', `kode_bps_kapanewon` = '3404040' WHERE `id` = 18 AND `nama_key` = 'SIDOMOYO';

-- Kapanewon 3404050 (Gamping)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404050001', `kode_bps_kapanewon` = '3404050' WHERE `id` = 22 AND `nama_key` = 'BALECATUR';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404050002', `kode_bps_kapanewon` = '3404050' WHERE `id` = 23 AND `nama_key` = 'AMBARKETAWANG';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404050003', `kode_bps_kapanewon` = '3404050' WHERE `id` = 24 AND `nama_key` = 'BANYURADEN';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404050004', `kode_bps_kapanewon` = '3404050' WHERE `id` = 25 AND `nama_key` = 'NOGOTIRTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404050005', `kode_bps_kapanewon` = '3404050' WHERE `id` = 26 AND `nama_key` = 'TRIHANGGO';

-- Kapanewon 3404060 (Mlati)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404060001', `kode_bps_kapanewon` = '3404060' WHERE `id` = 27 AND `nama_key` = 'TIRTOADI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404060002', `kode_bps_kapanewon` = '3404060' WHERE `id` = 28 AND `nama_key` = 'SUMBERADI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404060003', `kode_bps_kapanewon` = '3404060' WHERE `id` = 29 AND `nama_key` = 'TLOGOADI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404060004', `kode_bps_kapanewon` = '3404060' WHERE `id` = 30 AND `nama_key` = 'SENDANGADI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404060005', `kode_bps_kapanewon` = '3404060' WHERE `id` = 31 AND `nama_key` = 'SINDUADI';

-- Kapanewon 3404070 (Depok)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404070001', `kode_bps_kapanewon` = '3404070' WHERE `id` = 34 AND `nama_key` = 'CATURTUNGGAL';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404070002', `kode_bps_kapanewon` = '3404070' WHERE `id` = 32 AND `nama_key` = 'MAGUWOHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404070003', `kode_bps_kapanewon` = '3404070' WHERE `id` = 33 AND `nama_key` = 'CONDONGCATUR';

-- Kapanewon 3404080 (Berbah)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404080001', `kode_bps_kapanewon` = '3404080' WHERE `id` = 35 AND `nama_key` = 'SENDANGTIRTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404080002', `kode_bps_kapanewon` = '3404080' WHERE `id` = 36 AND `nama_key` = 'TEGALTIRTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404080003', `kode_bps_kapanewon` = '3404080' WHERE `id` = 37 AND `nama_key` = 'JOGOTIRTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404080004', `kode_bps_kapanewon` = '3404080' WHERE `id` = 38 AND `nama_key` = 'KALITIRTO';

-- Kapanewon 3404090 (Prambanan)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404090001', `kode_bps_kapanewon` = '3404090' WHERE `id` = 39 AND `nama_key` = 'SUMBERHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404090002', `kode_bps_kapanewon` = '3404090' WHERE `id` = 40 AND `nama_key` = 'WUKIRHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404090003', `kode_bps_kapanewon` = '3404090' WHERE `id` = 41 AND `nama_key` = 'GAYAMHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404090004', `kode_bps_kapanewon` = '3404090' WHERE `id` = 42 AND `nama_key` = 'SAMBIREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404090005', `kode_bps_kapanewon` = '3404090' WHERE `id` = 43 AND `nama_key` = 'MADUREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404090006', `kode_bps_kapanewon` = '3404090' WHERE `id` = 44 AND `nama_key` = 'BOKOHARJO';

-- Kapanewon 3404100 (Kalasan)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404100001', `kode_bps_kapanewon` = '3404100' WHERE `id` = 45 AND `nama_key` = 'PURWOMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404100002', `kode_bps_kapanewon` = '3404100' WHERE `id` = 46 AND `nama_key` = 'TIRTOMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404100003', `kode_bps_kapanewon` = '3404100' WHERE `id` = 47 AND `nama_key` = 'TAMANMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404100004', `kode_bps_kapanewon` = '3404100' WHERE `id` = 48 AND `nama_key` = 'SELOMARTANI';

-- Kapanewon 3404110 (Ngemplak)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404110001', `kode_bps_kapanewon` = '3404110' WHERE `id` = 49 AND `nama_key` = 'WEDOMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404110002', `kode_bps_kapanewon` = '3404110' WHERE `id` = 51 AND `nama_key` = 'UMBULMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404110003', `kode_bps_kapanewon` = '3404110' WHERE `id` = 50 AND `nama_key` = 'WIDODOMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404110004', `kode_bps_kapanewon` = '3404110' WHERE `id` = 52 AND `nama_key` = 'BIMOMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404110005', `kode_bps_kapanewon` = '3404110' WHERE `id` = 53 AND `nama_key` = 'SINDUMARTANI';

-- Kapanewon 3404120 (Ngaglik)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404120001', `kode_bps_kapanewon` = '3404120' WHERE `id` = 57 AND `nama_key` = 'SARIHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404120002', `kode_bps_kapanewon` = '3404120' WHERE `id` = 54 AND `nama_key` = 'SINDUHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404120003', `kode_bps_kapanewon` = '3404120' WHERE `id` = 55 AND `nama_key` = 'MINOMARTANI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404120004', `kode_bps_kapanewon` = '3404120' WHERE `id` = 58 AND `nama_key` = 'SUKOHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404120005', `kode_bps_kapanewon` = '3404120' WHERE `id` = 56 AND `nama_key` = 'SARDONOHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404120006', `kode_bps_kapanewon` = '3404120' WHERE `id` = 59 AND `nama_key` = 'DONOHARJO';

-- Kapanewon 3404130 (Sleman)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404130001', `kode_bps_kapanewon` = '3404130' WHERE `id` = 60 AND `nama_key` = 'CATURHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404130002', `kode_bps_kapanewon` = '3404130' WHERE `id` = 61 AND `nama_key` = 'TRIHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404130003', `kode_bps_kapanewon` = '3404130' WHERE `id` = 62 AND `nama_key` = 'TRIDADI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404130004', `kode_bps_kapanewon` = '3404130' WHERE `id` = 63 AND `nama_key` = 'PANDOWOHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404130005', `kode_bps_kapanewon` = '3404130' WHERE `id` = 64 AND `nama_key` = 'TRIMULYO';

-- Kapanewon 3404140 (Tempel)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140001', `kode_bps_kapanewon` = '3404140' WHERE `id` = 65 AND `nama_key` = 'BANYUREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140002', `kode_bps_kapanewon` = '3404140' WHERE `id` = 66 AND `nama_key` = 'TAMBAKREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140003', `kode_bps_kapanewon` = '3404140' WHERE `id` = 67 AND `nama_key` = 'SUMBERREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140004', `kode_bps_kapanewon` = '3404140' WHERE `id` = 68 AND `nama_key` = 'PONDOKREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140005', `kode_bps_kapanewon` = '3404140' WHERE `id` = 69 AND `nama_key` = 'MOROREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140006', `kode_bps_kapanewon` = '3404140' WHERE `id` = 70 AND `nama_key` = 'MARGOREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140007', `kode_bps_kapanewon` = '3404140' WHERE `id` = 71 AND `nama_key` = 'LUMBUNGREJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404140008', `kode_bps_kapanewon` = '3404140' WHERE `id` = 72 AND `nama_key` = 'MERDIKOREJO';

-- Kapanewon 3404150 (Turi)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404150001', `kode_bps_kapanewon` = '3404150' WHERE `id` = 73 AND `nama_key` = 'BANGUNKERTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404150002', `kode_bps_kapanewon` = '3404150' WHERE `id` = 74 AND `nama_key` = 'DONOKERTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404150003', `kode_bps_kapanewon` = '3404150' WHERE `id` = 75 AND `nama_key` = 'GIRIKERTO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404150004', `kode_bps_kapanewon` = '3404150' WHERE `id` = 76 AND `nama_key` = 'WONOKERTO';

-- Kapanewon 3404160 (Pakem)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404160001', `kode_bps_kapanewon` = '3404160' WHERE `id` = 77 AND `nama_key` = 'PURWOBINANGUN';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404160002', `kode_bps_kapanewon` = '3404160' WHERE `id` = 78 AND `nama_key` = 'CANDIBINANGUN';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404160003', `kode_bps_kapanewon` = '3404160' WHERE `id` = 79 AND `nama_key` = 'HARJOBINANGUN';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404160004', `kode_bps_kapanewon` = '3404160' WHERE `id` = 80 AND `nama_key` = 'PAKEMBINANGUN';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404160005', `kode_bps_kapanewon` = '3404160' WHERE `id` = 81 AND `nama_key` = 'HARGOBINANGUN';

-- Kapanewon 3404170 (Cangkringan)
UPDATE `ref_kalurahan` SET `kode_bps` = '3404170001', `kode_bps_kapanewon` = '3404170' WHERE `id` = 82 AND `nama_key` = 'WUKIRSARI';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404170002', `kode_bps_kapanewon` = '3404170' WHERE `id` = 83 AND `nama_key` = 'ARGOMULYO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404170003', `kode_bps_kapanewon` = '3404170' WHERE `id` = 84 AND `nama_key` = 'GLAGAHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404170004', `kode_bps_kapanewon` = '3404170' WHERE `id` = 85 AND `nama_key` = 'KEPUHHARJO';
UPDATE `ref_kalurahan` SET `kode_bps` = '3404170005', `kode_bps_kapanewon` = '3404170' WHERE `id` = 86 AND `nama_key` = 'UMBULHARJO';
