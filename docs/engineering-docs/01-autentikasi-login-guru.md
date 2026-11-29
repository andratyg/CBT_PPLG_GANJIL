# Autentikasi Login & Logout Guru

| Properti | Isi |
|---|---|
| Status | Done |
| Priority | High |
| Progress | 100% |
| Start value | 100 |
| End value | 100 |
| Start date | 21/09/2026 |
| End date | 24/09/2026 |

---

## Objective

Menyediakan halaman login agar hanya guru yang terdaftar bisa masuk ke dashboard admin (`/admin`) untuk mengelola materi, tugas, kuis, presensi, dan data master. Fitur ini dibutuhkan supaya data penilaian dan ujian tidak bisa diubah oleh siswa atau tamu.

Referensi desain: `DESIGN.md` (tema Dark Slate Teal `#243642`, aksen Terracotta `#C94A38`), view `resources/views/login.blade.php`.

## Acceptance Criteria

- [x] Halaman `/login` menampilkan form dengan field **email** dan **password**.
- [x] Email kosong, format email salah, atau password kosong menampilkan pesan error berbahasa Indonesia di bawah field.
- [x] Guru dengan email dan password yang cocok di tabel `guru` diarahkan ke `/admin` dengan pesan "Berhasil login".
- [x] Akun di tabel `users` juga bisa login (cadangan lewat `Auth::attempt`) dan diarahkan ke `/admin`.
- [x] Email atau password salah mengembalikan ke `/login` dengan pesan "Email atau Password salah" dan email yang tadi diketik tetap terisi.
- [x] Password disimpan dalam bentuk hash (bcrypt), tidak pernah plain text.
- [x] Session `guru_id`, `guru_nama`, dan `role` terisi setelah login berhasil.
- [x] ID session diganti (`session()->regenerate()`) setelah login berhasil, baik lewat tabel `guru` maupun `users`.
- [x] Jika database tidak bisa dihubungi, muncul pesan "Tidak dapat terhubung ke database. Coba lagi beberapa saat.", bukan "password salah".
- [x] Mengakses `/admin/*` tanpa login diarahkan ke `/login` dengan pesan "Silakan masuk terlebih dahulu…" (middleware `guru.auth`). Request AJAX/JSON mendapat respons `401`.
- [x] Guru yang sudah login lalu membuka `/login` atau `/register` diarahkan kembali ke `/admin` (middleware `isGuest`).
- [x] Logout menghapus session, meng-invalidate session, membuat ulang token CSRF, lalu kembali ke `/login`.

**Out of scope:**

- Login untuk siswa. Siswa tidak login; identitas siswa dipilih lewat selector rombel & siswa dan disimpan di session `active_siswa_id`.
- Lupa password / reset password lewat email.
- Verifikasi email.
- Form register terpisah. Route `POST /register` sudah ada, tetapi `GET /register` masih menampilkan view login yang sama.

## Table

Informasi database yang dipakai oleh fitur ini.

### 1. Tabel `guru`

- **Table name:** `guru`
- **Model:** `App\Models\Guru`
- **Migration:** `2026_09_18_032248_create_guru_table.php`
- **Relasi:** `Guru` **hasMany** `JurnalMengajar` (foreign key `jurnal_mengajar.guru_id`)
- **Kolom:**

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| id | INT, auto increment | Tidak | – | Primary key |
| nama | VARCHAR(100) | Ya | NULL | Nama lengkap guru, disimpan ke session `guru_nama` |
| email | VARCHAR(100) | Ya | NULL | Email untuk login |
| password | VARCHAR(255) | Ya | NULL | Hash bcrypt (cast `hashed` di model) |

Catatan: tabel `guru` tidak memakai `created_at`/`updated_at` (`$timestamps = false`). Kolom `password` disembunyikan dari output JSON lewat `$hidden`.

### 2. Tabel `users`

- **Table name:** `users`
- **Model:** `App\Models\User` (extends `Illuminate\Foundation\Auth\User`)
- **Migration:** `0001_01_01_000000_create_users_table.php`
- **Relasi:** tidak ada relasi ke model lain.
- **Kolom:**

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| id | BIGINT UNSIGNED, auto increment | Tidak | – | Primary key |
| name | VARCHAR(255) | Tidak | – | Nama pengguna |
| email | VARCHAR(255), UNIQUE | Tidak | – | Email login, tidak boleh sama |
| email_verified_at | TIMESTAMP | Ya | NULL | Belum dipakai |
| password | VARCHAR(255) | Tidak | – | Hash bcrypt (cast `hashed`) |
| remember_token | VARCHAR(100) | Ya | NULL | Token "ingat saya" bawaan Laravel |
| created_at | TIMESTAMP | Ya | NULL | Waktu dibuat |
| updated_at | TIMESTAMP | Ya | NULL | Waktu diubah |

### 3. Tabel `sessions`

- **Table name:** `sessions` (dibuat di migration yang sama dengan `users`)
- **Fungsi:** tabel bawaan Laravel untuk driver session `database`. Proyek ini memakai `SESSION_DRIVER=file`, sehingga data session login (`guru_id`, `guru_nama`, `role`) disimpan di `storage/framework/sessions` dan tabel ini tidak terisi.

| Kolom | Tipe | Null | Default | Keterangan |
|---|---|---|---|---|
| id | VARCHAR(255) | Tidak | – | Primary key, ID session |
| user_id | BIGINT UNSIGNED, index | Ya | NULL | ID user jika login lewat `Auth` |
| ip_address | VARCHAR(45) | Ya | NULL | IP pengakses |
| user_agent | TEXT | Ya | NULL | Browser pengakses |
| payload | LONGTEXT | Tidak | – | Data session terenkripsi |
| last_activity | INT, index | Tidak | – | Waktu aktivitas terakhir (unix time) |

### Seeder

`Database\Seeders\GuruSeeder` membuat 1 akun guru dummy di tabel `guru` **dan** `users` (pakai `updateOrCreate` berdasarkan email, jadi aman dijalankan ulang):

| Nama | Email | Password |
|---|---|---|
| Ibu Yayu Sri Rahayu, S.Pd. | yayu.srirahayu@sekolah.sch.id | password123 |

## Controller & Route

### Controller

`App\Http\Controllers\UserController`

| Method | Fungsi |
|---|---|
| `login(Request $request)` | Validasi input, cek ke tabel `guru` dulu (`Guru::where('email', …)->first()` lalu dicek dengan `Hash::check`). Jika gagal, coba `Auth::attempt()` ke tabel `users`. Jika berhasil, ID session diganti (`$request->session()->regenerate()`), session `guru_id`, `guru_nama`, `role` diisi, lalu redirect ke `admin.dashboard`. Jika gagal, redirect ke `login` dengan pesan error dan `withInput(email)`. Error database (`QueryException`) dicatat dengan `report()` lalu ditampilkan sebagai pesan koneksi. |
| `register(Request $request)` | Validasi, lalu `User::create()` dengan password `Hash::make()`. Redirect ke `login` dengan pesan "Berhasil membuat akun, silakan login". |
| `logout(Request $request)` | `session()->forget(['guru_id','guru_nama','role'])`, `Auth::logout()`, `session()->invalidate()`, `session()->regenerateToken()`, lalu redirect ke `login`. |

### Middleware

Didaftarkan sebagai alias di `bootstrap/app.php`:

| Alias | Class | Aturan |
|---|---|---|
| `isGuest` | `App\Http\Middleware\IsGuest` | Jika sudah login (`Auth::check()` atau ada session `guru_id`), redirect ke `admin.dashboard`. |
| `guru.auth` | `App\Http\Middleware\GuruAuth` | Jika belum login, redirect ke `login` (atau JSON `401` untuk AJAX). |

### Route

| Method | URL | Nama Route | Controller / Aksi | Middleware |
|---|---|---|---|---|
| GET | `/login` | `login` | `view('login')` | `isGuest` |
| POST | `/login` | `login.store` | `UserController@login` | `isGuest` |
| GET | `/register` | `register` | `view('login')` | `isGuest` |
| POST | `/register` | `register.store` | `UserController@register` | `isGuest` |
| GET, POST | `/logout` | `logout` | `UserController@logout` | `guru.auth` |
| GET | `/admin` | `admin.dashboard` | `Admin\PresensiController@dashboard` (tujuan setelah login) | `guru.auth` |

### Validasi

**Login (`POST /login`)**

| Field | Aturan | Pesan Error |
|---|---|---|
| email | `required`, `email` | "Email harus diisi", "Format email tidak valid" |
| password | `required` | "Password harus diisi" |

**Register (`POST /register`)**

| Field | Aturan | Pesan Error |
|---|---|---|
| name | `required`, `min:3` | "Nama Lengkap harus diisi", "Nama minimal 3 karakter" |
| email | `required`, `email`, `unique:users,email` | "Email harus diisi", "Email tidak valid", "Email sudah terdaftar" |
| password | `required`, `min:6` | "Password harus diisi", "Password minimal 6 karakter" |
