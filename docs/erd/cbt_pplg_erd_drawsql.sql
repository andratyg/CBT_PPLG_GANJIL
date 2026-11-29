-- ERD CBT PPLG (Aksara Wikrama) - versi 2026-11-28
-- Sumber: database/migrations + skema database aktif (cbt_pplg).
-- Import ke drawSQL: New diagram > Import > MySQL > tempel isi file ini.
-- Tabel bawaan Laravel (users, sessions, cache, jobs, migrations, dll.) tidak dimasukkan.

CREATE TABLE `guru`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NULL,
    `email` VARCHAR(100) NULL,
    `password` VARCHAR(255) NULL,
    `api_token` VARCHAR(64) NULL
);
CREATE TABLE `rombel`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
CREATE TABLE `siswa`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nis` VARCHAR(20) NULL,
    `nama` VARCHAR(100) NULL,
    `rombel` VARCHAR(50) NULL,
    `rayon` VARCHAR(50) NULL
);
CREATE TABLE `bab`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama_bab` VARCHAR(150) NULL
);
CREATE TABLE `pertemuan`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `tanggal` DATE NULL,
    `pertemuan_ke` INT NULL,
    `bab_id` INT NULL,
    `topik` VARCHAR(200) NULL
);
CREATE TABLE `presensi`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` INT NULL,
    `pertemuan_id` INT NULL,
    `status` VARCHAR(20) NULL
);
CREATE TABLE `materi`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `bab_id` INT NULL,
    `pertemuan_id` INT NULL,
    `judul` VARCHAR(200) NULL,
    `deskripsi` TEXT NULL,
    `jenis_file` VARCHAR(20) NULL,
    `path_file` VARCHAR(255) NULL,
    `url_eksternal` VARCHAR(255) NULL
);
CREATE TABLE `jurnal_mengajar`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `guru_id` INT NULL,
    `pertemuan_id` INT NULL,
    `tanggal` DATE NULL,
    `pertemuan_ke` INT NULL,
    `topik` VARCHAR(200) NULL,
    `uraian_kegiatan` TEXT NULL,
    `hambatan` TEXT NULL
);
CREATE TABLE `keaktifan`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `siswa_id` INT NULL,
    `pertemuan_id` INT NULL,
    `poin` INT NULL,
    `keterangan` VARCHAR(255) NULL,
    `tanggal` DATE NULL
);
CREATE TABLE `tugas`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(200) NULL,
    `instruksi` TEXT NULL,
    `deadline` DATETIME NULL
);
CREATE TABLE `pengumpulan_tugas`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `tugas_id` INT NULL,
    `siswa_id` INT NULL,
    `path_file` VARCHAR(255) NULL,
    `skor` INT NULL,
    `catatan` TEXT NULL,
    `status` VARCHAR(20) NULL,
    `waktu_kumpul` DATETIME NULL
);
CREATE TABLE `kuis`(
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
    `is_dibuka` TINYINT(1) NOT NULL DEFAULT 1
);
CREATE TABLE `soal_kuis`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NULL,
    `jenis_soal` VARCHAR(20) NULL,
    `pertanyaan` TEXT NULL,
    `pilihan_a` VARCHAR(255) NULL,
    `pilihan_b` VARCHAR(255) NULL,
    `pilihan_c` VARCHAR(255) NULL,
    `pilihan_d` VARCHAR(255) NULL,
    `kunci_jawaban` VARCHAR(255) NULL,
    `bobot` INT NULL
);
CREATE TABLE `jawaban_kuis`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NULL,
    `siswa_id` INT NULL,
    `soal_id` INT NULL,
    `jawaban` TEXT NULL,
    `skor` INT NULL
);
CREATE TABLE `sesi_ujian`(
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
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
CREATE TABLE `pelanggaran_kuis`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kuis_id` INT NOT NULL,
    `siswa_id` INT NOT NULL,
    `jenis` VARCHAR(50) NOT NULL,
    `keterangan` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE `kolom_penilaian`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(150) NOT NULL,
    `kategori` VARCHAR(50) NOT NULL DEFAULT 'buku',
    `rombel` VARCHAR(50) NULL,
    `kkm` INT NOT NULL DEFAULT 75,
    `tipe_tampilan` ENUM('nilai_dan_ceklis', 'hanya_ceklis') NOT NULL DEFAULT 'hanya_ceklis',
    `urutan` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
CREATE TABLE `nilai_siswa_kolom`(
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kolom_penilaian_id` BIGINT UNSIGNED NOT NULL,
    `siswa_id` INT NOT NULL,
    `status_ceklis` ENUM('ceklis', 'kkm', 'silang') NOT NULL DEFAULT 'silang',
    `skor` INT NULL,
    `catatan` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
);
CREATE TABLE `pengaturan_nilai`(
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

-- Unique & index
ALTER TABLE
    `guru` ADD UNIQUE `guru_api_token_unique`(`api_token`);
ALTER TABLE
    `rombel` ADD UNIQUE `rombel_nama_unique`(`nama`);
ALTER TABLE
    `sesi_ujian` ADD UNIQUE `sesi_ujian_kuis_id_siswa_id_unique`(`kuis_id`, `siswa_id`);
ALTER TABLE
    `sesi_ujian` ADD INDEX `sesi_ujian_kuis_id_status_index`(`kuis_id`, `status`);
ALTER TABLE
    `pelanggaran_kuis` ADD INDEX `pelanggaran_kuis_kuis_id_siswa_id_index`(`kuis_id`, `siswa_id`);
ALTER TABLE
    `nilai_siswa_kolom` ADD UNIQUE `nilai_siswa_kolom_kolom_penilaian_id_siswa_id_unique`(`kolom_penilaian_id`, `siswa_id`);

-- Foreign key (ada di database)
ALTER TABLE
    `pertemuan` ADD CONSTRAINT `pertemuan_bab_id_foreign` FOREIGN KEY(`bab_id`) REFERENCES `bab`(`id`);
ALTER TABLE
    `presensi` ADD CONSTRAINT `presensi_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`);
ALTER TABLE
    `presensi` ADD CONSTRAINT `presensi_pertemuan_id_foreign` FOREIGN KEY(`pertemuan_id`) REFERENCES `pertemuan`(`id`);
ALTER TABLE
    `materi` ADD CONSTRAINT `materi_bab_id_foreign` FOREIGN KEY(`bab_id`) REFERENCES `bab`(`id`);
ALTER TABLE
    `materi` ADD CONSTRAINT `materi_pertemuan_id_foreign` FOREIGN KEY(`pertemuan_id`) REFERENCES `pertemuan`(`id`);
ALTER TABLE
    `jurnal_mengajar` ADD CONSTRAINT `jurnal_mengajar_guru_id_foreign` FOREIGN KEY(`guru_id`) REFERENCES `guru`(`id`);
ALTER TABLE
    `jurnal_mengajar` ADD CONSTRAINT `jurnal_mengajar_pertemuan_id_foreign` FOREIGN KEY(`pertemuan_id`) REFERENCES `pertemuan`(`id`);
ALTER TABLE
    `keaktifan` ADD CONSTRAINT `keaktifan_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`);
ALTER TABLE
    `keaktifan` ADD CONSTRAINT `keaktifan_pertemuan_id_foreign` FOREIGN KEY(`pertemuan_id`) REFERENCES `pertemuan`(`id`);
ALTER TABLE
    `pengumpulan_tugas` ADD CONSTRAINT `pengumpulan_tugas_tugas_id_foreign` FOREIGN KEY(`tugas_id`) REFERENCES `tugas`(`id`);
ALTER TABLE
    `pengumpulan_tugas` ADD CONSTRAINT `pengumpulan_tugas_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`);
ALTER TABLE
    `soal_kuis` ADD CONSTRAINT `soal_kuis_kuis_id_foreign` FOREIGN KEY(`kuis_id`) REFERENCES `kuis`(`id`);
ALTER TABLE
    `jawaban_kuis` ADD CONSTRAINT `jawaban_kuis_kuis_id_foreign` FOREIGN KEY(`kuis_id`) REFERENCES `kuis`(`id`);
ALTER TABLE
    `jawaban_kuis` ADD CONSTRAINT `jawaban_kuis_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`);
ALTER TABLE
    `jawaban_kuis` ADD CONSTRAINT `jawaban_kuis_soal_id_foreign` FOREIGN KEY(`soal_id`) REFERENCES `soal_kuis`(`id`);
ALTER TABLE
    `sesi_ujian` ADD CONSTRAINT `sesi_ujian_kuis_id_foreign` FOREIGN KEY(`kuis_id`) REFERENCES `kuis`(`id`) ON DELETE CASCADE;
ALTER TABLE
    `sesi_ujian` ADD CONSTRAINT `sesi_ujian_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE;
ALTER TABLE
    `pelanggaran_kuis` ADD CONSTRAINT `pelanggaran_kuis_kuis_id_foreign` FOREIGN KEY(`kuis_id`) REFERENCES `kuis`(`id`) ON DELETE CASCADE;
ALTER TABLE
    `pelanggaran_kuis` ADD CONSTRAINT `pelanggaran_kuis_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE;
ALTER TABLE
    `nilai_siswa_kolom` ADD CONSTRAINT `nilai_siswa_kolom_kolom_penilaian_id_foreign` FOREIGN KEY(`kolom_penilaian_id`) REFERENCES `kolom_penilaian`(`id`) ON DELETE CASCADE;
ALTER TABLE
    `nilai_siswa_kolom` ADD CONSTRAINT `nilai_siswa_kolom_siswa_id_foreign` FOREIGN KEY(`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE;

-- Relasi logis lewat nama rombel (dipakai di model/controller, bukan constraint di database).
-- Dimasukkan supaya garis relasinya tampil di diagram.
ALTER TABLE
    `siswa` ADD CONSTRAINT `siswa_rombel_foreign` FOREIGN KEY(`rombel`) REFERENCES `rombel`(`nama`);
ALTER TABLE
    `kuis` ADD CONSTRAINT `kuis_rombel_foreign` FOREIGN KEY(`rombel`) REFERENCES `rombel`(`nama`);
ALTER TABLE
    `kolom_penilaian` ADD CONSTRAINT `kolom_penilaian_rombel_foreign` FOREIGN KEY(`rombel`) REFERENCES `rombel`(`nama`);
