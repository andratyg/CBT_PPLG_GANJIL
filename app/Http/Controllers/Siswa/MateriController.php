<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Bab;
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    /**
     * Menampilkan materi pembelajaran / dashboard siswa
     * Mengambil data langsung dari database yang dikelola guru di Dashboard Admin Materi.
     */
    public function index(Request $request)
    {
        // 1. Ambil daftar Bab yang memiliki materi terdaftar di database
        $daftarBab = Bab::whereHas('materi')
            ->with(['materi' => function ($query) {
                $query->with('pertemuan')->orderBy('id', 'asc');
            }])
            ->orderBy('id', 'asc')
            ->get();

        // 2. Ambil materi umum yang tidak memiliki bab atau bab_id tidak ditemukan
        $materiUmum = Materi::where(function ($q) {
                $q->whereNull('bab_id')->orWhereDoesntHave('bab');
            })
            ->with('pertemuan')
            ->orderBy('id', 'asc')
            ->get();

        // Jika ada materi umum tanpa bab, tambahkan sebagai section tersendiri
        if ($materiUmum->isNotEmpty()) {
            $babUmum = new Bab();
            $babUmum->id = 0;
            $babUmum->nama_bab = 'Materi Tambahan & Suplemen Belajar';
            $babUmum->setRelation('materi', $materiUmum);
            $daftarBab->push($babUmum);
        }

        // 3. Statistik ringkas materi
        $totalMateri = Materi::count();
        $totalBab = $daftarBab->count();

        return view('siswa.materi.index', [
            'daftarBab'   => $daftarBab,
            'totalMateri' => $totalMateri,
            'totalBab'    => $totalBab,
        ]);
    }
}
