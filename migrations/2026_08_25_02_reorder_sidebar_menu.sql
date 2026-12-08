-- 2026-08-25 02: Ubah urutan folder sidebar menjadi:
-- Master Data, Rekap, Manajemen Tabel, Administrator, Developer
-- Urutan diambil dari prefix angka pada kolom modules.menu (ORDER BY menu).
-- Nama folder tidak berubah agar filter ';Developer/' tetap valid.

UPDATE modules SET menu = '010;Master Data/'       WHERE menu = '026;Master Data/';
UPDATE modules SET menu = '020;Rekap/'             WHERE menu = '029;Rekap/';
UPDATE modules SET menu = '030;Manajemen Tabel/'   WHERE menu = '032;Manajemen Tabel/';
UPDATE modules SET menu = '040;Administrator/'     WHERE menu = '030;Administrator/';
UPDATE modules SET menu = '050;Developer/'         WHERE menu = '025;Developer/';
