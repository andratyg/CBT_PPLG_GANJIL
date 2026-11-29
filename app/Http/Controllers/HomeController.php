<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\JawabanKuis;
use App\Models\Keaktifan;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\Presensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Guest / Beranda Aksara Wikrama.
     */
    public function index(Request $request)
    {
        $daftarBabTerbaru = Bab::withCount('materi')
            ->with(['materi' => function ($query) {
                $query->with('pertemuan')->orderBy('id', 'asc');
            }])
            ->orderByDesc('materi_count')
            ->orderByDesc('id')
            ->get();

        $kuisAktif = Kuis::where('is_dibuka', true)
            ->where(function ($q) {
                $q->whereNull('waktu_selesai')->orWhere('waktu_selesai', '>=', Carbon::now());
            })
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        $tugasAktif = Tugas::orderBy('deadline', 'desc')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        $aktivitasTerbaru = collect();

        foreach ($kuisAktif as $kuis) {
            $aktivitasTerbaru->push([
                'id'            => $kuis->id,
                'kategori_key'  => 'evaluasi',
                'jenis'         => $kuis->tipe === 'ujian' ? 'Ujian' : 'Kuis',
                'judul'         => $kuis->judul,
                'meta'          => ($kuis->durasi_menit ?? 60) . ' Menit',
                'submeta'       => $kuis->rombel ?: 'Semua Rombel',
                'instruksi'     => 'Siapkan token aktif dari guru pengawas. Evaluasi berlangsung selama ' . ($kuis->durasi_menit ?? 60) . ' menit dengan batas KKM ' . ($kuis->kkm ?? 75) . '.',
                'deadline_full' => $kuis->waktu_selesai ? Carbon::parse($kuis->waktu_selesai)->translatedFormat('d M Y, H:i') . ' WIB' : 'Terbuka saat sesi kelas',
                'kkm'           => $kuis->kkm ?? 75,
                'is_late'       => false,
                'url'           => route('siswa.kuis.index'),
            ]);
        }

        foreach ($tugasAktif as $tugas) {
            $isPast = $tugas->deadline && Carbon::parse($tugas->deadline)->isPast();
            $aktivitasTerbaru->push([
                'id'            => $tugas->id,
                'kategori_key'  => 'tugas',
                'jenis'         => 'Tugas',
                'judul'         => $tugas->judul,
                'meta'          => $tugas->deadline ? Carbon::parse($tugas->deadline)->translatedFormat('d M Y') : 'Tanpa Tenggat',
                'submeta'       => $isPast ? 'Tenggat Terlewati' : 'Aktif Dikumpul',
                'instruksi'     => $tugas->instruksi ?: 'Unggah berkas jawaban pada menu Latihan & Tugas sesuai format yang ditentukan guru.',
                'deadline_full' => $tugas->deadline ? Carbon::parse($tugas->deadline)->translatedFormat('d M Y, H:i') . ' WIB' : 'Fleksibel tanpa tenggat',
                'kkm'           => 75,
                'is_late'       => $isPast,
                'url'           => route('siswa.tugas'),
            ]);
        }

        $daftarRombel = Rombel::orderBy('nama')->pluck('nama');
        if ($daftarRombel->isEmpty()) {
            $daftarRombel = Siswa::whereNotNull('rombel')->distinct()->orderBy('rombel')->pluck('rombel');
        }

        $daftarSiswa = Siswa::select('id', 'nama', 'nis', 'rombel', 'rayon')->orderBy('nama')->get();
        $activeSiswa = session()->has('active_siswa_id')
            ? $daftarSiswa->firstWhere('id', (int) session('active_siswa_id'))
            : null;

        return view('home', [
            'daftarBabTerbaru'  => $daftarBabTerbaru,
            'aktivitasTerbaru'  => $aktivitasTerbaru->take(8),
            'daftarRombel'      => $daftarRombel,
            'daftarSiswa'       => $daftarSiswa,
            'activeSiswa'       => $activeSiswa,
            'totalMateri'       => Materi::count(),
            'totalTugas'        => Tugas::count(),
            'totalKuisAktif'    => Kuis::where('is_dibuka', true)->count(),
        ]);
    }

    /**
     * Mengembalikan ringkasan progres nyata dari database untuk siswa terpilih di beranda.
     */
    public function ringkasanSiswa(Request $request)
    {
        $siswaId = (int) $request->query('siswa_id');
        $siswa = Siswa::select('id', 'nama', 'nis', 'rombel', 'rayon')->find($siswaId);

        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data siswa tidak ditemukan.',
            ], 404);
        }

        session(['active_siswa_id' => $siswa->id]);

        $totalTugas = Tugas::count();
        $pengumpulan = PengumpulanTugas::where('siswa_id', $siswa->id)->get();
        $tugasSelesai = $pengumpulan->count();
        $skorTugas = $pengumpulan->whereNotNull('skor')->pluck('skor')->all();
        $rataTugas = count($skorTugas) > 0 ? round(array_sum($skorTugas) / count($skorTugas), 1) : 0;

        $kuisList = Kuis::all();
        $skorKuis = [];
        $kuisSelesai = 0;

        foreach ($kuisList as $kuis) {
            $jawaban = JawabanKuis::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->get();
            if ($jawaban->isNotEmpty()) {
                $kuisSelesai++;
                $isDirahasiakan = ($kuis->tipe === 'ujian' && !$kuis->tampilkan_nilai);
                if (!$isDirahasiakan) {
                    $skorKuis[] = $jawaban->sum('skor');
                }
            }
        }
        $rataKuis = count($skorKuis) > 0 ? round(array_sum($skorKuis) / count($skorKuis), 1) : 0;

        $poinKeaktifan = (int) Keaktifan::where('siswa_id', $siswa->id)->sum('poin');

        $presensi = Presensi::where('siswa_id', $siswa->id)->get();
        $persentaseHadir = $presensi->isNotEmpty()
            ? (int) round(($presensi->where('status', 'hadir')->count() / $presensi->count()) * 100)
            : 100;

        return response()->json([
            'success'          => true,
            'siswa'            => $siswa,
            'rata_tugas'       => $rataTugas,
            'rata_kuis'        => $rataKuis,
            'tugas_total'      => $totalTugas,
            'tugas_selesai'    => $tugasSelesai,
            'tugas_belum'      => max(0, $totalTugas - $tugasSelesai),
            'kuis_selesai'     => $kuisSelesai,
            'poin_keaktifan'   => $poinKeaktifan,
            'persentase_hadir' => $persentaseHadir,
            'presensi_count'   => $presensi->count(),
        ]);
    }
}
