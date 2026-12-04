<?php

use App\Http\Controllers\Admin\AdministrasiAdminController;
use App\Http\Controllers\Admin\KuisAdminController;
use App\Http\Controllers\Admin\LatihanAdminController;
use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\MateriAdminController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\TugasAdminController;
use App\Http\Controllers\Siswa\KuisController;
use App\Http\Controllers\Siswa\LatihanController;
use App\Http\Controllers\Siswa\MateriController;
use App\Http\Controllers\Siswa\NilaiController;
use App\Http\Controllers\Siswa\TugasController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// ROUTE BERANDA GUEST & PORTAL SISWA
// =========================================================================
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/guest/siswa-ringkasan', [\App\Http\Controllers\HomeController::class, 'ringkasanSiswa'])->name('guest.siswa.ringkasan');

Route::name('siswa.')->group(function () {
    Route::get('/materi', [MateriController::class, 'index'])->name('materi');
    Route::get('/materi/daftar', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas');
    Route::get('/tugas/status', [TugasController::class, 'status'])->name('tugas.status');
    Route::post('/tugas/kumpulkan', [TugasController::class, 'kumpulkan'])->name('tugas.kumpul');

    // Latihan bertahap (tahap terbuka berurutan + peringkat XP)
    Route::get('/latihan', [LatihanController::class, 'index'])->name('latihan.index');
    Route::get('/latihan/peringkat', [LatihanController::class, 'peringkat'])->name('latihan.peringkat');
    Route::get('/latihan/tahap/{id}', [LatihanController::class, 'tahap'])->name('latihan.tahap');
    Route::get('/latihan/soal/{id}', [LatihanController::class, 'soal'])->name('latihan.soal');
    Route::post('/latihan/soal/{id}/jawab', [LatihanController::class, 'jawab'])->name('latihan.jawab');
    Route::post('/latihan/soal/{id}/hint', [LatihanController::class, 'hint'])->name('latihan.hint');
    Route::post('/latihan/soal/{id}/solusi', [LatihanController::class, 'solusi'])->name('latihan.solusi');

    // Kuis & Ujian
    Route::get('/kuis', [KuisController::class, 'index'])->name('kuis.index');
    Route::post('/kuis/cek-token', [KuisController::class, 'cekToken'])->name('kuis.cekToken');
    Route::get('/kuis/{id}/kerjakan', [KuisController::class, 'kerjakan'])->name('kuis.kerjakan');
    Route::post('/kuis/{id}/submit', [KuisController::class, 'submit'])->name('kuis.submit');
    Route::post('/kuis/{id}/pelanggaran', [KuisController::class, 'catatPelanggaran'])->name('kuis.pelanggaran');
    Route::post('/kuis/{id}/heartbeat', [KuisController::class, 'heartbeat'])->name('kuis.heartbeat');

    // Nilai Saya
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');

    // Sinkronisasi Identitas Siswa Aktif Antar-Halaman via Session
    Route::post('/session/set-active-siswa', function (\Illuminate\Http\Request $request) {
        $siswaId = $request->input('siswa_id') ?? $request->json('siswa_id');
        if (!$siswaId) {
            $data = json_decode($request->getContent(), true);
            $siswaId = $data['siswa_id'] ?? null;
        }

        if ($siswaId && \App\Models\Siswa::where('id', $siswaId)->exists()) {
            session(['active_siswa_id' => (int) $siswaId]);
            return response()->json(['success' => true, 'siswa_id' => (int) $siswaId]);
        }
        return response()->json(['success' => false, 'received' => $siswaId], 400);
    })->name('session.setActiveSiswa');
});

// =========================================================================
// KELOMPOK ROUTE YANG HANYA BISA DIAKSES OLEH USER SEBELUM LOGIN (isGuest)
// =========================================================================
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [UserController::class, 'login'])->name('login.store');

    Route::get('/register', function () {
        return view('login');
    })->name('register');

    Route::post('/register', [UserController::class, 'register'])->name('register.store');
});

// =========================================================================
// KELOMPOK ROUTE YANG HANYA BISA DIAKSES SETELAH LOGIN GURU (guru.auth)
// =========================================================================
Route::middleware(['guru.auth'])->group(function () {
    // Logout bisa via GET maupun POST
    Route::match(['get', 'post'], '/logout', [UserController::class, 'logout'])->name('logout');

    // Prefix untuk mengelompokkan route admin guru yang path-nya diawali dengan /admin
    Route::prefix('admin')->name('admin.')->group(function () {
        // Route Dashboard Utama Admin Guru
        Route::get('/', [PresensiController::class, 'dashboard'])->name('dashboard');

        // Route Kelola Presensi Siswa (Berbasis Database & Multi-Rombel)
        Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi');
        Route::post('/presensi/simpan', [PresensiController::class, 'simpan'])->name('presensi.simpan');
        Route::post('/pertemuan/tambah', [PresensiController::class, 'tambahPertemuan'])->name('pertemuan.tambah');
        Route::get('/presensi/export-excel', [PresensiController::class, 'exportExcel'])->name('presensi.export-excel');

        // 1. Materi Pembelajaran & BAB Kurikulum
        Route::get('/materi', [MateriAdminController::class, 'index'])->name('materi');
        Route::post('/materi', [MateriAdminController::class, 'store'])->name('materi.store');
        Route::put('/materi/{id}', [MateriAdminController::class, 'update'])->name('materi.update');
        Route::delete('/materi/{id}', [MateriAdminController::class, 'destroy'])->name('materi.destroy');
        Route::post('/materi/bab', [MateriAdminController::class, 'storeBab'])->name('materi.bab.store');
        Route::put('/materi/bab/{id}', [MateriAdminController::class, 'updateBab'])->name('materi.bab.update');
        Route::delete('/materi/bab/{id}', [MateriAdminController::class, 'destroyBab'])->name('materi.bab.destroy');

        // 2a. Latihan bertahap (tahap, soal pilihan ganda & peringkat XP)
        Route::get('/latihan', [LatihanAdminController::class, 'index'])->name('latihan');
        Route::post('/latihan/tahap', [LatihanAdminController::class, 'storeTahap'])->name('latihan.tahap.store');
        Route::put('/latihan/tahap/{id}', [LatihanAdminController::class, 'updateTahap'])->name('latihan.tahap.update');
        Route::delete('/latihan/tahap/{id}', [LatihanAdminController::class, 'destroyTahap'])->name('latihan.tahap.destroy');
        Route::post('/latihan/soal', [LatihanAdminController::class, 'storeSoal'])->name('latihan.soal.store');
        Route::put('/latihan/soal/{id}', [LatihanAdminController::class, 'updateSoal'])->name('latihan.soal.update');
        Route::delete('/latihan/soal/{id}', [LatihanAdminController::class, 'destroySoal'])->name('latihan.soal.destroy');

        // 2b. Tugas (Pengumpulan berkas, Penilaian & Feedback)
        Route::get('/tugas', [TugasAdminController::class, 'index'])->name('tugas');
        Route::post('/tugas', [TugasAdminController::class, 'store'])->name('tugas.store');
        Route::put('/tugas/{id}', [TugasAdminController::class, 'update'])->name('tugas.update');
        Route::delete('/tugas/{id}', [TugasAdminController::class, 'destroy'])->name('tugas.destroy');
        Route::get('/tugas/{tugas_id}/siswa/{siswa_id}/detail', [TugasAdminController::class, 'detailPengumpulan'])->name('tugas.detail-pengumpulan');
        Route::post('/tugas/nilai/{id}', [TugasAdminController::class, 'simpanNilai'])->name('tugas.nilai');

        // 3. Kuis & Ujian (Evaluasi, Soal & Token)
        Route::get('/kuis', [KuisAdminController::class, 'index'])->name('kuis');
        Route::post('/kuis', [KuisAdminController::class, 'store'])->name('kuis.store');
        Route::get('/kuis/template-soal', [KuisAdminController::class, 'templateSoal'])->name('kuis.template-soal');
        Route::post('/kuis/impor-soal', [KuisAdminController::class, 'imporSoal'])->name('kuis.impor-soal');
        Route::get('/kuis/{id}/edit-data', [KuisAdminController::class, 'editData'])->name('kuis.edit-data');
        Route::put('/kuis/{id}', [KuisAdminController::class, 'update'])->name('kuis.update');
        Route::delete('/kuis/{id}', [KuisAdminController::class, 'destroy'])->name('kuis.destroy');
        Route::get('/kuis/detail-siswa', [KuisAdminController::class, 'detailSiswa'])->name('kuis.detail-siswa');
        Route::post('/kuis/nilai-esai', [KuisAdminController::class, 'simpanNilaiEsai'])->name('kuis.nilai-esai');
        Route::post('/kuis/{id}/toggle-nilai', [KuisAdminController::class, 'toggleTampilkanNilai'])->name('kuis.toggle-nilai');
        Route::post('/kuis/{id}/toggle-anti-contek', [KuisAdminController::class, 'toggleAntiContek'])->name('kuis.toggle-anti-contek');
        Route::post('/kuis/{id}/update-anti-contek', [KuisAdminController::class, 'updateAntiContek'])->name('kuis.update-anti-contek');
        Route::post('/kuis/{id}/toggle-akses', [KuisAdminController::class, 'toggleAkses'])->name('kuis.toggle-akses');
        Route::post('/kuis/{id}/update-jadwal', [KuisAdminController::class, 'updateJadwal'])->name('kuis.update-jadwal');
        Route::get('/kuis/{id}/live-monitor', [KuisAdminController::class, 'liveMonitor'])->name('kuis.live-monitor');
        Route::post('/kuis/{id}/force-submit', [KuisAdminController::class, 'forceSubmitSiswa'])->name('kuis.force-submit');
        Route::post('/kuis/{id}/reset-pelanggaran', [KuisAdminController::class, 'resetPelanggaran'])->name('kuis.reset-pelanggaran');
        Route::post('/kuis/{id}/update-token', [KuisAdminController::class, 'updateToken'])->name('kuis.update-token');
        Route::post('/kuis/{id}/update-kkm', [KuisAdminController::class, 'updateKkm'])->name('kuis.update-kkm');

        // 4. Administrasi & Data (Data Siswa, Jurnal Mengajar, Poin Keaktifan & Rekap Nilai Excel)
        Route::get('/administrasi', [AdministrasiAdminController::class, 'index'])->name('administrasi');
        Route::get('/administrasi/export-nilai-csv', [AdministrasiAdminController::class, 'exportNilaiCsv'])->name('administrasi.export-nilai-csv');
        Route::get('/administrasi/siswa/data', [MasterDataController::class, 'dataSiswa'])->name('administrasi.siswa.data');
        Route::post('/administrasi/jurnal', [AdministrasiAdminController::class, 'storeJurnal'])->name('administrasi.jurnal.store');
        Route::post('/administrasi/keaktifan', [AdministrasiAdminController::class, 'storeKeaktifan'])->name('administrasi.keaktifan.store');
        Route::get('/administrasi/keaktifan/riwayat/{siswa_id}', [AdministrasiAdminController::class, 'riwayatKeaktifan'])->name('administrasi.keaktifan.riwayat');
        Route::delete('/administrasi/keaktifan/{id}', [AdministrasiAdminController::class, 'destroyKeaktifan'])->name('administrasi.keaktifan.destroy');
        Route::post('/administrasi/kolom', [AdministrasiAdminController::class, 'storeKolom'])->name('administrasi.kolom.store');
        Route::put('/administrasi/kolom/{id}', [AdministrasiAdminController::class, 'updateKolom'])->name('administrasi.kolom.update');
        Route::delete('/administrasi/kolom/{id}', [AdministrasiAdminController::class, 'destroyKolom'])->name('administrasi.kolom.destroy');
        Route::post('/administrasi/kolom/nilai', [AdministrasiAdminController::class, 'updateNilaiKolom'])->name('administrasi.kolom.nilai');
        Route::post('/administrasi/pengaturan-nilai', [AdministrasiAdminController::class, 'updatePengaturanNilai'])->name('administrasi.pengaturan-nilai.update');

        // 5. CRUD Data Master (Siswa, Rombel, Guru). CRUD BAB ada di grup Materi (admin.materi.bab.*)
        Route::get('/master', [MasterDataController::class, 'index'])->name('master');
        Route::get('/master/siswa/data', [MasterDataController::class, 'dataSiswa'])->name('master.siswa.data');
        Route::post('/master/siswa', [MasterDataController::class, 'storeSiswa'])->name('master.siswa.store');
        Route::put('/master/siswa/{id}', [MasterDataController::class, 'updateSiswa'])->name('master.siswa.update');
        Route::delete('/master/siswa/{id}', [MasterDataController::class, 'destroySiswa'])->name('master.siswa.destroy');
        Route::get('/master/siswa/export-excel', [MasterDataController::class, 'exportSiswaExcel'])->name('master.siswa.export-excel');
        Route::get('/master/siswa/template-excel', [MasterDataController::class, 'templateSiswaExcel'])->name('master.siswa.template-excel');
        Route::post('/master/siswa/import-excel', [MasterDataController::class, 'importSiswaExcel'])->name('master.siswa.import-excel');
        Route::post('/master/rombel', [MasterDataController::class, 'storeRombel'])->name('master.rombel.store');

        Route::post('/master/guru', [MasterDataController::class, 'storeGuru'])->name('master.guru.store');
        Route::put('/master/guru/{id}', [MasterDataController::class, 'updateGuru'])->name('master.guru.update');
        Route::delete('/master/guru/{id}', [MasterDataController::class, 'destroyGuru'])->name('master.guru.destroy');
    });
});
