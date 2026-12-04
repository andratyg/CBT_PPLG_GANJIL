-- =============================================================================
-- ERD CBT PPLG (Portal Pembelajaran & Evaluasi Digital - SMK Wikrama Bogor)
-- Versi  : 2026-12-02
-- Sumber : database/migrations + skema database aktif (cbt_pplg)
-- =============================================================================
-- CARA IMPORT KE DRAWSQL
-- 1. Buka https://drawsql.app -> diagram baru -> menu Import -> pilih "MySQL"
-- 2. Tempel SELURUH isi file ini, lalu Import.
-- 3. Tabel bawaan Laravel (users, sessions, cache, cache_locks, jobs,
--    job_batches, failed_jobs, password_reset_tokens, migrations) sengaja
--    tidak dimasukkan supaya diagram fokus ke domain CBT.
--
-- CATATAN RELASI
-- - Foreign key ditulis INLINE di dalam CREATE TABLE supaya pasti terbaca
--   dan digambar sebagai garis oleh importer DrawSQL.
-- - FK sesi_ujian, pelanggaran_kuis, nilai_siswa_kolom memakai ON DELETE CASCADE.
-- - Relasi rombel bersifat LOGIS: siswa.rombel, kuis.rombel, dan
--   kolom_penilaian.rombel menyimpan NAMA rombel (string), bukan id.
--   Di aplikasi relasinya lewat kolom `nama` pada tabel rombel.
-- =============================================================================

CREATE TABLE `guru` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NULL,
    `email` VARCHAR(100) NULL,
    `password` VARCHAR(255) NULL,
    `api_token` VARCHAR(64) NULL,
    CONSTRAINT `guru_api_token_unique` UNIQUE (`api_token`)
);

CREATE TABLE `rombel` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    CONSTRAINT `rombel_nama_unique` UNIQUE (`nama`)
);

CREATE TABLE `siswa` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nis` VARCHAR(20) NULL,
    `nama` VARCHAR(100) NULL,
    `rombel` VARCHAR(50) NULL,
    `rayon` VARCHAR(50) NULL,
    CONSTRAINT `siswa_rombel_foreign` FOREIGN KEY (`rombel`) REFERENCES `rombel` (`nama`)
);

CREATE TABLE `bab` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama_bab` VARCHAR(150) NULL
);

CREATE TABLE `pertemuan` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `tanggal` DATE NULL,
    `pertemuan_ke` INT NULL,
    `bab_id` INT NULL,
    `topik` VARCHAR(200) NULL,
    CONSTRAINT `pertemuan_bab_id_foreign` FOREIGN KEY (`bab_id`) REFERENCES `bab` (`id`)
);

CREATE TABLE `presensi` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` INT NULL,
    `pertemuan_id` INT NULL,
    `status` VARCHAR(20) NULL,
    CONSTRAINT `presensi_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`),
    CONSTRAINT `presensi_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`)
);

CREATE TABLE `materi` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `bab_id` INT NULL,
    `pertemuan_id` INT NULL,
    `judul` VARCHAR(200) NULL,
    `deskripsi` TEXT NULL,
    `jenis_file` VARCHAR(20) NULL,
    `path_file` VARCHAR(255) NULL,
    `url_eksternal` VARCHAR(255) NULL,
    CONSTRAINT `materi_bab_id_foreign` FOREIGN KEY (`bab_id`) REFERENCES `bab` (`id`),
    CONSTRAINT `materi_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`)
);

CREATE TABLE `jurnal_mengajar` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `guru_id` INT NULL,
    `pertemuan_id` INT NULL,
    `tanggal` DATE NULL,
    `pertemuan_ke` INT NULL,
    `topik` VARCHAR(200) NULL,
    `uraian_kegiatan` TEXT NULL,
    `hambatan` TEXT NULL,
    CONSTRAINT `jurnal_mengajar_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`),
    CONSTRAINT `jurnal_mengajar_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`)
);

CREATE TABLE `keaktifan` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` INT NULL,
    `pertemuan_id` INT NULL,
    `poin` INT NULL,
    `keterangan` VARCHAR(255) NULL,
    `tanggal` DATE NULL,
    CONSTRAINT `keaktifan_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`),
    CONSTRAINT `keaktifan_pertemuan_id_foreign` FOREIGN KEY (`pertemuan_id`) REFERENCES `pertemuan` (`id`)
);

CREATE TABLE `tugas` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(200) NULL,
    `instruksi` TEXT NULL,
    `deadline` DATETIME NULL
);

CREATE TABLE `pengumpulan_tugas` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `tugas_id` INT NULL,
    `siswa_id` INT NULL,
    `path_file` VARCHAR(255) NULL,
    `skor` INT NULL,
    `catatan` TEXT NULL,
    `status` VARCHAR(20) NULL,
    `waktu_kumpul` DATETIME NULL,
    CONSTRAINT `pengumpulan_tugas_tugas_id_foreign` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`),
    CONSTRAINT `pengumpulan_tugas_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`)
);

CREATE TABLE `kuis` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(200) NULL,
    `tipe` VARCHAR(20) NOT NULL DEFAULT 'kuis',
    `rombel` VARCHAR(100) NULL,
    `token` VARCHAR(20) NULL,
    `durasi_menit` INT NULL,
    `kkm` INT NOT NULL DEFAULT 75,
    `tampilkan_nilai` TINYINT(1) NOT NULL DEFAULT 1,
    `anti_contek` TINYINT(1) NOT NULL DEFAULT 0,
    `maks_pelanggaran` INT NOT NULL DEFAULT 3,
    `acak_soal` TINYINT(1) NOT NULL DEFAULT 0,
    `waktu_mulai` DATETIME NULL,
    `waktu_selesai` TIMESTAMP NULL,
    `is_dibuka` TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT `kuis_rombel_foreign` FOREIGN KEY (`rombel`) REFERENCES `rombel` (`nama`)
);

CREATE TABLE `soal_kuis` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NULL,
    `jenis_soal` VARCHAR(20) NULL,
    `pertanyaan` TEXT NULL,
    `pilihan_a` VARCHAR(255) NULL,
    `pilihan_b` VARCHAR(255) NULL,
    `pilihan_c` VARCHAR(255) NULL,
    `pilihan_d` VARCHAR(255) NULL,
    `kunci_jawaban` VARCHAR(255) NULL,
    `bobot` INT NULL,
    CONSTRAINT `soal_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `kuis` (`id`)
);

CREATE TABLE `jawaban_kuis` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NULL,
    `siswa_id` INT NULL,
    `soal_id` INT NULL,
    `jawaban` TEXT NULL,
    `skor` INT NULL,
    CONSTRAINT `jawaban_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `kuis` (`id`),
    CONSTRAINT `jawaban_kuis_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`),
    CONSTRAINT `jawaban_kuis_soal_id_foreign` FOREIGN KEY (`soal_id`) REFERENCES `soal_kuis` (`id`)
);

CREATE TABLE `sesi_ujian` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NOT NULL,
    `siswa_id` INT NOT NULL,
    `status` VARCHAR(30) NOT NULL DEFAULT 'sedang_mengerjakan',
    `mulai_pada` TIMESTAMP NULL,
    `last_heartbeat_at` TIMESTAMP NULL,
    `sisa_detik` INT NULL,
    `fokus_aktif` TINYINT(1) NOT NULL DEFAULT 1,
    `force_submit` TINYINT(1) NOT NULL DEFAULT 0,
    `force_submit_alasan` VARCHAR(255) NULL,
    `ip_address` VARCHAR(45) NULL,
    `kunci_perangkat` VARCHAR(64) NULL,
    `dihentikan_pada` TIMESTAMP NULL,
    `jawaban_draf` LONGTEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    CONSTRAINT `sesi_ujian_kuis_id_siswa_id_unique` UNIQUE (`kuis_id`, `siswa_id`),
    CONSTRAINT `sesi_ujian_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `kuis` (`id`) ON DELETE CASCADE,
    CONSTRAINT `sesi_ujian_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
);

CREATE TABLE `pelanggaran_kuis` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NOT NULL,
    `siswa_id` INT NOT NULL,
    `jenis` VARCHAR(50) NOT NULL,
    `keterangan` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `pelanggaran_kuis_kuis_id_foreign` FOREIGN KEY (`kuis_id`) REFERENCES `kuis` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pelanggaran_kuis_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
);

CREATE TABLE `kolom_penilaian` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(150) NOT NULL,
    `kategori` VARCHAR(50) NOT NULL DEFAULT 'buku',
    `rombel` VARCHAR(50) NULL,
    `kkm` INT NOT NULL DEFAULT 75,
    `tipe_tampilan` ENUM('nilai_dan_ceklis', 'hanya_ceklis') NOT NULL DEFAULT 'hanya_ceklis',
    `urutan` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    CONSTRAINT `kolom_penilaian_rombel_foreign` FOREIGN KEY (`rombel`) REFERENCES `rombel` (`nama`)
);

CREATE TABLE `nilai_siswa_kolom` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kolom_penilaian_id` BIGINT UNSIGNED NOT NULL,
    `siswa_id` INT NOT NULL,
    `status_ceklis` ENUM('ceklis', 'kkm', 'silang') NOT NULL DEFAULT 'silang',
    `skor` INT NULL,
    `catatan` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    CONSTRAINT `nilai_siswa_kolom_kolom_penilaian_id_siswa_id_unique` UNIQUE (`kolom_penilaian_id`, `siswa_id`),
    CONSTRAINT `nilai_siswa_kolom_kolom_penilaian_id_foreign` FOREIGN KEY (`kolom_penilaian_id`) REFERENCES `kolom_penilaian` (`id`) ON DELETE CASCADE,
    CONSTRAINT `nilai_siswa_kolom_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
);

CREATE TABLE `pengaturan_nilai` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `header_tugas` VARCHAR(150) NOT NULL DEFAULT 'LATIHAN & TUGAS LMS',
    `bobot_tugas` INT NOT NULL DEFAULT 40,
    `pakai_bobot_tugas` TINYINT(1) NOT NULL DEFAULT 1,
    `header_kuis` VARCHAR(150) NOT NULL DEFAULT 'KUIS & UJIAN LMS',
    `bobot_kuis` INT NOT NULL DEFAULT 60,
    `pakai_bobot_kuis` TINYINT(1) NOT NULL DEFAULT 1,
    `header_manual` VARCHAR(150) NOT NULL DEFAULT 'TUGAS BUKU & PENILAIAN MANUAL',
    `kategori_kustom` JSON NULL,
    `bobot_manual` INT NOT NULL DEFAULT 0,
    `pakai_bobot_manual` TINYINT(1) NOT NULL DEFAULT 0,
    `alias_tugas` JSON NULL,
    `alias_kuis` JSON NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
