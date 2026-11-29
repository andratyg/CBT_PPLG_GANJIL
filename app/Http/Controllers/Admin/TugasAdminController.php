<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TugasAdminController extends Controller
{
    public function index(Request $request)
    {
        $daftarTugas = Tugas::withCount('pengumpulanTugas')->orderBy('id', 'desc')->get();

        $selectedTugasId = $request->query('tugas_id', optional($daftarTugas->first())->id);
        $selectedTugas = $daftarTugas->firstWhere('id', $selectedTugasId) ?? $daftarTugas->first();

        $daftarSiswa = Siswa::orderBy('nama', 'asc')->get();

        // Ambil pengumpulan tugas untuk tugas yang dipilih
        $pengumpulanMap = collect();
        if ($selectedTugas) {
            $pengumpulanMap = PengumpulanTugas::where('tugas_id', $selectedTugas->id)
                ->orderBy('id', 'asc')
                ->get()
                ->keyBy('siswa_id');

            // Tampilkan siswa yang sudah mengumpulkan (dan belum dinilai) di bagian atas tabel
            $daftarSiswa = $daftarSiswa->sortBy(function ($siswa) use ($pengumpulanMap) {
                $pengumpulan = $pengumpulanMap->get($siswa->id);
                $status = $pengumpulan->status ?? 'Belum';
                $isSubmitted = in_array($status, ['Sudah', 'Terlambat']);

                if ($isSubmitted && $pengumpulan->skor === null) {
                    $rank = 0;
                } elseif ($isSubmitted) {
                    $rank = 1;
                } else {
                    $rank = 2;
                }

                return $rank . '_' . mb_strtolower($siswa->nama);
            })->values();
        }

        return view('admin.tugas.index', [
            'daftarTugas'    => $daftarTugas,
            'selectedTugas'  => $selectedTugas,
            'daftarSiswa'    => $daftarSiswa,
            'pengumpulanMap' => $pengumpulanMap,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:200',
            'instruksi' => 'required|string',
            'deadline'  => 'required|date',
        ], [
            'judul.required'     => 'Judul penugasan wajib diisi.',
            'instruksi.required' => 'Instruksi pengerjaan tugas wajib diisi.',
            'deadline.required'  => 'Tenggat waktu pengumpulan wajib ditentukan.',
        ]);

        $tugas = Tugas::create($validated);

        return redirect()->route('admin.tugas', ['tugas_id' => $tugas->id])
            ->with('success', 'Tugas baru berhasil diterbitkan untuk siswa!');
    }

    public function update(Request $request, int $id)
    {
        $tugas = Tugas::findOrFail($id);

        $validated = $request->validate([
            'judul'     => 'required|string|max:200',
            'instruksi' => 'required|string',
            'deadline'  => 'required|date',
        ], [
            'judul.required'     => 'Judul penugasan wajib diisi.',
            'instruksi.required' => 'Instruksi pengerjaan tugas wajib diisi.',
            'deadline.required'  => 'Tenggat waktu pengumpulan wajib ditentukan.',
        ]);

        $tugas->update($validated);

        return redirect()->route('admin.tugas', ['tugas_id' => $tugas->id])
            ->with('success', "Tugas '{$tugas->judul}' berhasil diperbarui!");
    }

    public function destroy(int $id)
    {
        $tugas = Tugas::findOrFail($id);
        $pengumpulanList = PengumpulanTugas::where('tugas_id', $id)->get();

        foreach ($pengumpulanList as $p) {
            if (!empty($p->path_file) && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->path_file)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($p->path_file);
            }
            $p->delete();
        }

        $judul = $tugas->judul;
        $tugas->delete();

        return redirect()->route('admin.tugas')->with('success', "Tugas '{$judul}' berhasil dihapus.");
    }

    public function detailPengumpulan(int $tugasId, int $siswaId)
    {
        $tugas = Tugas::findOrFail($tugasId);
        $siswa = Siswa::findOrFail($siswaId);
        $pengumpulan = PengumpulanTugas::where('tugas_id', $tugasId)
            ->where('siswa_id', $siswaId)
            ->orderBy('id', 'asc')
            ->first();

        return response()->json([
            'success' => true,
            'siswa'   => [
                'id'     => $siswa->id,
                'nama'   => $siswa->nama,
                'nis'    => $siswa->nis,
                'rombel' => $siswa->rombel,
                'rayon'  => $siswa->rayon,
            ],
            'tugas' => [
                'id'       => $tugas->id,
                'judul'    => $tugas->judul,
                'deadline' => $tugas->deadline ? Carbon::parse($tugas->deadline)->translatedFormat('d M Y, H:i') : null,
            ],
            'pengumpulan' => $pengumpulan ? [
                'id'           => $pengumpulan->id,
                'path_file'    => $pengumpulan->path_file,
                'file_url'     => $pengumpulan->path_file ? asset('storage/' . $pengumpulan->path_file) : null,
                'file_name'    => $pengumpulan->path_file ? basename($pengumpulan->path_file) : null,
                'skor'         => $pengumpulan->skor,
                'catatan'      => $pengumpulan->catatan,
                'status'       => $pengumpulan->status,
                'waktu_kumpul' => $pengumpulan->waktu_kumpul ? Carbon::parse($pengumpulan->waktu_kumpul)->translatedFormat('d M Y, H:i') : null,
            ] : null,
        ]);
    }

    public function simpanNilai(Request $request, int $tugasId)
    {
        Tugas::findOrFail($tugasId);

        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'skor'     => 'required|numeric|min:0|max:100',
            'catatan'  => 'nullable|string|max:1000',
        ], [
            'skor.required' => 'Nilai skor harus diisi.',
            'skor.numeric'  => 'Nilai skor harus berupa angka.',
            'skor.min'      => 'Skor minimal adalah 0.',
            'skor.max'      => 'Skor maksimal adalah 100.',
        ]);

        $siswaId = (int) $validated['siswa_id'];
        $skorInt = (int) round((float) $validated['skor']);

        $records = PengumpulanTugas::where('tugas_id', $tugasId)
            ->where('siswa_id', $siswaId)
            ->orderBy('id', 'asc')
            ->get();

        if ($records->isEmpty()) {
            $records = collect([
                new PengumpulanTugas([
                    'tugas_id'     => $tugasId,
                    'siswa_id'     => $siswaId,
                    'status'       => 'Sudah',
                    'waktu_kumpul' => Carbon::now(),
                ]),
            ]);
        }

        // Perbarui semua baris yang cocok agar tidak ada nilai lama yang tertinggal jika pernah ada duplikasi
        $primary = null;
        foreach ($records as $pengumpulan) {
            $pengumpulan->skor = $skorInt;
            if ($request->exists('catatan')) {
                $pengumpulan->catatan = $validated['catatan'] ?? null;
            }
            if (!$pengumpulan->status || $pengumpulan->status === 'Belum') {
                $pengumpulan->status = 'Sudah';
                $pengumpulan->waktu_kumpul = Carbon::now();
            }
            $pengumpulan->save();
            if ($primary === null) {
                $primary = $pengumpulan;
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Nilai skor berhasil disimpan!',
                'data'    => $primary,
            ]);
        }

        return redirect()->route('admin.tugas', ['tugas_id' => $tugasId])
            ->with('success', 'Nilai tugas siswa berhasil disimpan!');
    }
}
