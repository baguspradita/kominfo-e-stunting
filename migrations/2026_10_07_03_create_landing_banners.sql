CREATE TABLE IF NOT EXISTS `landing_banners` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(255) NULL,
  `subjudul` VARCHAR(255) NULL,
  `deskripsi` TEXT NULL,
  `badge_text` VARCHAR(255) NULL,
  `badge_icon` VARCHAR(100) NULL,
  `gambar` VARCHAR(255) NULL,
  `btn_primary_text` VARCHAR(100) NULL,
  `btn_primary_url` VARCHAR(255) NULL,
  `btn_secondary_text` VARCHAR(100) NULL,
  `btn_secondary_url` VARCHAR(255) NULL,
  `urutan` INT DEFAULT 0,
  `aktif` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `landing_banners` 
(`id`, `judul`, `subjudul`, `deskripsi`, `badge_text`, `badge_icon`, `gambar`, `btn_primary_text`, `btn_primary_url`, `btn_secondary_text`, `btn_secondary_url`, `urutan`, `aktif`) 
VALUES 
(1, 'SATU DATA STUNTING SLEMAN', 'Portal Resmi Pemantauan & Percepatan Penurunan Stunting Kabupaten Sleman', 'Platform konvergensi terpadu pemantauan indikator stunting, sebaran prevalensi kalurahan lokus, serta pendampingan keluarga berisiko stunting berbasis Satu Data Geospasial.', 'Portal Resmi Pemerintah Kabupaten Sleman', 'fas fa-building-columns', 'public/assets/images/hero-prambanan.jpg', 'Buka Dashboard Interaktif', './dashboard', 'Pelajari 1.000 HPK', '#profil-regulasi', 1, 1),
(2, 'PECAH RANTING HIBURANE RAKYAT', '', 'Pencegahan Rawan Stunting, Hilangkan Gizi Buruk, dan Tingkatkan Ekonomi Rakyat melalui pendampingan 2.088 Tim Pendamping Keluarga (TPK) di 17 Kapanewon dan 86 Kalurahan.', 'Inovasi Unggulan Daerah', 'fas fa-award', 'public/assets/images/hero-posyandu.jpg', 'Jelajahi Program Inovasi', '#inovasi-daerah', 'Baca Berita Terkini', '#publikasi-stunting', 2, 1);

-- Daftar Modul LandingBanner ke tabel modules
INSERT INTO `modules` (`module_id`, `module`, `name`, `description`, `menu`, `iconcls`, `icon`, `active`, `onmenu`, `onview`) VALUES
('LandingBanner', 'LandingBanner', '00;Hero Banners Dinamis', 'Manajemen Hero Banner Dinamis', '015;Konten Publik/', 'images', 'images', 1, 1, 'tabpanel')
ON DUPLICATE KEY UPDATE `module`=VALUES(`module`);

-- Daftar actions
INSERT INTO `actions` (`module_id`, `action_id`, `option`, `action`, `description`, `log`) VALUES
('LandingBanner', 'admin_get', 'admin', 'get', 'Get Banners', 1),
('LandingBanner', 'admin_save', 'admin', 'save', 'Save Banner', 1),
('LandingBanner', 'admin_delete', 'admin', 'delete', 'Delete Banner', 1),
('LandingBanner', 'admin_toggle', 'admin', 'toggle', 'Toggle Banner', 1)
ON DUPLICATE KEY UPDATE `action`=VALUES(`action`);

-- Daftar group access
INSERT IGNORE INTO `group_has_modules` (`group_id`, `module_id`) VALUES ('admin', 'LandingBanner');
INSERT IGNORE INTO `group_has_actions` (`group_id`, `module_id`, `action_id`) VALUES
('admin', 'LandingBanner', 'admin_get'),
('admin', 'LandingBanner', 'admin_save'),
('admin', 'LandingBanner', 'admin_delete'),
('admin', 'LandingBanner', 'admin_toggle');
