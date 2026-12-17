<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JawabanKuis;
use App\Models\Kuis;
use App\Models\PelanggaranKuis;
use App\Models\SesiUjian;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KuisController extends Controller
{
    /**
     * Halaman Masukkan Token Kuis (Sesuai Figma: Kuis & Ujian — Masukkan Token.png)
     */
    public function index()
    {
        $daftarKuisInfo = Kuis::select('id', 'judul', 'tipe', 'rombel', 'durasi_menit', 'kkm', 'anti_contek', 'is_dibuka', 'waktu_mulai', 'waktu_selesai')
            ->orderByDesc('is_dibuka')
            ->orderByDesc('id')
            ->take(6)
            ->get()
            ->map(function ($k) {
                $akses = $k->cekStatusAkses();
                return [
                    'id'           => $k->id,
                    'judul'        => $k->judul,
                    'tipe'         => $k->tipe === 'ujian' ? 'Ujian' : 'Kuis',
                    'rombel'       => $k->rombel ?: 'Semua Rombel',
                    'durasi_menit' => $k->durasi_menit ?? 60,
                    'kkm'          => $k->kkm ?? 75,
                    'anti_contek'  => (bool) $k->anti_contek,
                    'status_kode'  => $akses['status_kode'],
                    'boleh_akses'  => $akses['boleh_akses'],
                    'jadwal'       => $k->waktu_selesai
                        ? \Carbon\Carbon::parse($k->waktu_selesai)->translatedFormat('d M Y, H:i') . ' WIB'
                        : 'Mengikuti sesi kelas',
                ];
            });

        return view('siswa.kuis.index', [
            'daftarKuisInfo' => $daftarKuisInfo,
            'siswaMasuk' => Siswa::yangMasuk(),
        ]);
    }

    /**
     * Memverifikasi token kuis via AJAX
     */
    public function cekToken(Request $request)
    {
        $token = strtoupper(trim($request->input('token')));

        if (empty($token)) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak boleh kosong.',
            ], 422);
        }

        // Cari kuis berdasarkan token
        $kuis = Kuis::where('token', $token)->first();

        if (!$kuis) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid atau kuis sudah berakhir',
            ]);
        }

        // Cek status buka/tutup dan jadwal mulai/selesai ujian
        $statusAkses = $kuis->cekStatusAkses();
        if (!$statusAkses['boleh_akses']) {
            return response()->json([
                'success' => false,
                'status_akses' => $statusAkses['status_kode'],
                'message' => $statusAkses['pesan'],
            ]);
        }

        if (!$kuis->soalKuis()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kuis ini belum memiliki soal. Hubungi guru pengampu.',
            ]);
        }

        // Catat di session bahwa browser ini sudah memasukkan token yang benar untuk kuis ini
        session(['ujian.' . $kuis->id . '.token' => strtoupper((string) $kuis->token)]);

        // Ambil daftar siswa untuk rombel kuis tersebut (tanpa NIS, karena NIS adalah kode akses awal)
        $siswaQuery = Siswa::query();
        if (!empty($kuis->rombel)) {
            $siswaQuery->where('rombel', $kuis->rombel);
        }
        $daftarSiswa = $siswaQuery->orderBy('nama')->get(['id', 'nama', 'rombel']);

        // Jika rombel spesifik tidak memiliki siswa, ambil semua siswa sebagai fallback
        if ($daftarSiswa->isEmpty()) {
            $daftarSiswa = Siswa::orderBy('nama')->get(['id', 'nama', 'rombel']);
        }

        // siswa yang sudah masuk di browser ini langsung dikonfirmasi, tidak perlu memilih nama lagi
        $siswaMasuk = Siswa::yangMasuk();

        return response()->json([
            'success' => true,
            'kuis' => [
                'id' => $kuis->id,
                'judul' => $kuis->judul,
                'rombel' => $kuis->rombel,
                'durasi_menit' => $kuis->durasi_menit ?? 60,
                'kkm' => $kuis->kkm ?? 75,
                'anti_contek' => (bool) $kuis->anti_contek,
                'wajib_fullscreen' => ($kuis->tipe === 'ujian' || (bool) $kuis->anti_contek),
                'maks_pelanggaran' => $kuis->maks_pelanggaran ?? 3,
                'acak_soal' => (bool) $kuis->acak_soal,
                'jumlah_soal' => $kuis->soalKuis()->count(),
            ],
            'siswa' => $daftarSiswa,
            'siswa_aktif' => $siswaMasuk ? ['id' => $siswaMasuk->id, 'nama' => $siswaMasuk->nama, 'rombel' => $siswaMasuk->rombel] : null,
        ]);
    }

    /**
     * Halaman Ujian / Pengerjaan Soal Kuis (Sesuai Figma: Kuis & Ujian — Soal Pilihan Ganda & Soal Esai.png)
     */
    public function kerjakan(Request $request, $id)
    {
        $kuis = Kuis::with('soalKuis')->findOrFail($id);

        // ujian dikerjakan atas nama siswa yang sudah masuk dengan kode akses (bukan ?siswa_id= di alamat)
        $siswa = Siswa::yangMasuk();

        if (!$siswa) {
            return redirect()->route('siswa.kuis.index')->with('error', 'Masuk dulu dengan nama dan kode aksesmu sebelum mengerjakan.');
        }

        // data ujian yang tersimpan di session browser ini, contoh isinya:
        // ['token' => 'ID-1234-AB', 'siswa_id' => 5, 'kunci' => 'kode acak 40 huruf']
        $dataSession = session('ujian.' . $kuis->id, []);

        // 1. cek token
        // token boleh berasal dari session (hasil cekToken) atau dari url (?token=...)
        $tokenKuis = strtoupper((string) $kuis->token);
        $tokenDariSession = $dataSession['token'] ?? '';
        $tokenDariUrl = strtoupper(trim($request->query('token', '')));
        $tokenBenar = $tokenKuis != '' && ($tokenDariSession == $tokenKuis || $tokenDariUrl == $tokenKuis);

        // browser yang sudah pernah membuka ujian siswa ini (misalnya refresh halaman) tidak perlu token lagi
        $sudahPernahMasuk = ($dataSession['siswa_id'] ?? null) == $siswa->id;

        if (!$tokenBenar && !$sudahPernahMasuk) {
            return redirect()->route('siswa.kuis.index')
                ->with('error', 'Masukkan token ujian terlebih dahulu sebelum memilih identitas.');
        }

        $sesi = SesiUjian::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->first();
        $sudahAdaJawaban = JawabanKuis::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->exists();

        // ujian sedang berjalan = status sesi 'sedang_mengerjakan' dan sudah punya kunci perangkat
        // (sesi lama yang dibuat sebelum ada kunci perangkat dianggap belum mulai)
        $sedangBerjalan = $sesi && $sesi->status == 'sedang_mengerjakan' && $sesi->kunci_perangkat;

        // ujian sudah dikumpulkan = jawabannya sudah ada dan ujiannya tidak sedang berjalan
        $sudahDikumpulkan = $sudahAdaJawaban && !$sedangBerjalan;

        // kunci perangkat milik browser ini (kosong jika browser ini baru pertama kali membuka ujian)
        $kunciBrowser = $dataSession['kunci'] ?? null;

        // 2. satu siswa hanya boleh ujian di satu perangkat
        // perangkat lain ditolak selama perangkat pertama masih mengirim heartbeat (kurang dari 60 detik lalu)
        if ($sedangBerjalan
            && $sesi->kunci_perangkat !== $kunciBrowser
            && $sesi->last_heartbeat_at
            && $sesi->last_heartbeat_at->diffInSeconds(now()) < 60
        ) {
            return redirect()->route('siswa.kuis.index')
                ->with('error', "Ujian atas nama {$siswa->nama} sedang aktif di perangkat lain. Jika perangkatmu sebelumnya bermasalah, tunggu sekitar 1 menit lalu coba lagi, atau lapor ke guru pengawas.");
        }

        // 3. waktu sudah habis saat siswa tidak membuka halaman ujian
        // maka jawaban terakhir yang tersimpan (draf) langsung dikumpulkan
        if ($sedangBerjalan && $this->hitungSisaDetik($kuis, $sesi) <= 0) {
            $this->simpanJawaban($kuis, $sesi, $sesi->jawaban_draf ?? []);

            if ($sesi->force_submit) {
                $pesan = "Ujian '{$kuis->judul}' dihentikan oleh guru pengawas. Jawaban terakhir yang tersimpan sudah dikumpulkan.";
            } else {
                $pesan = "Waktu pengerjaan '{$kuis->judul}' sudah habis. Jawaban terakhir yang tersimpan sudah dikumpulkan otomatis.";
            }

            return redirect()->route('siswa.nilai.index', ['siswa_id' => $siswa->id])->with('success', $pesan);
        }

        // 4. ujian dihentikan paksa oleh guru pengawas sebelum siswa sempat mulai
        if ($sesi && $sesi->force_submit) {
            return redirect()->route('siswa.nilai.index', ['siswa_id' => $siswa->id])
                ->with('success', "Ujian '{$kuis->judul}' telah dihentikan oleh guru pengawas.");
        }

        // 5. ujian hanya bisa dikerjakan sekali
        // kuis latihan boleh diulang, asalkan mode anti-contek tidak aktif
        $bolehDiulang = $kuis->tipe != 'ujian' && !$kuis->anti_contek;

        if ($sudahDikumpulkan && !$bolehDiulang) {
            $alasan = $kuis->anti_contek ? 'karena Mode Anti-Contek aktif' : 'karena ujian hanya bisa dikerjakan satu kali';

            return redirect()->route('siswa.nilai.index', ['siswa_id' => $siswa->id])
                ->with('success', "Evaluasi '{$kuis->judul}' sudah kamu selesaikan sebelumnya dan tidak dapat diulang {$alasan}.");
        }

        // 6. periksa apakah akses ujian dibuka dan sesuai jadwal
        $statusAkses = $kuis->cekStatusAkses();
        if (!$statusAkses['boleh_akses']) {
            return redirect()->route('siswa.kuis.index')
                ->with('error', $statusAkses['pesan']);
        }

        $soalList = $kuis->soalKuis;

        // kuis tanpa soal tidak bisa dikerjakan
        if ($soalList->isEmpty()) {
            return redirect()->route('siswa.kuis.index')
                ->with('error', "Kuis '{$kuis->judul}' belum memiliki soal. Hubungi guru pengampu.");
        }

        // 7. periksa batas pelanggaran anti-contek
        $jumlahPelanggaran = PelanggaranKuis::where('kuis_id', $kuis->id)
            ->where('siswa_id', $siswa->id)
            ->count();

        $maksPelanggaran = $kuis->maks_pelanggaran ?? 3;
        if ($kuis->anti_contek && $maksPelanggaran > 0 && $jumlahPelanggaran >= $maksPelanggaran) {
            return redirect()->route('siswa.nilai.index', ['siswa_id' => $siswa->id])
                ->with('success', "Akses ujian '{$kuis->judul}' dikunci karena batas pelanggaran ({$maksPelanggaran}x) telah tercapai.");
        }

        // 8. mulai ujian baru, atau lanjutkan ujian yang sedang berjalan
        // kunci perangkat = kode acak yang menandai browser mana yang memegang sesi ini
        $kunci = $kunciBrowser ?: Str::random(40);

        if ($sedangBerjalan) {
            // lanjutkan: waktu mulai dan draf jawaban tidak diubah
            $sesi->last_heartbeat_at = now();
            $sesi->fokus_aktif = true;
            $sesi->ip_address = $request->ip();
            $sesi->kunci_perangkat = $kunci;
            $sesi->save();
        } else {
            // percobaan ulang kuis latihan dimulai dari jawaban sebelumnya
            $jawabanSebelumnya = JawabanKuis::where('kuis_id', $kuis->id)
                ->where('siswa_id', $siswa->id)
                ->pluck('jawaban', 'soal_id')
                ->toArray();

            $sesi = SesiUjian::updateOrCreate(
                ['kuis_id' => $kuis->id, 'siswa_id' => $siswa->id],
                [
                    'status'              => 'sedang_mengerjakan',
                    'mulai_pada'          => now(),
                    'last_heartbeat_at'   => now(),
                    'fokus_aktif'         => true,
                    'force_submit'        => false,
                    'force_submit_alasan' => null,
                    'dihentikan_pada'     => null,
                    'ip_address'          => $request->ip(),
                    'kunci_perangkat'     => $kunci,
                    'jawaban_draf'        => $jawabanSebelumnya,
                ]
            );
        }

        // sisa waktu dihitung dari jam server, bukan dari timer di browser
        $sisaDetik = max(0, $this->hitungSisaDetik($kuis, $sesi));
        $sesi->sisa_detik = $sisaDetik;
        $sesi->save();

        // simpan di session: browser ini sedang ujian sebagai siswa ini, dengan kunci ini
        session(['ujian.' . $kuis->id => [
            'token'    => $tokenDariSession ?: $tokenDariUrl,
            'siswa_id' => $siswa->id,
            'kunci'    => $kunci,
        ]]);

        // Acak urutan soal dan opsi pilihan ganda secara deterministik per siswa jika diaktifkan
        $urutanOpsi = [];
        if ($kuis->acak_soal) {
            $soalList = $soalList->sortBy(function ($s) use ($kuis, $siswa) {
                return hash('crc32b', $kuis->id . '-' . $siswa->id . '-soal-' . $s->id);
            })->values();

            foreach ($soalList as $s) {
                $opts = ['A', 'B', 'C', 'D'];
                usort($opts, function ($a, $b) use ($kuis, $siswa, $s) {
                    $ha = hash('crc32b', $kuis->id . '-' . $siswa->id . '-' . $s->id . '-' . $a);
                    $hb = hash('crc32b', $kuis->id . '-' . $siswa->id . '-' . $s->id . '-' . $b);
                    return strcmp($ha, $hb);
                });
                $urutanOpsi[$s->id] = $opts;
            }
        } else {
            foreach ($soalList as $s) {
                $urutanOpsi[$s->id] = ['A', 'B', 'C', 'D'];
            }
        }

        $wajibFullscreen = ($kuis->tipe === 'ujian' || (bool) $kuis->anti_contek);

        $viewData = [
            'kuis' => $kuis,
            'siswa' => $siswa,
            'soalList' => $soalList,
            'urutanOpsi' => $urutanOpsi,
            'bobotPerSoal' => $kuis->bobotPerSoal(),
            'riwayatJawaban' => $sesi->jawaban_draf ?? [],
            'sisaDetik' => $sisaDetik,
            'jumlahPelanggaran' => $jumlahPelanggaran,
            'wajibFullscreen' => $wajibFullscreen,
        ];

        // halaman ujian tidak boleh disimpan di cache browser karena sisa waktunya selalu berubah
        return response()
            ->view('siswa.kuis.kerjakan', $viewData)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Mencatat pelanggaran anti-contek siswa secara real-time saat ujian
     */
    public function catatPelanggaran(Request $request, $id)
    {
        $kuis = Kuis::findOrFail($id);

        // pastikan yang mengirim adalah browser pemilik sesi ujian
        $sesi = $this->ambilSesiBrowser($request, $kuis);
        if (!$sesi) {
            return $this->responSesiTidakBerlaku();
        }

        $request->validate([
            'jenis'      => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $sedangMengerjakan = $sesi->status == 'sedang_mengerjakan';

        // pelanggaran hanya dicatat selama ujian masih dikerjakan
        if ($sedangMengerjakan) {
            PelanggaranKuis::create([
                'kuis_id'    => $kuis->id,
                'siswa_id'   => $sesi->siswa_id,
                'jenis'      => $request->jenis,
                'keterangan' => $request->keterangan,
                'created_at' => now(),
            ]);
        }

        $total = PelanggaranKuis::where('kuis_id', $kuis->id)
            ->where('siswa_id', $sesi->siswa_id)
            ->count();

        $maks = $kuis->maks_pelanggaran ?? 3;
        $harusSubmit = $sedangMengerjakan && $kuis->anti_contek && $maks > 0 && $total >= $maks;

        if ($sedangMengerjakan) {
            $sesi->last_heartbeat_at = now();
            $sesi->fokus_aktif = false;

            // batas pelanggaran tercapai: catat waktu berhentinya di server
            // sehingga sisa waktu langsung menjadi 0, walaupun browser siswa dimodifikasi
            if ($harusSubmit && !$sesi->dihentikan_pada) {
                $sesi->dihentikan_pada = now();
            }

            $sesi->save();
        }

        return response()->json([
            'success'           => true,
            'total_pelanggaran' => $total,
            'maks_pelanggaran'  => $maks,
            'harus_submit'      => $harusSubmit,
            'sisa_detik'        => max(0, $this->hitungSisaDetik($kuis, $sesi)),
        ]);
    }

    /**
     * Heartbeat setiap 5 detik: live monitoring, simpan draf jawaban,
     * kirim sisa waktu dari server, dan cek perintah Force Submit dari guru pengawas
     */
    public function heartbeat(Request $request, $id)
    {
        $kuis = Kuis::with('soalKuis')->findOrFail($id);

        // pastikan yang mengirim adalah browser pemilik sesi ujian
        $sesi = $this->ambilSesiBrowser($request, $kuis);
        if (!$sesi) {
            return $this->responSesiTidakBerlaku();
        }

        $request->validate([
            'fokus_aktif' => 'nullable|boolean',
            'jawaban'     => 'nullable|array',
        ]);

        $sisaDetik = $this->hitungSisaDetik($kuis, $sesi);
        $drafTersimpan = false;

        if ($sesi->status == 'sedang_mengerjakan') {
            $sesi->last_heartbeat_at = now();
            $sesi->ip_address = $request->ip();
            $sesi->sisa_detik = max(0, $sisaDetik);

            if ($request->has('fokus_aktif')) {
                $sesi->fokus_aktif = $request->boolean('fokus_aktif');
            }

            // draf jawaban hanya diterima sebelum waktu habis
            // jadi jawaban yang diubah setelah waktu habis tidak ikut dinilai
            if ($request->has('jawaban') && $sisaDetik > 0) {
                $sesi->jawaban_draf = $this->rapikanJawaban($kuis, $request->jawaban);
                $drafTersimpan = true;
            }

            $sesi->save();
        }

        $totalPelanggaran = PelanggaranKuis::where('kuis_id', $kuis->id)
            ->where('siswa_id', $sesi->siswa_id)
            ->count();

        $statusAkses = $kuis->cekStatusAkses();

        return response()->json([
            'success'             => true,
            'force_submit'        => (bool) $sesi->force_submit,
            'force_submit_alasan' => $sesi->force_submit_alasan,
            'akses_ditutup'       => !$statusAkses['boleh_akses'],
            'pesan_akses'         => $statusAkses['pesan'],
            'total_pelanggaran'   => $totalPelanggaran,
            'sisa_detik'          => max(0, $sisaDetik),
            'draf_tersimpan'      => $drafTersimpan,
        ]);
    }

    /**
     * Menyimpan jawaban kuis dari siswa
     */
    public function submit(Request $request, $id)
    {
        $kuis = Kuis::with('soalKuis')->findOrFail($id);

        // 1. pastikan yang mengirim adalah browser pemilik sesi ujian
        $sesi = $this->ambilSesiBrowser($request, $kuis);
        if (!$sesi) {
            return $this->responSesiTidakBerlaku();
        }

        $urlNilai = route('siswa.nilai.index', ['siswa_id' => $sesi->siswa_id]);

        // 2. cegah pengumpulan ganda: jawaban yang sudah dikumpulkan tidak bisa ditimpa
        if ($sesi->status != 'sedang_mengerjakan') {
            return response()->json([
                'success' => true,
                'message' => 'Jawaban ujian kamu sudah tersimpan sebelumnya.',
                'redirect_url' => $urlNilai,
            ]);
        }

        // 3. tentukan jawaban yang dinilai
        // toleransi 60 detik setelah waktu habis untuk jeda internet & auto-submit
        // lebih dari itu, yang dinilai adalah draf terakhir sebelum waktu habis
        $terlambat = $this->hitungSisaDetik($kuis, $sesi) < -60;

        if ($terlambat) {
            $jawaban = $sesi->jawaban_draf ?? [];
        } else {
            $jawaban = $this->rapikanJawaban($kuis, $request->jawaban);
        }

        // 4. nilai dan simpan jawaban
        $hasil = $this->simpanJawaban($kuis, $sesi, $jawaban);

        $totalSkorPG = $hasil['skor'];
        $isNilaiDirahasiakan = ($kuis->tipe === 'ujian' && !$kuis->tampilkan_nilai);
        $labelTipe = ($kuis->tipe === 'ujian') ? 'Ujian' : 'Kuis';
        $kkmKuis = $kuis->kkm ?? 75;

        if ($isNilaiDirahasiakan) {
            $pesan = "{$labelTipe} '{$kuis->judul}' berhasil dikumpulkan! Nilai hasil ujian dirahasiakan oleh pengawas/guru dan akan diumumkan secara resmi.";
        } else {
            $pesan = "{$labelTipe} berhasil dikumpulkan! Nilai Pilihan Ganda kamu: {$totalSkorPG}/100 (KKM: {$kkmKuis}).";
        }

        if ($terlambat) {
            $pesan .= ' Pengumpulan melewati batas waktu, jadi yang dinilai adalah jawaban terakhir yang tersimpan sebelum waktu habis.';
        }

        return response()->json([
            'success' => true,
            'message' => $pesan,
            'skor' => $isNilaiDirahasiakan ? null : $totalSkorPG,
            'kkm' => $kkmKuis,
            'is_lulus' => $isNilaiDirahasiakan ? null : ($totalSkorPG >= $kkmKuis),
            'is_dirahasiakan' => $isNilaiDirahasiakan,
            'benar' => $isNilaiDirahasiakan ? null : $hasil['benar'],
            'total_soal' => $kuis->soalKuis->count(),
            'terlambat' => $terlambat,
            'redirect_url' => $urlNilai,
        ]);
    }

    /**
     * Menilai jawaban pilihan ganda, menyimpan semua jawaban, lalu menutup sesi ujian.
     */
    private function simpanJawaban($kuis, $sesi, $jawabanSiswa)
    {
        // bobot tiap soal; soal tanpa bobot mendapat bagian rata dari total 100
        $bobotPerSoal = $kuis->bobotPerSoal();

        $totalSkorPG = 0;
        $jumlahBenar = 0;

        // mulai proses transaksi database
        DB::beginTransaction();
        try {
            foreach ($kuis->soalKuis as $soal) {
                $jawaban = $jawabanSiswa[$soal->id] ?? null;
                $bobotSoal = $bobotPerSoal[$soal->id];
                $skor = null; // soal esai dinilai manual oleh guru

                if ($soal->jenis_soal === 'pilihan_ganda') {
                    if (!empty($jawaban) && strtoupper(trim($jawaban)) === strtoupper(trim($soal->kunci_jawaban))) {
                        $skor = $bobotSoal;
                        $totalSkorPG += $skor;
                        $jumlahBenar++;
                    } else {
                        $skor = 0;
                    }
                }

                JawabanKuis::updateOrCreate(
                    ['kuis_id' => $kuis->id, 'siswa_id' => $sesi->siswa_id, 'soal_id' => $soal->id],
                    ['jawaban' => $jawaban, 'skor' => $skor]
                );
            }

            // tutup sesi ujian
            $sesi->status = $sesi->force_submit ? 'dipaksa_kumpul' : 'selesai';
            $sesi->last_heartbeat_at = now();
            $sesi->sisa_detik = 0;
            $sesi->jawaban_draf = null;
            $sesi->save();

            // simpan / sahkan semua perubahan jika tidak ada error
            DB::commit();
        } catch (\Throwable $th) {
            // batalkan semua perubahan jika ada error
            DB::rollBack();
            throw $th;
        }

        return ['skor' => $totalSkorPG, 'benar' => $jumlahBenar];
    }

    /**
     * Menghitung sisa waktu ujian (dalam detik) menurut jam server.
     * Batas waktunya diambil dari yang paling cepat di antara:
     * waktu mulai + durasi, jadwal selesai kuis, atau saat ujian dihentikan.
     * Hasilnya bisa minus jika batas waktu sudah lewat.
     */
    private function hitungSisaDetik($kuis, $sesi)
    {
        $batasWaktu = $sesi->mulai_pada->copy()->addMinutes($kuis->durasi_menit ?? 30);

        if ($kuis->waktu_selesai && $kuis->waktu_selesai->lt($batasWaktu)) {
            $batasWaktu = $kuis->waktu_selesai;
        }

        if ($sesi->dihentikan_pada && $sesi->dihentikan_pada->lt($batasWaktu)) {
            $batasWaktu = $sesi->dihentikan_pada;
        }

        return $batasWaktu->timestamp - now()->timestamp;
    }

    /**
     * Mengambil sesi ujian milik browser ini.
     * Hasilnya null jika browser ini belum membuka halaman ujian,
     * mengirim id siswa lain, atau sesinya sudah dipakai perangkat lain.
     */
    private function ambilSesiBrowser(Request $request, $kuis)
    {
        $dataSession = session('ujian.' . $kuis->id, []);

        if (empty($dataSession['siswa_id']) || empty($dataSession['kunci'])) {
            return null;
        }

        // siswa_id yang dikirim browser harus sama dengan yang tersimpan di session
        if ($request->filled('siswa_id') && $request->siswa_id != $dataSession['siswa_id']) {
            return null;
        }

        $sesi = SesiUjian::where('kuis_id', $kuis->id)
            ->where('siswa_id', $dataSession['siswa_id'])
            ->first();

        // kunci perangkat di database harus sama dengan kunci di session browser ini
        if (!$sesi || $sesi->kunci_perangkat !== $dataSession['kunci']) {
            return null;
        }

        return $sesi;
    }

    /**
     * Respon untuk browser yang sesi ujiannya tidak berlaku lagi.
     */
    private function responSesiTidakBerlaku()
    {
        return response()->json([
            'success'          => false,
            'sesi_tidak_valid' => true,
            'message'          => 'Sesi ujian di browser ini tidak berlaku lagi (mungkin sedang dibuka di perangkat lain). Masuk ulang lewat token ujian.',
            'redirect_url'     => route('siswa.kuis.index'),
        ], 409);
    }

    /**
     * Hanya ambil jawaban untuk soal yang memang ada di kuis ini.
     */
    private function rapikanJawaban($kuis, $jawabanDariBrowser)
    {
        $hasil = [];

        if (!is_array($jawabanDariBrowser)) {
            return $hasil;
        }

        foreach ($kuis->soalKuis as $soal) {
            $jawaban = $jawabanDariBrowser[$soal->id] ?? null;

            if (is_string($jawaban)) {
                // batasi panjang jawaban esai agar database tidak dibanjiri teks
                $hasil[$soal->id] = mb_substr($jawaban, 0, 20000);
            }
        }

        return $hasil;
    }
}
