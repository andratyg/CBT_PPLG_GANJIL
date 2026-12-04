<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JawabanLatihan;
use App\Models\Siswa;
use App\Models\SoalLatihan;
use App\Models\TahapLatihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LatihanController extends Controller
{
    /**
     * Daftar tahap latihan beserta status terbuka/terkunci untuk siswa aktif
     */
    public function index(Request $request)
    {
        // 1. siswa aktif bisa dipilih lewat ?siswa_id= lalu disimpan di session (sama seperti halaman tugas)
        if ($request->filled('siswa_id') && Siswa::where('id', $request->query('siswa_id'))->exists()) {
            session(['active_siswa_id' => (int) $request->query('siswa_id')]);
        }
        $activeSiswa = $this->siswaAktif();

        // 2. tahap dengan status untuk siswa ini
        $daftarTahap = $this->daftarTahapDenganStatus($activeSiswa?->id);

        // 3. ringkasan XP siswa dan peringkat rombelnya
        $totalXp = 0;
        $peringkatSaya = null;
        $peringkatRombel = collect();
        if ($activeSiswa) {
            $totalXp = (int) JawabanLatihan::where('siswa_id', $activeSiswa->id)->where('is_benar', true)->sum('xp_didapat');
            $peringkatRombel = JawabanLatihan::peringkat($activeSiswa->rombel, false);
            $peringkatSaya = $peringkatRombel->firstWhere('id', $activeSiswa->id);
        }

        return view('siswa.latihan.index', [
            'daftarSiswa' => Siswa::orderBy('rombel')->orderBy('nama')->get(['id', 'nama', 'nis', 'rombel']),
            'activeSiswa' => $activeSiswa,
            'daftarTahap' => $daftarTahap,
            'totalXp' => $totalXp,
            'peringkatSaya' => $peringkatSaya,
            'peringkatRombel' => $peringkatRombel->take(10),
        ]);
    }

    /**
     * Membuka tahap: langsung menuju soal pertama yang belum selesai di tahap itu
     */
    public function tahap(int $id)
    {
        // 1. siswa wajib dipilih dulu
        $activeSiswa = $this->siswaAktif();
        if (!$activeSiswa) {
            return redirect()->route('siswa.latihan.index')->with('error', 'Pilih namamu dulu sebelum mengerjakan latihan.');
        }

        // 2. tahap harus sudah terbuka untuk siswa ini
        $tahap = $this->daftarTahapDenganStatus($activeSiswa->id)->firstWhere('id', $id);
        if (!$tahap) {
            abort(404);
        }
        if (!$tahap->terbuka) {
            return redirect()->route('siswa.latihan.index')->with('error', "Tahap \"{$tahap->judul}\" masih terkunci.");
        }
        if ($tahap->soalLatihan->isEmpty()) {
            return redirect()->route('siswa.latihan.index')->with('error', "Tahap \"{$tahap->judul}\" belum punya soal.");
        }

        // 3. soal pertama yang belum selesai, atau soal pertama kalau semuanya sudah selesai
        $soalTujuan = $tahap->soalLatihan->firstWhere('selesai', false) ?? $tahap->soalLatihan->first();

        return redirect()->route('siswa.latihan.soal', $soalTujuan->id);
    }

    /**
     * Halaman praktik: satu soal per layar dengan daftar semua soal di samping
     */
    public function soal(int $id)
    {
        // 1. siswa dipilih dan soal berada di tahap yang terbuka
        $hasil = $this->ambilSoalTerbuka($id);
        if ($hasil instanceof RedirectResponse) {
            return $hasil;
        }
        [$activeSiswa, $soal, $tahap, $daftarTahap] = $hasil;

        // 2. urutan semua soal (lintas tahap) untuk nomor "Soal X dari Y" dan tombol sebelumnya/berikutnya
        $semuaSoal = $daftarTahap->flatMap(fn ($t) => $t->soalLatihan)->values();
        $posisi = $semuaSoal->search(fn ($s) => $s->id === $soal->id);

        // 3. jawaban siswa untuk soal ini (bisa belum ada)
        $jawaban = JawabanLatihan::where('siswa_id', $activeSiswa->id)->where('soal_latihan_id', $soal->id)->first();

        return view('siswa.latihan.soal', [
            'activeSiswa' => $activeSiswa,
            'daftarTahap' => $daftarTahap,
            'tahap' => $tahap,
            'soal' => $soal,
            'jawaban' => $jawaban,
            'nomorSoal' => $posisi + 1,
            'jumlahSoal' => $semuaSoal->count(),
            'soalSebelumnya' => $posisi > 0 ? $semuaSoal[$posisi - 1] : null,
            'soalBerikutnya' => $semuaSoal->get($posisi + 1),
            'totalXp' => (int) JawabanLatihan::where('siswa_id', $activeSiswa->id)->where('is_benar', true)->sum('xp_didapat'),
        ]);
    }

    /**
     * Memeriksa jawaban satu soal. Boleh dicoba berulang sampai benar, tapi XP berkurang (lihat SoalLatihan::hitungXp)
     */
    public function jawab(Request $request, int $id)
    {
        $request->validate([
            'jawaban' => 'required|in:A,B,C,D',
        ], [
            'jawaban.required' => 'Pilih salah satu jawaban dulu.',
        ]);

        // 1. siswa dipilih dan soal berada di tahap yang terbuka
        $hasil = $this->ambilSoalTerbuka($id);
        if ($hasil instanceof RedirectResponse) {
            return $hasil;
        }
        [$activeSiswa, $soal] = $hasil;

        $kembali = redirect()->route('siswa.latihan.soal', $soal->id);

        // 2. soal yang sudah benar tidak bisa dijawab ulang
        $jawaban = JawabanLatihan::firstOrNew([
            'siswa_id' => $activeSiswa->id,
            'soal_latihan_id' => $soal->id,
        ]);
        if ($jawaban->is_benar) {
            return $kembali->with('info', 'Soal ini sudah kamu selesaikan.');
        }

        // 3. catat percobaan dan periksa jawabannya
        $jawaban->jumlah_percobaan = $jawaban->jumlah_percobaan + 1;
        $jawaban->jawaban = $request->input('jawaban');

        if ($request->input('jawaban') === $soal->kunci_jawaban) {
            $jawaban->is_benar = true;
            $jawaban->xp_didapat = $soal->hitungXp($jawaban->jumlah_percobaan, (bool) $jawaban->pakai_hint, (bool) $jawaban->lihat_solusi);
            $jawaban->waktu_benar = now();
            $jawaban->save();

            return $kembali->with('hasil', [true, "Benar! Kamu mendapat +{$jawaban->xp_didapat} XP."]);
        }

        $jawaban->is_benar = false;
        $jawaban->save();

        $xpBerikutnya = $soal->hitungXp($jawaban->jumlah_percobaan + 1, (bool) $jawaban->pakai_hint, (bool) $jawaban->lihat_solusi);

        return $kembali->with('hasil', [false, "Belum tepat. Coba lagi, XP kalau benar berikutnya: +{$xpBerikutnya}."]);
    }

    /**
     * Membuka hint soal. XP soal ini dibagi dua
     */
    public function hint(int $id)
    {
        $hasil = $this->ambilSoalTerbuka($id);
        if ($hasil instanceof RedirectResponse) {
            return $hasil;
        }
        [$activeSiswa, $soal] = $hasil;

        // hint hanya bisa dibuka kalau guru menulisnya dan soal belum selesai
        $jawaban = JawabanLatihan::firstOrNew(['siswa_id' => $activeSiswa->id, 'soal_latihan_id' => $soal->id]);
        if ($soal->hint && !$jawaban->is_benar) {
            $jawaban->pakai_hint = true;
            $jawaban->save();
        }

        return redirect()->route('siswa.latihan.soal', $soal->id);
    }

    /**
     * Membuka solusi (kunci + pembahasan). Soal tetap harus dijawab untuk selesai, tapi XP-nya 0
     */
    public function solusi(int $id)
    {
        $hasil = $this->ambilSoalTerbuka($id);
        if ($hasil instanceof RedirectResponse) {
            return $hasil;
        }
        [$activeSiswa, $soal] = $hasil;

        $jawaban = JawabanLatihan::firstOrNew(['siswa_id' => $activeSiswa->id, 'soal_latihan_id' => $soal->id]);
        if (!$jawaban->is_benar) {
            $jawaban->lihat_solusi = true;
            $jawaban->save();
        }

        return redirect()->route('siswa.latihan.soal', $soal->id);
    }

    /**
     * Papan peringkat XP: bulan ini dan sepanjang masa, untuk rombel siswa atau semua rombel
     */
    public function peringkat(Request $request)
    {
        $activeSiswa = $this->siswaAktif();

        // 1. lingkup "rombel" hanya bisa dipakai kalau siswa sudah dipilih
        $lingkup = $request->query('lingkup', 'rombel');
        if (!$activeSiswa || !$activeSiswa->rombel) {
            $lingkup = 'semua';
        }
        $rombel = $lingkup === 'rombel' ? $activeSiswa->rombel : null;

        return view('siswa.latihan.peringkat', [
            'activeSiswa' => $activeSiswa,
            'lingkup' => $lingkup,
            'peringkatBulanIni' => JawabanLatihan::peringkat($rombel, true),
            'peringkatSepanjangMasa' => JawabanLatihan::peringkat($rombel, false),
        ]);
    }

    /**
     * Siswa yang sedang dipilih di browser ini (disimpan di session)
     */
    private function siswaAktif(): ?Siswa
    {
        $siswaId = session('active_siswa_id');

        return $siswaId ? Siswa::find($siswaId) : null;
    }

    /**
     * Mengambil soal untuk siswa aktif, atau redirect kalau siswa belum dipilih / tahap soal masih terkunci.
     *
     * @return RedirectResponse|array{0: Siswa, 1: SoalLatihan, 2: TahapLatihan, 3: \Illuminate\Database\Eloquent\Collection<int, TahapLatihan>}
     */
    private function ambilSoalTerbuka(int $soalId): RedirectResponse|array
    {
        $activeSiswa = $this->siswaAktif();
        if (!$activeSiswa) {
            return redirect()->route('siswa.latihan.index')->with('error', 'Pilih namamu dulu sebelum mengerjakan latihan.');
        }

        $soal = SoalLatihan::findOrFail($soalId);
        $daftarTahap = $this->daftarTahapDenganStatus($activeSiswa->id);
        $tahap = $daftarTahap->firstWhere('id', $soal->tahap_latihan_id);
        if (!$tahap || !$tahap->terbuka) {
            return redirect()->route('siswa.latihan.index')->with('error', 'Soal ini berada di tahap yang masih terkunci.');
        }

        // pakai objek soal dari daftar tahap supaya status "selesai"-nya ikut terbawa
        $soal = $tahap->soalLatihan->firstWhere('id', $soal->id);

        return [$activeSiswa, $soal, $tahap, $daftarTahap];
    }

    /**
     * Semua tahap latihan beserta progres siswa.
     * Tahap pertama selalu terbuka; tahap berikutnya terbuka setelah semua soal wajib di tahap sebelumnya dijawab benar.
     */
    private function daftarTahapDenganStatus(?int $siswaId)
    {
        // 1. ambil tahap, BAB materinya, dan soalnya sesuai urutan
        $daftarTahap = TahapLatihan::with(['soalLatihan', 'bab'])->orderBy('urutan')->orderBy('id')->get();

        // 2. id soal yang sudah dijawab benar oleh siswa
        $soalBenarIds = [];
        if ($siswaId) {
            $soalBenarIds = JawabanLatihan::where('siswa_id', $siswaId)->where('is_benar', true)->pluck('soal_latihan_id')->all();
        }

        // 3. hitung progres dan status tiap tahap secara berurutan
        $bolehDibuka = true;
        $judulSebelumnya = null;
        foreach ($daftarTahap as $tahap) {
            foreach ($tahap->soalLatihan as $soal) {
                $soal->selesai = in_array($soal->id, $soalBenarIds);
            }

            $soalWajib = $tahap->soalLatihan->where('is_pengayaan', false);
            $soalPengayaan = $tahap->soalLatihan->where('is_pengayaan', true);

            $tahap->jumlah_wajib = $soalWajib->count();
            $tahap->wajib_selesai = $soalWajib->where('selesai', true)->count();
            $tahap->jumlah_pengayaan = $soalPengayaan->count();
            $tahap->pengayaan_selesai = $soalPengayaan->where('selesai', true)->count();
            $tahap->terbuka = $bolehDibuka;
            $tahap->selesai = $bolehDibuka && $tahap->wajib_selesai == $tahap->jumlah_wajib;
            $tahap->judul_sebelumnya = $judulSebelumnya;

            $bolehDibuka = $tahap->selesai;
            $judulSebelumnya = $tahap->judul;
        }

        return $daftarTahap;
    }
}
