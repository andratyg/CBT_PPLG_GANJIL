<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JawabanKuis;
use App\Models\Kuis;
use App\Models\PelanggaranKuis;
use App\Models\Rombel;
use App\Models\SesiUjian;
use App\Models\Siswa;
use App\Models\SoalKuis;
use App\Services\Kuis\AnalisisButirSoal;
use App\Services\Kuis\TemplateSoalExcel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class KuisAdminController extends Controller
{
    public function index(Request $request)
    {
        $selectedRombel = $request->query('rombel', '');
        $selectedKategori = $request->query('kategori', '');
        $search = $request->query('q', '');
        $selectedKuisId = $request->query('kuis_id', null);

        $kuisQuery = Kuis::with('soalKuis')->orderBy('id', 'desc');

        if (!empty($search)) {
            $kuisQuery->where('judul', 'like', "%{$search}%");
        }

        if (!empty($selectedRombel)) {
            $kuisQuery->where('rombel', $selectedRombel);
        }

        $daftarKuis = $kuisQuery->get();

        // Rombel list
        $rombelsDb = Rombel::orderBy('nama')->pluck('nama');
        $siswaRombel = Siswa::whereNotNull('rombel')->where('rombel', '!=', '')->distinct()->pluck('rombel');
        $daftarRombel = $rombelsDb->merge($siswaRombel)->filter()->unique()->values();
        if ($daftarRombel->isEmpty()) {
            $daftarRombel = collect(['XI PPLG 1', 'XI PPLG 2', 'XI BAHASA 1']);
        }

        $analisisSoal = null;

        // Tentukan kuis yang sedang aktif / diklik
        $selectedKuis = null;
        if ($selectedKuisId) {
            $selectedKuis = $daftarKuis->firstWhere('id', $selectedKuisId);
        }
        if (!$selectedKuis && $daftarKuis->isNotEmpty()) {
            $selectedKuis = $daftarKuis->first();
        }

        // Ambil data siswa & hasil pengerjaan untuk kuis yang dipilih
        $rekapPeserta = collect();
        $statistikKuis = [
            'total_siswa' => 0,
            'sudah_mengerjakan' => 0,
            'belum_mengerjakan' => 0,
            'rata_rata' => 0,
            'tertinggi' => 0,
            'terendah' => 0,
            'lulus_kkm' => 0,
            'kkm' => 75,
        ];

        if ($selectedKuis) {
            $selectedKuis->load('soalKuis');
            $kkmAktif = $selectedKuis->kkm ?? 75;
            $statistikKuis['kkm'] = $kkmAktif;
            
            // Ambil daftar siswa target rombel kuis
            $siswaQuery = Siswa::query();
            if (!empty($selectedKuis->rombel)) {
                $siswaQuery->where('rombel', $selectedKuis->rombel);
            }
            $siswaList = $siswaQuery->orderBy('nama')->get();
            if ($siswaList->isEmpty()) {
                $siswaList = Siswa::orderBy('nama')->get();
            }

            // Ambil seluruh jawaban untuk kuis ini
            $jawabanKuisGroup = JawabanKuis::where('kuis_id', $selectedKuis->id)
                ->get()
                ->groupBy('siswa_id');

            // Ambil seluruh log pelanggaran anti-contek untuk kuis ini
            $pelanggaranGroup = PelanggaranKuis::where('kuis_id', $selectedKuis->id)
                ->orderByDesc('created_at')
                ->get()
                ->groupBy('siswa_id');

            $daftarNilai = [];
            $totalSoal = $selectedKuis->soalKuis->count();
            $soalPgList = $selectedKuis->soalKuis->where('jenis_soal', 'pilihan_ganda');
            $soalEsaiList = $selectedKuis->soalKuis->where('jenis_soal', 'esai');

            foreach ($siswaList as $siswa) {
                $jawabanSiswa = $jawabanKuisGroup->get($siswa->id);
                $pelanggaranSiswa = $pelanggaranGroup->get($siswa->id);
                $sudah = ($jawabanSiswa && $jawabanSiswa->isNotEmpty());
                $totalSkor = null;
                $pgBenar = 0;
                $pgSalah = 0;
                $esaiPerluNilai = 0;

                if ($sudah) {
                    $totalSkor = $jawabanSiswa->sum('skor');
                    $daftarNilai[] = $totalSkor;

                    // Hitung benar / salah PG
                    foreach ($soalPgList as $spg) {
                        $jwb = $jawabanSiswa->firstWhere('soal_id', $spg->id);
                        if ($jwb) {
                            if ($jwb->skor > 0) {
                                $pgBenar++;
                            } else {
                                $pgSalah++;
                            }
                        } else {
                            $pgSalah++;
                        }
                    }

                    // Cek esai yang belum dinilai
                    foreach ($soalEsaiList as $sesai) {
                        $jwb = $jawabanSiswa->firstWhere('soal_id', $sesai->id);
                        if ($jwb && $jwb->skor === null) {
                            $esaiPerluNilai++;
                        }
                    }
                }

                $rekapPeserta->push([
                    'siswa' => $siswa,
                    'sudah_mengerjakan' => $sudah,
                    'total_skor' => $totalSkor,
                    'pg_benar' => $pgBenar,
                    'pg_salah' => $pgSalah,
                    'esai_perlu_nilai' => $esaiPerluNilai,
                    'total_soal' => $totalSoal,
                    'is_lulus' => ($totalSkor !== null) ? ($totalSkor >= $kkmAktif) : null,
                    'jumlah_pelanggaran' => $pelanggaranSiswa ? $pelanggaranSiswa->count() : 0,
                ]);
            }

            $statistikKuis['total_siswa'] = $siswaList->count();
            $statistikKuis['sudah_mengerjakan'] = count($daftarNilai);
            $statistikKuis['belum_mengerjakan'] = $siswaList->count() - count($daftarNilai);
            $statistikKuis['rata_rata'] = count($daftarNilai) > 0 ? round(array_sum($daftarNilai) / count($daftarNilai), 1) : 0;
            $statistikKuis['tertinggi'] = count($daftarNilai) > 0 ? max($daftarNilai) : 0;
            $statistikKuis['terendah'] = count($daftarNilai) > 0 ? min($daftarNilai) : 0;
            $statistikKuis['lulus_kkm'] = collect($daftarNilai)->filter(fn($n) => $n >= $kkmAktif)->count();
            $statistikKuis['total_pelanggaran'] = $pelanggaranGroup->flatten()->count();

            $analisisSoal = (new AnalisisButirSoal())->hitung($selectedKuis->soalKuis, $jawabanKuisGroup->flatten(1));
        }

        return view('admin.kuis.index', [
            'daftarKuis'       => $daftarKuis,
            'selectedKuis'     => $selectedKuis,
            'rekapPeserta'     => $rekapPeserta,
            'statistikKuis'    => $statistikKuis,
            'analisisSoal'     => $analisisSoal,
            'daftarRombel'     => $daftarRombel,
            'selectedRombel'   => $selectedRombel,
            'selectedKategori' => $selectedKategori,
            'search'           => $search,
        ]);
    }

    /**
     * Unduh template Excel untuk menulis soal di luar aplikasi.
     */
    public function templateSoal(TemplateSoalExcel $template)
    {
        $writer = IOFactory::createWriter($template->buat(), 'Xlsx');

        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            'template-soal-kuis.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /**
     * Membaca berkas soal dan mengembalikannya sebagai JSON. Soal belum disimpan:
     * modal Buat/Edit Kuis menampilkannya dulu agar guru bisa memeriksa sebelum menyimpan.
     */
    public function imporSoal(Request $request, TemplateSoalExcel $template)
    {
        $request->validate([
            'berkas' => 'required|file|max:2048|mimes:xlsx,xls,csv,ods',
        ], [
            'berkas.required' => 'Pilih berkas Excel berisi soal.',
            'berkas.max'      => 'Ukuran berkas maksimal 2 MB.',
            'berkas.mimes'    => 'Format berkas harus .xlsx, .xls, .ods, atau .csv.',
        ]);

        try {
            $hasil = $template->baca($request->file('berkas')->getRealPath());
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Berkas tidak bisa dibaca. Pastikan berkas dibuat dari template soal dan tidak rusak.',
                'galat'   => [],
            ], 422);
        }

        if ($hasil['galat'] !== []) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada soal yang diimpor. Perbaiki baris berikut lalu impor ulang:',
                'galat'   => $hasil['galat'],
            ], 422);
        }

        $soal = $hasil['soal'];

        return response()->json([
            'success'       => true,
            'soal'          => $soal,
            'semua_berbobot' => collect($soal)->every(fn ($s) => $s['bobot'] !== null),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:200',
            'tipe'            => 'nullable|string|in:kuis,ujian',
            'tampilkan_nilai' => 'nullable',
            'rombel'          => 'nullable|string|max:100',
            'durasi_menit'    => 'required|integer|min:1|max:300',
            'kkm'             => 'nullable|integer|min:0|max:100',
            'anti_contek'     => 'nullable',
            'maks_pelanggaran'=> 'nullable|integer|min:0|max:20',
            'acak_soal'       => 'nullable',
            'waktu_mulai'     => 'nullable|date',
            'waktu_selesai'   => 'nullable|date|after:waktu_mulai',
            'is_dibuka'       => 'nullable',
            'token'           => 'nullable|string|max:50',
            'mode_bobot'      => 'nullable|string|in:otomatis,manual',
            'soal'            => 'nullable|array',
        ], [
            'judul.required'        => 'Judul kuis / evaluasi wajib diisi.',
            'durasi_menit.required' => 'Durasi pengerjaan kuis wajib ditentukan.',
            'durasi_menit.min'      => 'Durasi kuis minimal 1 menit.',
            'kkm.integer'           => 'Nilai KKM harus berupa angka bulat.',
            'kkm.min'               => 'Nilai KKM minimal 0.',
            'kkm.max'               => 'Nilai KKM maksimal 100.',
            'maks_pelanggaran.min'  => 'Batas pelanggaran minimal 0.',
            'maks_pelanggaran.max'  => 'Batas pelanggaran maksimal 20.',
            'waktu_selesai.after'   => 'Waktu selesai harus lebih lambat dari waktu mulai.',
        ]);

        $token = !empty($validated['token']) 
            ? strtoupper(trim($validated['token'])) 
            : 'ID-' . rand(1000, 9999) . '-' . strtoupper(Str::random(2));

        $tipe = $request->input('tipe', 'kuis');
        // Jika ujian, baca checkbox/toggle apakah nilai ingin ditampilkan atau disembunyikan
        $tampilkanNilai = ($tipe === 'ujian')
            ? $request->boolean('tampilkan_nilai', false)
            : true;
        $kkm = isset($validated['kkm']) ? (int) $validated['kkm'] : 75;
        $antiContek = $request->has('anti_contek')
            ? $request->boolean('anti_contek')
            : ($tipe === 'ujian');
        $maksPelanggaran = isset($validated['maks_pelanggaran']) ? (int) $validated['maks_pelanggaran'] : 3;
        $acakSoal = $request->has('acak_soal')
            ? $request->boolean('acak_soal')
            : false;
        $waktuMulai = !empty($validated['waktu_mulai']) ? Carbon::parse($validated['waktu_mulai']) : Carbon::now();
        $waktuSelesai = !empty($validated['waktu_selesai']) ? Carbon::parse($validated['waktu_selesai']) : null;
        $isDibuka = $request->has('is_dibuka') ? $request->boolean('is_dibuka') : true;

        $kuis = Kuis::create([
            'judul'            => $validated['judul'],
            'tipe'             => $tipe,
            'rombel'           => $validated['rombel'] ?? null,
            'token'            => $token,
            'durasi_menit'     => $validated['durasi_menit'],
            'kkm'              => $kkm,
            'tampilkan_nilai'  => $tampilkanNilai,
            'anti_contek'      => $antiContek,
            'maks_pelanggaran' => $maksPelanggaran,
            'acak_soal'        => $acakSoal,
            'waktu_mulai'      => $waktuMulai,
            'waktu_selesai'    => $waktuSelesai,
            'is_dibuka'        => $isDibuka,
        ]);

        $modeBobot = $request->input('mode_bobot', 'otomatis');
        $soalInput = $request->input('soal', []);

        // Simpan soal jika ada
        if (!empty($soalInput) && is_array($soalInput)) {
            $soalValid = collect($soalInput)->filter(fn($item) => !empty($item['pertanyaan']))->values();

            // bobot otomatis: total 100 dibagi rata, sisanya +1 ke soal pertama (misal 6 soal = 17,17,17,17,16,16)
            $bobotOtomatis = SoalKuis::bagiBobotRata($soalValid->count());

            foreach ($soalValid as $urutan => $item) {
                $bobot = ($modeBobot === 'manual' && isset($item['bobot']) && is_numeric($item['bobot']))
                    ? (int) $item['bobot']
                    : $bobotOtomatis[$urutan];

                SoalKuis::create([
                    'kuis_id'       => $kuis->id,
                    'jenis_soal'    => $item['jenis_soal'] ?? 'pilihan_ganda',
                    'pertanyaan'    => $item['pertanyaan'],
                    'pilihan_a'     => $item['pilihan_a'] ?? null,
                    'pilihan_b'     => $item['pilihan_b'] ?? null,
                    'pilihan_c'     => $item['pilihan_c'] ?? null,
                    'pilihan_d'     => $item['pilihan_d'] ?? null,
                    'kunci_jawaban' => $item['kunci_jawaban'] ?? null,
                    'bobot'         => $bobot,
                ]);
            }
        }

        $labelTipe = ($tipe === 'ujian') ? 'Ujian' : 'Kuis';
        return redirect()->route('admin.kuis', ['kuis_id' => $kuis->id])
            ->with('success', "{$labelTipe} '{$kuis->judul}' berhasil dibuat dengan Token: {$kuis->token}");
    }

    /**
     * Mengambil detail kuis dan seluruh butir soal untuk diedit oleh guru
     */
    public function editData(int $id)
    {
        $kuis = Kuis::with('soalKuis')->findOrFail($id);

        return response()->json([
            'success' => true,
            'kuis'    => [
                'id'           => $kuis->id,
                'judul'        => $kuis->judul,
                'tipe'         => $kuis->tipe,
                'rombel'       => $kuis->rombel,
                'token'        => $kuis->token,
                'durasi_menit' => $kuis->durasi_menit,
                'kkm'          => $kuis->kkm ?? 75,
                'soal'         => $kuis->soalKuis->map(function ($s) {
                    return [
                        'id'            => $s->id,
                        'jenis_soal'    => $s->jenis_soal,
                        'pertanyaan'    => $s->pertanyaan,
                        'pilihan_a'     => $s->pilihan_a,
                        'pilihan_b'     => $s->pilihan_b,
                        'pilihan_c'     => $s->pilihan_c,
                        'pilihan_d'     => $s->pilihan_d,
                        'kunci_jawaban' => $s->kunci_jawaban,
                        'bobot'         => $s->bobot,
                    ];
                }),
            ],
        ]);
    }

    /**
     * Memperbarui judul, durasi, rombel, tipe, KKM, dan butir soal kuis
     */
    public function update(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);

        $validated = $request->validate([
            'judul'        => 'required|string|max:200',
            'tipe'         => 'nullable|string|in:kuis,ujian',
            'rombel'       => 'nullable|string|max:100',
            'durasi_menit' => 'required|integer|min:1|max:300',
            'kkm'          => 'nullable|integer|min:0|max:100',
            'mode_bobot'   => 'nullable|string|in:otomatis,manual',
            'soal'         => 'nullable|array',
        ], [
            'judul.required'        => 'Judul kuis / evaluasi wajib diisi.',
            'durasi_menit.required' => 'Durasi pengerjaan kuis wajib ditentukan.',
            'durasi_menit.min'      => 'Durasi kuis minimal 1 menit.',
            'durasi_menit.max'      => 'Durasi kuis maksimal 300 menit.',
            'kkm.integer'           => 'Nilai KKM harus berupa angka bulat.',
            'kkm.min'               => 'Nilai KKM minimal 0.',
            'kkm.max'               => 'Nilai KKM maksimal 100.',
        ]);

        $kuis->judul = $validated['judul'];
        if ($request->filled('tipe')) {
            $kuis->tipe = $validated['tipe'];
        }
        $kuis->rombel = $validated['rombel'] ?? null;
        $kuis->durasi_menit = (int) $validated['durasi_menit'];
        if (isset($validated['kkm'])) {
            $kuis->kkm = (int) $validated['kkm'];
        }
        $kuis->save();

        // Sinkronisasi butir soal
        $modeBobot = $request->input('mode_bobot', 'otomatis');
        $soalInput = $request->input('soal', []);

        $existingSoalIds = $kuis->soalKuis()->pluck('id')->toArray();
        $submittedSoalIds = [];

        if (!empty($soalInput) && is_array($soalInput)) {
            $validSoalItems = collect($soalInput)->filter(fn($item) => !empty($item['pertanyaan']))->values();

            // bobot otomatis: total 100 dibagi rata, sisanya +1 ke soal pertama (misal 6 soal = 17,17,17,17,16,16)
            $bobotOtomatis = SoalKuis::bagiBobotRata($validSoalItems->count());

            foreach ($validSoalItems as $urutan => $item) {
                $bobot = ($modeBobot === 'manual' && isset($item['bobot']) && is_numeric($item['bobot']))
                    ? (int) $item['bobot']
                    : $bobotOtomatis[$urutan];

                $soalPayload = [
                    'kuis_id'       => $kuis->id,
                    'jenis_soal'    => $item['jenis_soal'] ?? 'pilihan_ganda',
                    'pertanyaan'    => $item['pertanyaan'],
                    'pilihan_a'     => $item['pilihan_a'] ?? null,
                    'pilihan_b'     => $item['pilihan_b'] ?? null,
                    'pilihan_c'     => $item['pilihan_c'] ?? null,
                    'pilihan_d'     => $item['pilihan_d'] ?? null,
                    'kunci_jawaban' => $item['kunci_jawaban'] ?? null,
                    'bobot'         => $bobot,
                ];

                if (!empty($item['id']) && in_array((int)$item['id'], $existingSoalIds)) {
                    $soal = SoalKuis::find($item['id']);
                    if ($soal) {
                        $soal->update($soalPayload);
                        $submittedSoalIds[] = (int) $item['id'];
                    }
                } else {
                    $newSoal = SoalKuis::create($soalPayload);
                    $submittedSoalIds[] = $newSoal->id;
                }
            }
        }

        // Hapus butir soal yang dihilangkan oleh guru
        $toDelete = array_diff($existingSoalIds, $submittedSoalIds);
        if (!empty($toDelete)) {
            JawabanKuis::whereIn('soal_id', $toDelete)->delete();
            SoalKuis::whereIn('id', $toDelete)->delete();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Kuis '{$kuis->judul}' beserta butir soalnya berhasil diperbarui!",
                'kuis_id' => $kuis->id,
            ]);
        }

        return redirect()->route('admin.kuis', ['kuis_id' => $kuis->id])
            ->with('success', "Kuis '{$kuis->judul}' beserta butir soalnya berhasil diperbarui!");
    }

    /**
     * Mengubah visibilitas nilai ujian ke siswa (Rilis / Sembunyikan Nilai)
     */
    public function toggleTampilkanNilai(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);
        $kuis->tampilkan_nilai = !$kuis->tampilkan_nilai;
        $kuis->save();

        $statusStr = $kuis->tampilkan_nilai ? 'sekarang ditampilkan ke siswa.' : 'sekarang disembunyikan dari siswa.';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'tampilkan_nilai' => $kuis->tampilkan_nilai,
                'message' => "Nilai {$kuis->judul} {$statusStr}",
            ]);
        }

        return redirect()->back()->with('success', "Nilai {$kuis->judul} {$statusStr}");
    }

    /**
     * Mengaktifkan / menonaktifkan Mode Anti-Contek pada kuis/ujian
     */
    public function toggleAntiContek(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);
        $kuis->anti_contek = !$kuis->anti_contek;
        if ($request->filled('maks_pelanggaran')) {
            $kuis->maks_pelanggaran = max(0, min(20, (int) $request->input('maks_pelanggaran')));
        }
        $kuis->save();

        $statusStr = $kuis->anti_contek ? 'diaktifkan.' : 'dinonaktifkan.';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'     => true,
                'anti_contek' => (bool) $kuis->anti_contek,
                'message'     => "Mode Anti-Contek untuk '{$kuis->judul}' {$statusStr}",
            ]);
        }

        return redirect()->back()->with('success', "Mode Anti-Contek untuk '{$kuis->judul}' {$statusStr}");
    }

    /**
     * Memperbarui pengaturan keamanan ujian (Anti-Contek, Batas Pelanggaran, Acak Soal)
     */
    public function updateAntiContek(Request $request, int $id)
    {
        $request->validate([
            'anti_contek'      => 'nullable',
            'maks_pelanggaran' => 'nullable|integer|min:0|max:20',
            'acak_soal'        => 'nullable',
        ], [
            'maks_pelanggaran.integer' => 'Batas pelanggaran harus berupa angka bulat.',
            'maks_pelanggaran.min'     => 'Batas pelanggaran minimal 0.',
            'maks_pelanggaran.max'     => 'Batas pelanggaran maksimal 20.',
        ]);

        $kuis = Kuis::findOrFail($id);
        $kuis->anti_contek = $request->boolean('anti_contek', false);
        if ($request->filled('maks_pelanggaran') || $request->input('maks_pelanggaran') === '0' || $request->input('maks_pelanggaran') === 0) {
            $kuis->maks_pelanggaran = max(0, min(20, (int) $request->input('maks_pelanggaran')));
        }
        $kuis->acak_soal = $request->boolean('acak_soal', false);
        $kuis->save();

        $statusStr = $kuis->anti_contek
            ? 'Aktif' . ($kuis->maks_pelanggaran > 0 ? " (Maks {$kuis->maks_pelanggaran}x pelanggaran)" : ' (Log saja)')
            : 'Nonaktif';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'          => true,
                'anti_contek'      => (bool) $kuis->anti_contek,
                'maks_pelanggaran' => (int) $kuis->maks_pelanggaran,
                'acak_soal'        => (bool) $kuis->acak_soal,
                'message'          => "Pengaturan Anti-Contek '{$kuis->judul}' diperbarui: {$statusStr}.",
            ]);
        }

        return redirect()->back()->with('success', "Pengaturan Anti-Contek '{$kuis->judul}' diperbarui: {$statusStr}.");
    }

    /**
     * Membuka atau menutup akses token kuis / ujian secara langsung
     */
    public function toggleAkses(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);
        $kuis->is_dibuka = !($kuis->is_dibuka !== false);
        $kuis->save();

        $statusStr = $kuis->is_dibuka ? 'dibuka untuk siswa.' : 'ditutup oleh guru pengawas.';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'   => true,
                'is_dibuka' => (bool) $kuis->is_dibuka,
                'message'   => "Akses '{$kuis->judul}' {$statusStr}",
            ]);
        }

        return redirect()->back()->with('success', "Akses '{$kuis->judul}' {$statusStr}");
    }

    /**
     * Memperbarui jadwal mulai, batas akhir akses, dan status buka/tutup ujian
     */
    public function updateJadwal(Request $request, int $id)
    {
        $validated = $request->validate([
            'waktu_mulai'   => 'nullable|date',
            'waktu_selesai' => 'nullable|date',
            'is_dibuka'     => 'nullable',
        ]);

        $waktuMulai = !empty($validated['waktu_mulai']) ? Carbon::parse($validated['waktu_mulai']) : null;
        $waktuSelesai = !empty($validated['waktu_selesai']) ? Carbon::parse($validated['waktu_selesai']) : null;

        if ($waktuMulai && $waktuSelesai && $waktuSelesai->lte($waktuMulai)) {
            return redirect()->back()->withErrors(['waktu_selesai' => 'Batas akhir ujian harus lebih lambat dari jadwal mulai.']);
        }

        $kuis = Kuis::findOrFail($id);
        $kuis->waktu_mulai = $waktuMulai;
        $kuis->waktu_selesai = $waktuSelesai;
        if ($request->has('is_dibuka')) {
            $kuis->is_dibuka = $request->boolean('is_dibuka');
        }
        $kuis->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Jadwal akses '{$kuis->judul}' berhasil diperbarui.",
            ]);
        }

        return redirect()->back()->with('success', "Jadwal akses '{$kuis->judul}' berhasil diperbarui.");
    }

    /**
     * API Live Monitoring Pengawas untuk memantau peserta yang sedang aktif, status fokus, dan pelanggaran real-time
     */
    public function liveMonitor(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);

        $siswaQuery = Siswa::query();
        if (!empty($kuis->rombel)) {
            $siswaQuery->where('rombel', $kuis->rombel);
        }
        $siswaList = $siswaQuery->orderBy('nama')->get();
        if ($siswaList->isEmpty()) {
            $siswaList = Siswa::orderBy('nama')->get();
        }

        $sesiMap = SesiUjian::where('kuis_id', $kuis->id)->get()->keyBy('siswa_id');
        $jawabanSiswaIds = JawabanKuis::where('kuis_id', $kuis->id)->distinct()->pluck('siswa_id')->flip();
        $pelanggaranAll = PelanggaranKuis::where('kuis_id', $kuis->id)->orderByDesc('id')->get();
        $pelanggaranGroup = $pelanggaranAll->groupBy('siswa_id');
        $latestViolationId = $pelanggaranAll->first()?->id ?? 0;

        $onlineCount = 0;
        $selesaiCount = 0;
        $warningCount = 0;
        $peserta = [];

        foreach ($siswaList as $s) {
            $sesi = $sesiMap->get($s->id);
            $sudahKumpul = $jawabanSiswaIds->has($s->id);
            $pelList = $pelanggaranGroup->get($s->id);
            $jmlPel = $pelList ? $pelList->count() : 0;
            $lastPel = $pelList ? $pelList->first() : null;

            $statusSesi = 'belum_mulai';
            $lastSeenAgo = '-';
            $sisaDetik = null;
            $fokusAktif = true;

            if ($sudahKumpul) {
                $statusSesi = ($sesi && $sesi->status === 'dipaksa_kumpul') ? 'dipaksa_kumpul' : 'selesai';
                $selesaiCount++;
            } elseif ($sesi) {
                $sisaDetik = $sesi->sisa_detik;
                $fokusAktif = (bool) $sesi->fokus_aktif;
                if ($sesi->last_heartbeat_at) {
                    $diffSec = (int) $sesi->last_heartbeat_at->diffInSeconds(now());
                    $lastSeenAgo = $diffSec <= 5 ? 'Baru saja' : ($diffSec < 60 ? "{$diffSec} dtk lalu" : floor($diffSec / 60) . ' mnt lalu');
                }
                if ($sesi->force_submit || $sesi->status === 'dipaksa_kumpul') {
                    $statusSesi = 'dipaksa_kumpul';
                } elseif ($sesi->last_heartbeat_at && $sesi->last_heartbeat_at->diffInSeconds(now()) <= 20) {
                    $statusSesi = 'online';
                    $onlineCount++;
                } else {
                    $statusSesi = 'offline';
                }
            }

            if ($jmlPel > 0 || ($statusSesi === 'online' && !$fokusAktif)) {
                $warningCount++;
            }

            $peserta[] = [
                'siswa_id'             => $s->id,
                'nama'                 => $s->nama,
                'nis'                  => $s->nis ?? '-',
                'rombel'               => $s->rombel ?? '-',
                'status_sesi'          => $statusSesi,
                'sisa_detik'           => $sisaDetik,
                'fokus_aktif'          => $fokusAktif,
                'last_seen_ago'        => $lastSeenAgo,
                'jumlah_pelanggaran'   => $jmlPel,
                'pelanggaran_terakhir' => $lastPel ? [
                    'jenis' => $lastPel->jenis,
                    'waktu' => $lastPel->created_at ? $lastPel->created_at->format('H:i:s') : '-',
                ] : null,
            ];
        }

        // Urutkan agar siswa yang online atau bermasalah tampil paling atas
        usort($peserta, function ($a, $b) {
            $prio = ['online' => 0, 'offline' => 1, 'dipaksa_kumpul' => 2, 'selesai' => 3, 'belum_mulai' => 4];
            $pa = $prio[$a['status_sesi']] ?? 9;
            $pb = $prio[$b['status_sesi']] ?? 9;
            if ($pa !== $pb) return $pa <=> $pb;
            if ($b['jumlah_pelanggaran'] !== $a['jumlah_pelanggaran']) {
                return $b['jumlah_pelanggaran'] <=> $a['jumlah_pelanggaran'];
            }
            return strcmp($a['nama'], $b['nama']);
        });

        return response()->json([
            'success'             => true,
            'online_count'        => $onlineCount,
            'selesai_count'       => $selesaiCount,
            'warning_count'       => $warningCount,
            'total_pelanggaran'   => $pelanggaranAll->count(),
            'latest_violation_id' => $latestViolationId,
            'maks_pelanggaran'    => $kuis->maks_pelanggaran ?? 3,
            'status_akses'        => $kuis->cekStatusAkses(),
            'server_time'         => now()->format('H:i:s'),
            'peserta'             => $peserta,
        ]);
    }

    /**
     * Memaksa siswa mengumpulkan ujian secara langsung dari Dashboard Pengawas
     */
    public function forceSubmitSiswa(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'alasan'   => 'nullable|string|max:255',
        ]);

        $siswa = Siswa::findOrFail((int) $validated['siswa_id']);
        $alasan = trim($validated['alasan'] ?? '') ?: 'Ujian dihentikan paksa oleh guru pengawas.';

        // ambil sesi siswa, atau buat baru jika siswa belum mulai
        $sesi = SesiUjian::firstOrNew(['kuis_id' => $kuis->id, 'siswa_id' => $siswa->id]);
        $sesi->force_submit = true;
        $sesi->force_submit_alasan = $alasan;

        // catat waktu berhenti di server, sehingga sisa waktu siswa langsung 0
        // walaupun browser siswa tidak merespons perintah ini.
        // status berubah jadi 'dipaksa_kumpul' nanti, saat jawabannya benar-benar terkumpul.
        if (!$sesi->dihentikan_pada) {
            $sesi->dihentikan_pada = now();
        }
        $sesi->save();

        PelanggaranKuis::create([
            'kuis_id'    => $kuis->id,
            'siswa_id'   => $siswa->id,
            'jenis'      => 'dipaksa_kumpul_guru',
            'keterangan' => $alasan,
            'created_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Perintah paksa kumpulkan untuk {$siswa->nama} telah dikirim.",
        ]);
    }

    /**
     * Mereset log pelanggaran dan membuka kembali kunci sesi siswa tertentu
     */
    public function resetPelanggaran(Request $request, int $id)
    {
        $kuis = Kuis::findOrFail($id);
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
        ]);

        $siswa = Siswa::findOrFail((int) $validated['siswa_id']);

        PelanggaranKuis::where('kuis_id', $kuis->id)
            ->where('siswa_id', $siswa->id)
            ->delete();

        $sudahKumpul = JawabanKuis::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->exists();
        SesiUjian::where('kuis_id', $kuis->id)
            ->where('siswa_id', $siswa->id)
            ->update([
                'force_submit'        => false,
                'force_submit_alasan' => null,
                'dihentikan_pada'     => null,
                'status'              => $sudahKumpul ? 'selesai' : 'sedang_mengerjakan',
            ]);

        return response()->json([
            'success' => true,
            'message' => "Log pelanggaran {$siswa->nama} berhasil direset.",
        ]);
    }

    /**
     * Mengubah token kuis / ujian (baik kustom manual maupun acak baru)
     */
    public function updateToken(Request $request, int $id)
    {
        $request->validate([
            'token' => 'required|string|max:20',
        ], [
            'token.required' => 'Token ujian tidak boleh kosong.',
            'token.max'      => 'Token maksimal 20 karakter.',
        ]);

        $kuis = Kuis::findOrFail($id);
        $newToken = strtoupper(trim(str_replace(' ', '-', $request->input('token'))));
        $kuis->token = $newToken;
        $kuis->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'token'   => $newToken,
                'message' => "Token kuis '{$kuis->judul}' berhasil diubah menjadi: {$newToken}",
            ]);
        }

        return redirect()->back()->with('success', "Token '{$kuis->judul}' berhasil diperbarui menjadi: {$newToken}");
    }

    /**
     * Mengubah nilai KKM kuis / ujian
     */
    public function updateKkm(Request $request, int $id)
    {
        $request->validate([
            'kkm' => 'required|integer|min:0|max:100',
        ], [
            'kkm.required' => 'Nilai KKM wajib diisi.',
            'kkm.integer'  => 'Nilai KKM harus berupa angka bulat.',
            'kkm.min'      => 'Nilai KKM minimal 0.',
            'kkm.max'      => 'Nilai KKM maksimal 100.',
        ]);

        $kuis = Kuis::findOrFail($id);
        $newKkm = (int) $request->input('kkm');
        $kuis->kkm = $newKkm;
        $kuis->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'kkm'     => $newKkm,
                'message' => "KKM '{$kuis->judul}' berhasil diperbarui menjadi {$newKkm}.",
            ]);
        }

        return redirect()->back()->with('success', "KKM '{$kuis->judul}' berhasil diperbarui menjadi {$newKkm}.");
    }

    /**
     * Mengambil detail pengerjaan soal siswa per butir (untuk modal inspeksi kesalahan & nilai esai)
     */
    public function detailSiswa(Request $request)
    {
        $kuisId = $request->query('kuis_id');
        $siswaId = $request->query('siswa_id');

        $kuis = Kuis::with('soalKuis')->findOrFail($kuisId);
        $siswa = Siswa::findOrFail($siswaId);

        $jawabanList = JawabanKuis::where('kuis_id', $kuisId)
            ->where('siswa_id', $siswaId)
            ->get()
            ->keyBy('soal_id');

        $totalSkor = 0;
        $butirSoal = [];
        $bobotPerSoal = $kuis->bobotPerSoal();

        foreach ($kuis->soalKuis as $idx => $s) {
            $jwb = $jawabanList->get($s->id);
            $jawabanSiswa = $jwb ? $jwb->jawaban : null;
            $skor = $jwb ? $jwb->skor : null;

            $bobotSoal = $bobotPerSoal[$s->id];
            
            $isBenar = null;
            if ($s->jenis_soal === 'pilihan_ganda') {
                $isBenar = (!empty($jawabanSiswa) && strtoupper(trim($jawabanSiswa)) === strtoupper(trim($s->kunci_jawaban)));
            }

            if ($skor !== null) {
                $totalSkor += $skor;
            }

            $butirSoal[] = [
                'soal_id' => $s->id,
                'nomor' => $idx + 1,
                'jenis_soal' => $s->jenis_soal,
                'pertanyaan' => $s->pertanyaan,
                'bobot' => $bobotSoal,
                'pilihan_a' => $s->pilihan_a,
                'pilihan_b' => $s->pilihan_b,
                'pilihan_c' => $s->pilihan_c,
                'pilihan_d' => $s->pilihan_d,
                'kunci_jawaban' => $s->kunci_jawaban,
                'jawaban_siswa' => $jawabanSiswa,
                'skor' => $skor,
                'is_benar' => $isBenar,
            ];
        }

        $kkmKuis = $kuis->kkm ?? 75;

        $pelanggaranList = PelanggaranKuis::where('kuis_id', $kuisId)
            ->where('siswa_id', $siswaId)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'jenis' => $p->jenis,
                'keterangan' => $p->keterangan,
                'waktu' => $p->created_at ? $p->created_at->format('d M Y H:i:s') : '-',
            ])
            ->values();

        return response()->json([
            'success' => true,
            'siswa' => [
                'id' => $siswa->id,
                'nama' => $siswa->nama,
                'nis' => $siswa->nis,
                'rombel' => $siswa->rombel,
                'rayon' => $siswa->rayon,
            ],
            'kuis' => [
                'id' => $kuis->id,
                'judul' => $kuis->judul,
                'token' => $kuis->token,
                'durasi_menit' => $kuis->durasi_menit,
                'kkm' => $kkmKuis,
                'anti_contek' => (bool) $kuis->anti_contek,
                'maks_pelanggaran' => $kuis->maks_pelanggaran ?? 3,
            ],
            'total_skor' => $totalSkor,
            'kkm' => $kkmKuis,
            'is_lulus' => $totalSkor >= $kkmKuis,
            'pelanggaran' => $pelanggaranList,
            'soal' => $butirSoal,
        ]);
    }

    /**
     * Menyimpan nilai esai siswa oleh guru
     */
    public function simpanNilaiEsai(Request $request)
    {
        $request->validate([
            'kuis_id'  => 'required|exists:kuis,id',
            'siswa_id' => 'required|exists:siswa,id',
            'soal_id'  => 'required|exists:soal_kuis,id',
            'skor'     => 'required|numeric|min:0|max:100',
        ]);

        $kuis = Kuis::findOrFail($request->input('kuis_id'));
        $kkmKuis = $kuis->kkm ?? 75;

        $jawaban = JawabanKuis::updateOrCreate(
            [
                'kuis_id'  => $request->input('kuis_id'),
                'siswa_id' => $request->input('siswa_id'),
                'soal_id'  => $request->input('soal_id'),
            ],
            [
                'skor' => $request->input('skor'),
            ]
        );

        // Hitung total skor baru siswa
        $newTotalSkor = JawabanKuis::where('kuis_id', $request->input('kuis_id'))
            ->where('siswa_id', $request->input('siswa_id'))
            ->sum('skor');

        return response()->json([
            'success'    => true,
            'message'    => 'Nilai esai berhasil disimpan!',
            'skor_soal'  => $jawaban->skor,
            'total_skor' => $newTotalSkor,
            'kkm'        => $kkmKuis,
            'is_lulus'   => $newTotalSkor >= $kkmKuis,
        ]);
    }

    public function destroy(int $id)
    {
        $kuis = Kuis::findOrFail($id);
        SesiUjian::where('kuis_id', $id)->delete();
        PelanggaranKuis::where('kuis_id', $id)->delete();
        JawabanKuis::where('kuis_id', $id)->delete();
        $kuis->soalKuis()->delete();
        $kuis->delete();

        return redirect()->route('admin.kuis')->with('success', 'Kuis berhasil dihapus.');
    }
}
