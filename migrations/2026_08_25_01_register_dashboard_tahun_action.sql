-- 2026-08-25 01: Modul Dashboard: mendaftarkan aksi dashboard_tahun
-- Aksi untuk mengambil daftar tahun aktif (ref_tahun) sebagai filter
-- pada tabel Rekap Verifikasi per Instansi di dashboard.

INSERT INTO actions (module_id, action_id, `option`, action, description, log) VALUES
('dashboard', 'dashboard_tahun', 'dashboard', 'tahun', 'Mengambil daftar tahun aktif untuk filter rekap verifikasi dashboard', 0);

INSERT INTO group_has_actions (group_id, module_id, action_id)
SELECT 'admin', module_id, action_id FROM actions
WHERE module_id = 'dashboard' AND action_id = 'dashboard_tahun';
