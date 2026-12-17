<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    /**
     * Menampilkan daftar tugas & latihan mandiri siswa langsung dari database
     */
    public function index(Request $request)
    {
        $daftarTugas = collect();
        $activeSiswa = null;

        try {
            // Siswa aktif hanya dari siswa yang sudah masuk dengan kode akses
            $activeSiswa = Siswa::yangMasuk();

            // Ambil tugas dari database
            if (class_exists(Tugas::class)) {
                $daftarTugas = Tugas::with('pengumpulanTugas')->orderBy('deadline', 'asc')->get();
            }
        } catch (\Throwable $e) {
            // Fail-safe handling
        }

        return view('siswa.tugas.index', [
            'daftarTugas'  => $daftarTugas,
            'activeSiswa'  => $activeSiswa,
        ]);
    }

    /**
     * Mengambil status pengumpulan tugas untuk siswa tertentu via AJAX
     */
    public function status()
    {
        // status pengumpulan hanya milik siswa yang sudah masuk
        $siswa = Siswa::yangMasuk();
        if (!$siswa) {
            return response()->json(['submissions' => []]);
        }

        $submissions = PengumpulanTugas::where('siswa_id', $siswa->id)
            ->get(['tugas_id', 'status', 'path_file', 'skor', 'catatan', 'waktu_kumpul'])
            ->keyBy('tugas_id');

        return response()->json([
            'submissions' => $submissions
        ]);
    }

    /**
     * Menangani pengumpulan berkas tugas siswa
     */
    public function kumpulkan(Request $request)
    {
        // 1. tugas hanya bisa dikumpulkan oleh siswa yang sudah masuk dengan kode akses
        $siswa = Siswa::yangMasuk();
        if (!$siswa) {
            $pesan = 'Masuk dulu dengan nama dan kode aksesmu sebelum mengumpulkan tugas.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $pesan], 401);
            }

            return back()->with('error', $pesan);
        }

        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'berkas' => 'required|file|max:10240',
        ], [
            'berkas.required' => 'Berkas wajib diunggah sebelum mengumpulkan.',
            'berkas.max' => 'Ukuran berkas maksimal adalah 10MB.',
            'tugas_id.required' => 'Tugas tidak valid.',
        ]);

        $tugas = Tugas::findOrFail($request->input('tugas_id'));
        $isLate = false;
        if ($tugas->deadline && now()->greaterThan($tugas->deadline)) {
            $isLate = true;
        }

        $path = $request->file('berkas')->store('pengumpulan_tugas', 'public');
        $status = $isLate ? 'Terlambat' : 'Sudah';

        $pengumpulan = PengumpulanTugas::updateOrCreate(
            [
                'tugas_id' => $request->input('tugas_id'),
                'siswa_id' => $siswa->id,
            ],
            [
                'path_file' => $path,
                'status' => $status,
                'waktu_kumpul' => now(),
            ]
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dikumpulkan!',
                'submission' => [
                    'tugas_id' => $pengumpulan->tugas_id,
                    'status' => $pengumpulan->status,
                    'path_file' => $pengumpulan->path_file,
                    'waktu_kumpul' => $pengumpulan->waktu_kumpul ? $pengumpulan->waktu_kumpul->format('d M Y, H:i') . ' WIB' : now()->format('d M Y, H:i') . ' WIB',
                ]
            ]);
        }

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
