# CRUD Data Master BAB

| Properti | Isi |
|---|---|
| Status | Done |
| Priority | Medium |
| Progress | 100% |
| Start value | 100 |
| End value | 100 |
| Start date | 30/09/2026 |
| End date | 01/10/2026 |

---

## Objective

Menyediakan CRUD untuk data master **BAB** (bab/elemen kurikulum) yang dipakai untuk mengelompokkan materi dan pertemuan. Tabel `bab` tidak punya foreign key ke tabel lain, sehingga fitur ini memenuhi rubrik *CRUD Master (tanpa relasi)* dan datanya bisa diisi paling awal, sebelum materi dibuat.

Referensi desain: `DESIGN.md`. Tampilan ada di tab **BAB** pada `resources/views/admin/materi/index.blade.php` (URL `/admin/materi?tab=bab`).

## Acceptance Criteria

- [x] Tab BAB menampilkan tabel: No, Nama BAB, jumlah materi di BAB itu (badge "X Materi"), dan tombol Edit/Hapus.
- [x] Jumlah materi dihitung dengan `withCount('materi')` (satu query, tanpa memuat seluruh data materi).
- [x] Jika belum ada data, tampil pesan "Belum ada BAB yang dibuat."
- [x] Tambah BAB lewat modal; nama BAB wajib diisi, maksimal 150 karakter, spasi di awal/akhir dibuang (`trim`).
- [x] Edit BAB lewat modal yang sudah terisi nama lama.
- [x] Hapus BAB meminta konfirmasi `confirm()`. Materi dan pertemuan yang memakai BAB tersebut tidak ikut terhapus; `bab_id`-nya diubah menjadi `NULL` dalam satu transaksi (`DB::transaction`), sehingga BAB yang sudah dipakai pertemuan tetap bisa dihapus.
- [x] Tambah dan edit mengembalikan JSON `{ success, message, data }` jika request AJAX; selain itu redirect ke tab BAB dengan pesan sukses.
- [x] ID yang tidak ada menghasilkan 404 (`findOrFail`).
- [x] Semua route hanya bisa diakses guru yang sudah login (middleware `guru.auth`).

**Out of scope:**

- Pencarian/filter dan paginasi daftar BAB (jumlah BAB per mata pelajaran sedikit).
- Mengatur urutan BAB secara manual (urutan mengikuti `id`).
- CRUD materi di dalam BAB (dibahas di engineering doc Materi).

## Table

- **Table name:** `bab`
- **Model:** `App\Models\Bab`
- **Migration:** `2026_09_18_032250_create_bab_table.php`
- **Relasi:**
  - `Bab` **hasMany** `Materi` (`materi.bab_id`)
  - `Bab` **hasMany** `Pertemuan` (`pertemuan.bab_id`)
- **Kolom:**

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| id | INT, auto increment | Tidak | – | Primary key |
| nama_bab | VARCHAR(150) | Ya | NULL | Nama/judul BAB, contoh "BAB 1 – Pemrograman Berorientasi Objek" |

Catatan: tanpa `created_at`/`updated_at` (`$timestamps = false`). Tabel `bab` tidak punya foreign key ke tabel lain; justru tabel `materi` dan `pertemuan` yang mengacu ke `bab`.

## Controller & Route

### Controller

`App\Http\Controllers\Admin\MateriAdminController`

| Method | Fungsi |
|---|---|
| `index(Request)` | Menampilkan halaman materi. Untuk tab BAB: `Bab::withCount('materi')->orderBy('id','asc')->get()`. |
| `storeBab(Request)` | Validasi, lalu `Bab::create(['nama_bab' => trim(...)])`. JSON jika AJAX, selain itu redirect ke `admin.materi?tab=bab`. |
| `updateBab(Request, int $id)` | `Bab::findOrFail($id)`, validasi, lalu `$bab->update([...])`. |
| `destroyBab(int $id)` | Di dalam `DB::transaction()`: `Materi::where('bab_id', …)->update(['bab_id' => null])`, `Pertemuan::where('bab_id', …)->update(['bab_id' => null])`, lalu `$bab->delete()`. |

### Route

Di dalam grup `prefix('admin')`, `name('admin.')`, middleware `guru.auth`.

| Method | URL | Nama Route | Controller@method |
|---|---|---|---|
| GET | `/admin/materi?tab=bab` | `admin.materi` | `MateriAdminController@index` |
| POST | `/admin/materi/bab` | `admin.materi.bab.store` | `MateriAdminController@storeBab` |
| PUT | `/admin/materi/bab/{id}` | `admin.materi.bab.update` | `MateriAdminController@updateBab` |
| DELETE | `/admin/materi/bab/{id}` | `admin.materi.bab.destroy` | `MateriAdminController@destroyBab` |

### Validasi

**Tambah / ubah BAB**

| Field | Aturan | Pesan Error |
|---|---|---|
| nama_bab | `required`, `string`, `max:150` | "Nama atau judul BAB pembelajaran wajib diisi." |
