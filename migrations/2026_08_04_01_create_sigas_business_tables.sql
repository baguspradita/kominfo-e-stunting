-- Migration: 2026_08_04_01_create_sigas_business_tables.sql
-- Purpose: Create business tables migrated from SIGAS to BaseFW

-- 1. Master Ref tables (Kategori, Aspek, SubAspek, Indikator)
CREATE TABLE IF NOT EXISTS ref_kategori (
    id INT NOT NULL AUTO_INCREMENT,
    kode_kategori VARCHAR(50) NOT NULL,
    nama_kategori VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ref_aspek (
    id INT NOT NULL AUTO_INCREMENT,
    kode_kategori VARCHAR(50) NOT NULL,
    kode_aspek VARCHAR(50) NOT NULL,
    nama_aspek VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_aspek)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ref_sub_aspek (
    id INT NOT NULL AUTO_INCREMENT,
    kode_aspek VARCHAR(50) NOT NULL,
    kode_sub_aspek VARCHAR(50) NOT NULL,
    nama_sub_aspek VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_sub_aspek)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ref_indikator (
    id INT NOT NULL AUTO_INCREMENT,
    kode_sub_aspek VARCHAR(50) NOT NULL,
    kode_indikator VARCHAR(50) NOT NULL,
    nama_indikator TEXT NOT NULL,
    satuan VARCHAR(100),
    PRIMARY KEY (id),
    UNIQUE KEY (kode_indikator)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Master Instansi & User Mapping
CREATE TABLE IF NOT EXISTS ref_instansi (
    id INT NOT NULL AUTO_INCREMENT,
    id_instansi VARCHAR(50) NOT NULL,
    nama_instansi VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (id_instansi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_has_instansi (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    id_instansi VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_has_unit (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    kode_unit_kerja VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Master Tahun & Urusan (Tr_Urusan)
CREATE TABLE IF NOT EXISTS ref_tahun (
    id INT NOT NULL AUTO_INCREMENT,
    tahun VARCHAR(4) NOT NULL,
    aktif ENUM('Y', 'N') DEFAULT 'N',
    PRIMARY KEY (id),
    UNIQUE KEY (tahun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tr_urusan (
    id INT NOT NULL AUTO_INCREMENT,
    kode_urusan VARCHAR(50) NOT NULL,
    nama_urusan VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_urusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Sumber Data
CREATE TABLE IF NOT EXISTS sumber_data (
    id INT NOT NULL AUTO_INCREMENT,
    kode_sumberdata VARCHAR(50) NOT NULL,
    nama_sumberdata VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_sumberdata)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS indikator_has_sumberdata (
    id INT NOT NULL AUTO_INCREMENT,
    kode_indikator VARCHAR(50) NOT NULL,
    kode_sumberdata VARCHAR(50) NOT NULL,
    simbol_temp VARCHAR(10) NOT NULL,
    offset_tahun INT DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS instansi_has_indikator (
    id INT NOT NULL AUTO_INCREMENT,
    id_instansi VARCHAR(50) NOT NULL,
    kode_indikator VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS instansi_has_sumberdata (
    id INT NOT NULL AUTO_INCREMENT,
    id_instansi VARCHAR(50) NOT NULL,
    kode_sumberdata VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Matrix Data Gender
CREATE TABLE IF NOT EXISTS data_pilah (
    id INT NOT NULL AUTO_INCREMENT,
    kode_data_pilah VARCHAR(50) NOT NULL,
    nama_data_pilah VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_data_pilah)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_pilah_baris (
    id INT NOT NULL AUTO_INCREMENT,
    kode_data_pilah VARCHAR(50) NOT NULL,
    kode_baris VARCHAR(50) NOT NULL,
    nama_baris VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_baris)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_pilah_kolom (
    id INT NOT NULL AUTO_INCREMENT,
    kode_data_pilah VARCHAR(50) NOT NULL,
    kode_kolom VARCHAR(50) NOT NULL,
    header_kolom VARCHAR(100) NOT NULL,
    nama_kolom VARCHAR(255) NOT NULL,
    urutan INT DEFAULT 0,
    aktif ENUM('Y', 'N') DEFAULT 'Y',
    PRIMARY KEY (id),
    UNIQUE KEY (kode_kolom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_pilah_cell (
    id INT NOT NULL AUTO_INCREMENT,
    tahun VARCHAR(4) NOT NULL,
    kode_baris VARCHAR(50) NOT NULL,
    kode_kolom VARCHAR(50) NOT NULL,
    val DECIMAL(18, 2) DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_pilah_verifikasi (
    id INT NOT NULL AUTO_INCREMENT,
    kode_data_pilah VARCHAR(50) NOT NULL,
    tahun VARCHAR(4) NOT NULL,
    status_verifikasi ENUM('Y', 'N') DEFAULT 'N',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS mapping_matrix_unit (
    id INT NOT NULL AUTO_INCREMENT,
    kode_data_pilah VARCHAR(50) NOT NULL,
    kode_unit_kerja VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Capaian Indikator
CREATE TABLE IF NOT EXISTS capaian_indikator (
    id INT NOT NULL AUTO_INCREMENT,
    kode_indikator VARCHAR(50) NOT NULL,
    operasi_math TEXT,
    json_rumus TEXT,
    canvas TEXT,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_indikator)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_capaian_indikator (
    id INT NOT NULL AUTO_INCREMENT,
    kode_indikator VARCHAR(50) NOT NULL,
    bulan INT NOT NULL,
    tahun VARCHAR(4) NOT NULL,
    data DECIMAL(18, 2) DEFAULT 0,
    data_fix DECIMAL(18, 2) DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Data Format Laporan
CREATE TABLE IF NOT EXISTS format_datagender (
    id INT NOT NULL AUTO_INCREMENT,
    kode_format VARCHAR(50) NOT NULL,
    nama_format VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY (kode_format)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_per_format (
    id INT NOT NULL AUTO_INCREMENT,
    kode_format VARCHAR(50) NOT NULL,
    tahun VARCHAR(4) NOT NULL,
    file_path VARCHAR(255),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_per_instansi (
    id INT NOT NULL AUTO_INCREMENT,
    id_instansi VARCHAR(50) NOT NULL,
    data TEXT,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_per_tahun (
    id INT NOT NULL AUTO_INCREMENT,
    kode_sumberdata VARCHAR(50) NOT NULL,
    tahun VARCHAR(4) NOT NULL,
    bulan INT NOT NULL,
    data DECIMAL(18, 2) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS data_gender_umum (
    id INT NOT NULL AUTO_INCREMENT,
    kode_data VARCHAR(50) NOT NULL,
    tahun VARCHAR(4) NOT NULL,
    nilai DECIMAL(18, 2) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
