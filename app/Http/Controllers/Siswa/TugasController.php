<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use App\Models\Rombel;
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
        $rombelList = collect();
        $siswaList = collect();
        $daftarTugas = collect();

        try {
            // Ambil daftar rombel dari tabel rombel atau siswa
            if (class_exists(Rombel::class)) {
                $rombelList = Rombel::orderBy('nama')->pluck('nama');
            }
            if ($rombelList->isEmpty() && class_exists(Siswa::class)) {
                $rombelList = Siswa::whereNotNull('rombel')->distinct()->orderBy('rombel')->pluck('rombel');
            }

            // Ambil daftar siswa
            if (class_exists(Siswa::class)) {
                $siswaList = Siswa::select('id', 'nama', 'nis', 'rombel', 'rayon')->orderBy('nama')->get();
            }

            // Ambil siswa aktif dari query param atau session (agar tersinkronisasi dengan Nilai Saya)
            $activeSiswa = null;
            $siswaId = $request->query('siswa_id') ?: session('active_siswa_id');
            if ($siswaId && $siswaList->isNotEmpty()) {
                $activeSiswa = $siswaList->firstWhere('id', (int) $siswaId);
                if ($activeSiswa) {
                    session(['active_siswa_id' => $activeSiswa->id]);
                }
            }

            // Ambil tugas dari database
            if (class_exists(Tugas::class)) {
                $daftarTugas = Tugas::with('pengumpulanTugas')->orderBy('deadline', 'asc')->get();
            }
        } catch (\Throwable $e) {
            // Fail-safe handling
        }

        return view('siswa.tugas.index', [
            'daftarRombel' => $rombelList,
            'daftarSiswa'  => $siswaList,
            'daftarTugas'  => $daftarTugas,
            'activeSiswa'  => $activeSiswa,
        ]);
    }

    /**
     * Mengambil status pengumpulan tugas untuk siswa tertentu via AJAX
     */
    public function status(Request $request)
    {
        $siswaId = $request->query('siswa_id');
        if (!$siswaId) {
            return response()->json(['submissions' => []]);
        }

        $submissions = PengumpulanTugas::where('siswa_id', $siswaId)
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
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'siswa_id' => 'required|exists:siswa,id',
            'berkas' => 'required|file|max:10240',
        ], [
            'berkas.required' => 'Berkas wajib diunggah sebelum mengumpulkan.',
            'berkas.max' => 'Ukuran berkas maksimal adalah 10MB.',
            'tugas_id.required' => 'Tugas tidak valid.',
            'siswa_id.required' => 'Identitas siswa belum dipilih.',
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
                'siswa_id' => $request->input('siswa_id'),
            ],
            [
                'path_file' => $path,
                'status' => $status,
                'waktu_kumpul' => now(),
            ]
        );

        // Simpan active_siswa_id di session agar konsisten
        session(['active_siswa_id' => $request->input('siswa_id')]);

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
