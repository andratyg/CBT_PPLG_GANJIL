<?php

namespace App\Providers;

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
    }
}
