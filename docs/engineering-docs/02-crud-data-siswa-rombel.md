# CRUD Data Master Siswa & Rombel

| Properti | Isi |
|---|---|
| Status | Done |
| Priority | High |
| Progress | 100% |
| Start value | 100 |
| End value | 100 |
| Start date | 28/09/2026 |
| End date | 06/10/2026 |

---

## Objective

Menyediakan halaman bagi guru untuk menambah, melihat, mengubah, menghapus, serta mengimpor dan mengekspor (Excel) data siswa beserta rombel (kelas). Data ini menjadi dasar fitur presensi, pengumpulan tugas, kuis, dan nilai, sehingga harus bisa diisi cepat tanpa mengetik satu per satu.

Referensi desain: `DESIGN.md`. Halaman ada di tab **Siswa** pada `resources/views/admin/administrasi/index.blade.php` (URL `/admin/administrasi?tab=siswa`).

## Acceptance Criteria

**Tampil data (Read)**

- [x] Tabel siswa memakai DataTables server-side: kolom No, NIS, Nama, Rombel, Rayon, Aksi.
- [x] Data bisa dicari, diurutkan per kolom, dan dipaginasi tanpa reload halaman.
- [x] Data bisa difilter per rombel (`?rombel=XI PPLG 1`).
- [x] Urutan default: nama siswa A–Z.

**Tambah (Create)**

- [x] Form tambah siswa berisi NIS, Nama, Rombel, dan Rayon. Semua wajib diisi.
- [x] NIS harus tepat 8 digit angka dan belum dipakai siswa lain.
- [x] Rombel yang diketik dan belum ada di tabel `rombel` otomatis ditambahkan ke tabel `rombel`.
- [x] Setelah tersimpan muncul pesan "Siswa {nama} berhasil ditambahkan!". Jika request AJAX, respons berupa JSON `{ success, message, data }`.
- [x] Guru bisa menambah rombel baru saja (tanpa siswa). Nama rombel tidak boleh sama dengan yang sudah ada.

**Ubah (Update)**

- [x] Form edit terisi data lama. Aturan validasi sama dengan tambah, tetapi NIS milik siswa itu sendiri tidak dianggap duplikat.
- [x] ID siswa yang tidak ada menghasilkan halaman 404.

**Hapus (Delete)**

- [x] Tombol hapus meminta konfirmasi (dengan peringatan bahwa data terkait ikut terhapus), lalu menghapus siswa beserta presensi, pengumpulan tugas dan berkasnya, jawaban kuis, poin keaktifan, nilai kolom, log pelanggaran, dan sesi ujiannya.
- [x] Penghapusan berjalan dalam satu transaksi database (`DB::transaction`): bila satu tabel gagal, tidak ada data yang terhapus. Berkas tugas baru dihapus dari storage setelah transaksi berhasil.

**Impor & Ekspor Excel**

- [x] Guru bisa mengunduh template impor `.xlsx`.
- [x] Impor menerima `.xlsx`, `.xls`, atau `.csv` maksimal 5 MB.
- [x] Baris header dideteksi otomatis di 15 baris pertama (mengenali variasi seperti "NIS/NISN", "Nama Lengkap", "Kelas", "Rayon").
- [x] Mode duplikat bisa dipilih: **lewati** (NIS yang sudah ada diabaikan) atau **perbarui** (data siswa lama ditimpa).
- [x] Rombel kosong di Excel diisi dari pilihan **Rombel Default**.
- [x] Seluruh proses impor dibungkus `DB::transaction`: jika ada error di tengah, tidak ada data yang tersimpan.
- [x] Setelah impor muncul ringkasan ("X siswa ditambahkan, Y diperbarui, Z baris dilewati") dan maksimal 5 peringatan baris yang bermasalah.
- [x] Ekspor menghasilkan file `Data_Siswa_{rombel}_{tanggal}.xlsx`, mengikuti filter rombel yang sedang aktif, diurutkan per rombel lalu nama.
- [x] Semua route hanya bisa diakses guru yang sudah login (middleware `guru.auth`).

**Out of scope:**

- Ubah dan hapus rombel (yang ada hanya tambah).
- Siswa login atau mengubah datanya sendiri.
- Ekspor ke PDF.
- CRUD BAB (dibahas di engineering doc tersendiri).

## Table

### 1. Tabel `siswa`

- **Table name:** `siswa`
- **Model:** `App\Models\Siswa`
- **Migration:** `2026_09_18_032249_create_siswa_table.php`
- **Relasi:**
  - `Siswa` **hasMany** `Presensi` (`presensi.siswa_id`)
  - `Siswa` **hasMany** `PengumpulanTugas` (`pengumpulan_tugas.siswa_id`)
  - `Siswa` **hasMany** `JawabanKuis` (`jawaban_kuis.siswa_id`)
  - `Siswa` **hasMany** `Keaktifan` (`keaktifan.siswa_id`)
  - Ke `Rombel` lewat kolom teks `siswa.rombel` = `rombel.nama` (didefinisikan dari sisi `Rombel`)
- **Kolom:**

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| id | INT, auto increment | Tidak | – | Primary key |
| nis | VARCHAR(20) | Ya | NULL | Nomor induk siswa. Divalidasi 8 digit saat input manual; unik |
| nama | VARCHAR(100) | Ya | NULL | Nama lengkap siswa |
| rombel | VARCHAR(50) | Ya | NULL | Nama rombel, mengacu ke `rombel.nama` |
| rayon | VARCHAR(50) | Ya | NULL | Rayon siswa. Diisi `-` jika kosong saat impor |

Catatan: tabel tidak memakai `created_at`/`updated_at` (`$timestamps = false`).

### 2. Tabel `rombel`

- **Table name:** `rombel`
- **Model:** `App\Models\Rombel`
- **Migration:** `2026_09_28_033233_create_rombel_table.php`
- **Relasi:** `Rombel` **hasMany** `Siswa` (foreign key `siswa.rombel`, local key `rombel.nama`)
- **Kolom:**

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| id | BIGINT UNSIGNED, auto increment | Tidak | – | Primary key |
| nama | VARCHAR(50), UNIQUE | Tidak | – | Nama rombel, contoh `XI PPLG 1` |
| created_at | TIMESTAMP | Ya | NULL | Waktu dibuat |
| updated_at | TIMESTAMP | Ya | NULL | Waktu diubah |

Saat migration dijalankan, semua nilai `siswa.rombel` yang sudah ada otomatis disalin ke tabel `rombel` (`insertOrIgnore`).

## Controller & Route

### Controller

`App\Http\Controllers\Admin\MasterDataController`

Package tambahan yang dipakai controller ini: `yajra/laravel-datatables` 13.0 untuk DataTables server-side dan `phpoffice/phpspreadsheet` 5.10 untuk impor/ekspor Excel.

| Method | Fungsi |
|---|---|
| `index(Request)` | Mengalihkan `/admin/master` ke `/admin/administrasi?tab=siswa` (atau ke tab BAB di halaman materi). |
| `dataSiswa(Request)` | Endpoint JSON DataTables. `Siswa::query()`, filter `where('rombel', …)` jika ada, default `orderBy('nama','asc')`. |
| `storeRombel(Request)` | Validasi lalu `Rombel::create(['nama' => trim(...)])`. |
| `storeSiswa(Request)` | Validasi, `Rombel::firstOrCreate()` untuk rombelnya, lalu `Siswa::create($validated)`. Mengembalikan JSON jika AJAX, selain itu redirect. |
| `updateSiswa(Request, int $id)` | `Siswa::findOrFail($id)`, validasi, `Rombel::firstOrCreate()`, lalu `$siswa->update($validated)`. |
| `destroySiswa(int $id)` | `Siswa::findOrFail($id)`, lalu di dalam `DB::transaction()` menghapus data siswa di tabel `presensi`, `keaktifan`, `jawaban_kuis`, `pengumpulan_tugas`, `nilai_siswa_kolom`, `pelanggaran_kuis`, dan `sesi_ujian`, kemudian `$siswa->delete()`. Berkas tugas dihapus dengan `Storage::disk('public')->delete()` setelah transaksi berhasil. |
| `exportSiswaExcel(Request)` | Ambil siswa (filter rombel opsional), `orderBy('rombel')->orderBy('nama')`, tulis ke `.xlsx` dengan PhpSpreadsheet, kirim lewat `streamDownload`. |
| `templateSiswaExcel()` | Membuat template `.xlsx` berkolom NIS, Nama, Rombel, Rayon beserta baris contoh. |
| `importSiswaExcel(Request)` | Membaca Excel, deteksi header, lalu di dalam `DB::transaction` membuat/memperbarui siswa dan mendaftarkan rombel baru. |

### Route

Semua route berada di grup `prefix('admin')`, `name('admin.')`, middleware `guru.auth`.

| Method | URL | Nama Route | Controller@method |
|---|---|---|---|
| GET | `/admin/master` | `admin.master` | `MasterDataController@index` |
| GET | `/admin/administrasi/siswa/data` | `admin.administrasi.siswa.data` | `MasterDataController@dataSiswa` |
| GET | `/admin/master/siswa/data` | `admin.master.siswa.data` | `MasterDataController@dataSiswa` |
| POST | `/admin/master/siswa` | `admin.master.siswa.store` | `MasterDataController@storeSiswa` |
| PUT | `/admin/master/siswa/{id}` | `admin.master.siswa.update` | `MasterDataController@updateSiswa` |
| DELETE | `/admin/master/siswa/{id}` | `admin.master.siswa.destroy` | `MasterDataController@destroySiswa` |
| GET | `/admin/master/siswa/export-excel` | `admin.master.siswa.export-excel` | `MasterDataController@exportSiswaExcel` |
| GET | `/admin/master/siswa/template-excel` | `admin.master.siswa.template-excel` | `MasterDataController@templateSiswaExcel` |
| POST | `/admin/master/siswa/import-excel` | `admin.master.siswa.import-excel` | `MasterDataController@importSiswaExcel` |
| POST | `/admin/master/rombel` | `admin.master.rombel.store` | `MasterDataController@storeRombel` |

### Validasi

**Tambah siswa (`POST /admin/master/siswa`)**

| Field | Aturan | Pesan Error |
|---|---|---|
| nis | `required`, `digits:8`, `unique:siswa,nis` | "NIS wajib diisi.", "NIS harus berupa 8 digit angka (contoh: 12345678).", "NIS sudah terdaftar untuk siswa lain." |
| nama | `required`, `string`, `max:100` | "Nama siswa wajib diisi." |
| rombel | `required`, `string`, `max:50` | "Rombel/Kelas wajib diisi." |
| rayon | `required`, `string`, `max:50` | "Rayon siswa wajib diisi." |

**Ubah siswa (`PUT /admin/master/siswa/{id}`)**: sama seperti tambah, tetapi `nis` memakai `unique:siswa,nis,{id}` agar NIS siswa itu sendiri tidak dianggap duplikat.

**Tambah rombel (`POST /admin/master/rombel`)**

| Field | Aturan | Pesan Error |
|---|---|---|
| nama | `required`, `string`, `max:50`, `unique:rombel,nama` | "Nama rombel/kelas wajib diisi.", "Rombel ini sudah terdaftar." |

**Impor Excel (`POST /admin/master/siswa/import-excel`)**

| Field | Aturan | Pesan Error |
|---|---|---|
| file_excel | `required`, `file`, `mimes:xlsx,xls,csv,txt`, `max:5120` | "Pilih berkas Excel (.xlsx, .xls, atau .csv) terlebih dahulu.", "Format berkas harus berupa .xlsx, .xls, atau .csv.", "Ukuran berkas maksimal 5 MB." |
| mode_duplikat | `nullable`, `in:lewati,perbarui` | – (default `lewati`) |
| default_rombel | `nullable`, `string`, `max:50` | – |

Validasi per baris saat impor (baris yang gagal dilewati, tidak membatalkan impor):

- NIS atau Nama kosong → dilewati.
- NIS lebih dari 20 karakter → dilewati.
- Rombel kosong dan Rombel Default tidak dipilih → dilewati.
- Baris yang namanya diawali "Contoh nama siswa" (baris contoh di template) → diabaikan.
