<?php

namespace App\Providers;

use App\Models\Siswa;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('admin.*', function ($view) {
            $nama = session('guru_nama', 'Guru');

            // Buang sapaan ("Pak", "Bu") dan gelar setelah koma sebelum ambil huruf depan.
            $inti = trim(preg_replace('/^(Pak|Bu|Ibu|Bapak)\s+|,.*$/i', '', $nama));
            $inisial = collect(preg_split('/\s+/', $inti))
                ->filter()->take(2)
                ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                ->implode('');

            $view->with('guruNama', $nama)->with('guruInisial', $inisial ?: 'G');
        });

        // siswa yang sedang masuk ditampilkan di navbar portal siswa
        View::composer('components.navbar', function ($view) {
            $view->with('siswaMasuk', Siswa::yangMasuk());
        });

        // daftar nama untuk jendela masuk siswa (tanpa NIS, karena NIS adalah kode akses awal)
        View::composer('siswa._masuk-modal', function ($view) {
            $daftarSiswa = Siswa::select('id', 'nama', 'rombel')->orderBy('rombel')->orderBy('nama')->get();

            $view->with('daftarSiswaMasuk', $daftarSiswa)
                ->with('daftarRombelMasuk', $daftarSiswa->pluck('rombel')->filter()->unique()->values());
        });
    }
}
