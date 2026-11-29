# Catatan Teknis Engineering Docs

Temuan saat menyusun engineering docs. Bagian ini dikeluarkan dari card Notion supaya card mengikuti template guru (Objective, Acceptance Criteria, Table, Controller & Route).

## Belum diperbaiki

### Autentikasi Login & Logout Guru

- Tabel `users` **belum punya kolom `role`**, padahal `UserController@login` membaca `Auth::user()->role`. Saat ini nilainya selalu `null` sehingga jatuh ke default `'guru'`. Untuk memenuhi rubrik *Authorization multi-role*, perlu migration tambahan kolom `role` (misal `enum('admin','guru')`) dan middleware pengecek role.

### CRUD Data Master Siswa & Rombel

- Validasi input manual mewajibkan NIS **8 digit**, tetapi impor Excel menerima NIS hingga **20 karakter** (termasuk huruf). Data contoh yang sudah ada juga memakai NIS 5–7 digit (misal `12001`), sehingga siswa tersebut tidak bisa disimpan lewat form edit tanpa mengganti NIS. Aturannya perlu diputuskan lalu disamakan.
- Relasi siswa ke rombel memakai kolom teks (`siswa.rombel` → `rombel.nama`), bukan `rombel_id`. Jika nama rombel diganti, data siswa tidak ikut berubah.
- Rubrik *CRUD Master (tanpa relasi)*: tabel `siswa` punya banyak relasi. Untuk poin itu, CRUD **BAB** lebih tepat dijadikan contoh.

### Data yang sudah terlanjur ada

- BAB **"Basis Data & Pemrograman Web"** (id 2) dulu dibuat otomatis oleh halaman presensi dan masih dipakai 4 pertemuan (pertemuan ke-11 sampai ke-14). Sekarang BAB ini bisa dihapus guru dari tab BAB; `bab_id` keempat pertemuan itu akan dikosongkan, pertemuannya tetap ada.

### Lingkungan pengujian

- `tests/Feature/ExampleTest` gagal karena PHP di laptop ini tidak punya driver `pdo_sqlite`, padahal `phpunit.xml` memakai SQLite in-memory. Test lain (16 dari 17) lulus. Aktifkan `extension=pdo_sqlite` di `php.ini` agar semua test bisa jalan.

## Sudah diperbaiki (28 November 2026)

Semua perbaikan diuji di salinan database yang foreign key-nya sama dengan database asli, lalu salinannya dihapus. Rincian per file ada di card Notion **Perbaikan Keamanan & Bug**.

- **REST API terbuka tanpa login** → semua endpoint `/api/...` sekarang di dalam middleware `auth:api` (token guard bawaan Laravel, provider `gurus`). Guru login lewat `POST /api/login` (maks 6 percobaan per menit) dan memakai header `Authorization: Bearer {token}`; `POST /api/logout` mencabut token. Database hanya menyimpan hash SHA-256 token di kolom baru `guru.api_token` (migration `2026_11_28_090000_add_api_token_to_guru_table.php`, sudah dijalankan). Route `/api/user` sebelumnya juga error karena memakai `auth:sanctum` padahal Laravel Sanctum belum terpasang.
- **CSRF route penilaian guru** → `admin/tugas/nilai/*` dan `admin/kuis/nilai-esai` dikeluarkan dari daftar pengecualian di `bootstrap/app.php`. Catatan: Laravel 13 menerima permintaan *same-origin* (header `Sec-Fetch-Site: same-origin` dari browser) tanpa token; permintaan dari situs lain atau dari skrip tanpa token ditolak dengan `419`. Route siswa (tanpa login) tetap dikecualikan.
- **Hapus siswa error 500** → `destroySiswa` menghapus data siswa di `presensi`, `keaktifan`, `jawaban_kuis`, `pengumpulan_tugas`, `nilai_siswa_kolom`, `pelanggaran_kuis`, dan `sesi_ujian` dalam satu `DB::transaction()`, lalu menghapus berkas tugasnya setelah transaksi berhasil. Pesan konfirmasi hapus sekarang memperingatkan bahwa data terkait ikut terhapus.
- **Hapus BAB error 500** → `MateriAdminController@destroyBab` mengosongkan `bab_id` di `materi` dan `pertemuan` dalam satu transaksi sebelum menghapus BAB.
- **Kode BAB ganda** → `dataBab`, `storeBab`, `updateBab`, `destroyBab` di `MasterDataController` dan route `admin.master.bab.*` dihapus.
- **BAB & pertemuan bawaan otomatis** → `PresensiController` tidak lagi membuat "Pertemuan 12" dan BAB "Basis Data & Pemrograman Web"; pertemuan boleh tanpa BAB, dan `bab_id` divalidasi `exists:bab,id`.
- **Login lewat tabel `guru` tanpa `session()->regenerate()`** → sudah ditambahkan.
- **`try/catch` menelan semua error di `login()`** → sekarang hanya menangkap `QueryException`, mencatatnya dengan `report()`, dan menampilkan "Tidak dapat terhubung ke database. Coba lagi beberapa saat."
- **Jurnal mengajar memakai `Guru::first()`** → `guru_id` diisi dari guru yang sedang login.
- **Kuis tanpa soal membuat 2 soal contoh** → kuis tanpa soal ditolak saat cek token, dan membuka halaman pengerjaannya langsung dikembalikan ke halaman Kuis & Ujian.
