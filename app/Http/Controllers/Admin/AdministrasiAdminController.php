<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\JurnalMengajar;
use App\Models\Keaktifan;
use App\Models\Pertemuan;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\JawabanKuis;
use App\Models\KolomPenilaian;
use App\Models\Kuis;
use App\Models\NilaiSiswaKolom;
use App\Models\PengaturanNilai;
use App\Models\PengumpulanTugas;
use App\Models\Rombel;
use App\Models\Tugas;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class AdministrasiAdminController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['siswa', 'jurnal', 'keaktifan', 'nilai']) ? $request->query('tab') : 'siswa';
        $search = $request->query('q', '');
        $selectedRombel = $request->query('rombel', '');

        // Total Siswa
        $totalSiswa = Siswa::count();

        // Jurnal Mengajar
        $daftarJurnal = JurnalMengajar::with('pertemuan')->orderBy('pertemuan_ke', 'asc')->get();

        // Poin Keaktifan
        $siswaQuery = Siswa::select('siswa.id', 'siswa.nis', 'siswa.nama', 'siswa.rombel', 'siswa.rayon')
            ->selectRaw('COALESCE(SUM(keaktifan.poin), 0) as total_poin')
            ->leftJoin('keaktifan', 'siswa.id', '=', 'keaktifan.siswa_id')
            ->groupBy('siswa.id', 'siswa.nis', 'siswa.nama', 'siswa.rombel', 'siswa.rayon')
            ->orderByDesc('total_poin')
            ->orderBy('siswa.nama', 'asc');

        if (!empty($search) && $tab === 'keaktifan') {
            $siswaQuery->where('siswa.nama', 'like', "%{$search}%");
        }

        $daftarKeaktifan = $siswaQuery->get();
        $daftarPertemuan = Pertemuan::orderBy('pertemuan_ke')->get();
        $daftarSiswa = Siswa::orderBy('nama')->get();

        // =========================================================================
        // REKAP NILAI SISWA (BUKU NILAI / LEDGER EXCEL)
        // =========================================================================
        $filterType = $request->query('filter_type', 'semua');
        $selectedRombel = $request->query('rombel', '');
        $selectedRayon = $request->query('rayon', '');

        if (!empty($selectedRombel)) {
            $filterType = 'rombel';
        } elseif (!empty($selectedRayon)) {
            $filterType = 'rayon';
        }

        $rombelsDb = Rombel::orderBy('nama')->pluck('nama');
        $siswaRombel = Siswa::whereNotNull('rombel')->where('rombel', '!=', '')->distinct()->pluck('rombel');
        $daftarRombel = $rombelsDb->merge($siswaRombel)->filter()->unique()->values();

        $daftarRayon = Siswa::whereNotNull('rayon')
            ->where('rayon', '!=', '')
            ->distinct()
            ->orderBy('rayon')
            ->pluck('rayon');

        $siswaNilaiQuery = Siswa::query()->orderBy('nama', 'asc');
        if ($filterType === 'rombel' && !empty($selectedRombel)) {
            $siswaNilaiQuery->where('rombel', $selectedRombel);
        } elseif ($filterType === 'rayon' && !empty($selectedRayon)) {
            $siswaNilaiQuery->where('rayon', $selectedRayon);
        }

        if (!empty($search) && $tab === 'nilai') {
            $siswaNilaiQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }
        $siswaNilaiList = $siswaNilaiQuery->get();

        $daftarTugas = Tugas::orderBy('id', 'asc')->get();
        $daftarKuis = Kuis::orderBy('id', 'asc')->get();
        $daftarKolomKustom = KolomPenilaian::orderBy('urutan')->orderBy('id')->get();
        $pengaturanNilai = PengaturanNilai::getSettings();
        $kategoriKustom  = $pengaturanNilai->kategori_kustom ?? [];

        $pengumpulanTugas = PengumpulanTugas::whereIn('siswa_id', $siswaNilaiList->pluck('id'))->get();
        $jawabanKuis = JawabanKuis::whereIn('siswa_id', $siswaNilaiList->pluck('id'))->get();
        $nilaiKolomList = NilaiSiswaKolom::whereIn('siswa_id', $siswaNilaiList->pluck('id'))->get();
        $keaktifanList = Keaktifan::whereIn('siswa_id', $siswaNilaiList->pluck('id'))->get();

        $rekapBukuNilai = collect();
        $totalKolomTugas = [];
        foreach ($daftarTugas as $t) {
            $totalKolomTugas[$t->id] = [];
        }
        $totalKolomKuis = [];
        foreach ($daftarKuis as $k) {
            $totalKolomKuis[$k->id] = [];
        }

        $statNilai = [
            'total_siswa'   => $siswaNilaiList->count(),
            'tuntas'        => 0,
            'remedial'      => 0,
            'belum_lengkap' => 0,
            'rata_kelas'    => 0,
        ];
        $semuaNilaiAkhir = [];

        foreach ($siswaNilaiList as $s) {
            $nilaiTugasSiswa = [];
            $skorTugasList = [];
            $tugasBelum = 0;

            foreach ($daftarTugas as $t) {
                $sub = $pengumpulanTugas->where('siswa_id', $s->id)->where('tugas_id', $t->id)->first();
                $skor = $sub ? $sub->skor : null;
                $nilaiTugasSiswa[$t->id] = $skor;
                if ($skor !== null) {
                    $skorTugasList[] = $skor;
                    $totalKolomTugas[$t->id][] = $skor;
                } else {
                    $tugasBelum++;
                }
            }

            $nilaiKuisSiswa = [];
            $skorKuisList = [];
            $kuisBelum = 0;

            foreach ($daftarKuis as $k) {
                $jawabans = $jawabanKuis->where('siswa_id', $s->id)->where('kuis_id', $k->id);
                if ($jawabans->isNotEmpty()) {
                    $skorK = $jawabans->sum('skor');
                    $nilaiKuisSiswa[$k->id] = $skorK;
                    $skorKuisList[] = $skorK;
                    $totalKolomKuis[$k->id][] = $skorK;
                } else {
                    $nilaiKuisSiswa[$k->id] = null;
                    $kuisBelum++;
                }
            }

            // Kolom Penilaian Tambahan (Tugas di Buku / Portofolio Manual)
            $nilaiKolomSiswa = [];
            foreach ($daftarKolomKustom as $kol) {
                $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                $nilaiKolomSiswa[$kol->id] = [
                    'status'  => $entry ? $entry->status_ceklis : 'silang',
                    'skor'    => $entry ? $entry->skor : null,
                    'catatan' => $entry ? $entry->catatan : null,
                ];
            }

            $rataTugas = count($skorTugasList) > 0 ? round(array_sum($skorTugasList) / count($skorTugasList), 1) : null;
            $rataKuis  = count($skorKuisList)  > 0 ? round(array_sum($skorKuisList)  / count($skorKuisList),  1) : null;

            // Nilai Akhir: delegasikan ke model (mendukung toggle bobot & kategori kustom)
            $nilaiAkhir = $pengaturanNilai->hitungNilaiAkhir($rataTugas, $rataKuis, []);

            $isLengkap = ($tugasBelum === 0 && $kuisBelum === 0);
            $isTuntas = ($nilaiAkhir !== null && $nilaiAkhir >= 75);

            if ($nilaiAkhir !== null) {
                $semuaNilaiAkhir[] = $nilaiAkhir;
            }

            if ($isTuntas && $isLengkap) {
                $status = 'Tuntas';
                $statNilai['tuntas']++;
            } elseif ($nilaiAkhir !== null && $nilaiAkhir < 75) {
                $status = 'Remedial';
                $statNilai['remedial']++;
            } else {
                $status = 'Belum Lengkap';
                $statNilai['belum_lengkap']++;
            }

            $poinKeaktifan = (int) $keaktifanList->where('siswa_id', $s->id)->sum('poin');

            $rekapBukuNilai->push([
                'siswa'          => $s,
                'nilai_tugas'    => $nilaiTugasSiswa,
                'rata_tugas'     => $rataTugas,
                'nilai_kuis'     => $nilaiKuisSiswa,
                'rata_kuis'      => $rataKuis,
                'nilai_kolom'    => $nilaiKolomSiswa,
                'nilai_akhir'    => $nilaiAkhir,
                'status'         => $status,
                'tugas_belum'    => $tugasBelum,
                'kuis_belum'     => $kuisBelum,
                'poin_keaktifan' => $poinKeaktifan,
            ]);
        }

        // Hitung rata-rata per kolom tugas & kuis
        $rataKolomTugas = [];
        foreach ($totalKolomTugas as $tId => $skorArr) {
            $rataKolomTugas[$tId] = count($skorArr) > 0 ? round(array_sum($skorArr) / count($skorArr), 1) : null;
        }
        $rataKolomKuis = [];
        foreach ($totalKolomKuis as $kId => $skorArr) {
            $rataKolomKuis[$kId] = count($skorArr) > 0 ? round(array_sum($skorArr) / count($skorArr), 1) : null;
        }

        // Statistik per kolom kustom
        $statKolomKustom = [];
        foreach ($daftarKolomKustom as $kol) {
            $entries = $nilaiKolomList->where('kolom_penilaian_id', $kol->id);
            $countCeklis = $entries->where('status_ceklis', 'ceklis')->count();
            $countKkm = $entries->where('status_ceklis', 'kkm')->count();
            $countSilang = $entries->where('status_ceklis', 'silang')->count();
            $skorValues = $entries->whereNotNull('skor')->pluck('skor')->toArray();
            $rataSkor = count($skorValues) > 0 ? round(array_sum($skorValues) / count($skorValues), 1) : null;

            $statKolomKustom[$kol->id] = [
                'ceklis' => $countCeklis,
                'kkm'    => $countKkm,
                'silang' => $countSilang,
                'rata'   => $rataSkor,
            ];
        }

        $statNilai['rata_kelas'] = count($semuaNilaiAkhir) > 0 ? round(array_sum($semuaNilaiAkhir) / count($semuaNilaiAkhir), 1) : 0;

        return view('admin.administrasi.index', [
            'tab'               => $tab,
            'totalSiswa'        => $totalSiswa,
            'rombel'            => $selectedRombel,
            'search'            => $search,
            'daftarJurnal'      => $daftarJurnal,
            'daftarKeaktifan'   => $daftarKeaktifan,
            'daftarPertemuan'   => $daftarPertemuan,
            'daftarSiswa'       => $daftarSiswa,
            'filterType'        => $filterType,
            'daftarRombel'      => $daftarRombel,
            'selectedRombel'    => $selectedRombel,
            'daftarRayon'       => $daftarRayon,
            'selectedRayon'     => $selectedRayon,
            'daftarTugas'       => $daftarTugas,
            'daftarKuis'        => $daftarKuis,
            'daftarKolomKustom' => $daftarKolomKustom,
            'statKolomKustom'   => $statKolomKustom,
            'rekapBukuNilai'    => $rekapBukuNilai,
            'rataKolomTugas'    => $rataKolomTugas,
            'rataKolomKuis'     => $rataKolomKuis,
            'statNilai'         => $statNilai,
            'pengaturanNilai'   => $pengaturanNilai,
        ]);
    }

    public function storeJurnal(Request $request)
    {
        $validated = $request->validate([
            'pertemuan_id'    => 'required|exists:pertemuan,id',
            'topik'           => 'required|string|max:200',
            'uraian_kegiatan' => 'required|string|min:15',
            'hambatan'        => 'nullable|string',
        ], [
            'pertemuan_id.required'    => 'Pilih pertemuan terlebih dahulu.',
            'topik.required'           => 'Topik bahasan jurnal wajib diisi.',
            'uraian_kegiatan.required' => 'Uraian kegiatan pembelajaran wajib diisi.',
            'uraian_kegiatan.min'      => 'Ceritakan kegiatan pembelajaran hari ini, minimal 15 karakter.',
        ]);

        $pertemuan = Pertemuan::findOrFail($validated['pertemuan_id']);

        // Jurnal dicatat atas nama guru yang sedang login
        $guruId = auth()->check()
            ? Guru::where('email', auth()->user()->email)->value('id')   // login lewat tabel users
            : Guru::whereKey(session('guru_id'))->value('id');          // login lewat tabel guru
        $guruId ??= Guru::query()->value('id');

        JurnalMengajar::updateOrCreate(
            ['pertemuan_id' => $pertemuan->id],
            [
                'guru_id'         => $guruId,
                'tanggal'         => $pertemuan->tanggal ?? Carbon::now(),
                'pertemuan_ke'    => $pertemuan->pertemuan_ke,
                'topik'           => $validated['topik'],
                'uraian_kegiatan' => $validated['uraian_kegiatan'],
                'hambatan'        => $validated['hambatan'] ?? null,
            ]
        );

        return redirect()->route('admin.administrasi', ['tab' => 'jurnal'])
            ->with('success', 'Jurnal mengajar berhasil disimpan!');
    }

    public function storeKeaktifan(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'     => 'required|exists:siswa,id',
            'pertemuan_id' => 'required|exists:pertemuan,id',
            'poin'         => 'required|integer|min:1|max:1000',
            'tipe_aksi'    => 'nullable|in:tambah,kurang',
            'keterangan'   => 'required|string|min:3|max:255',
            'tanggal'      => 'nullable|date',
        ], [
            'siswa_id.required'     => 'Pilih siswa terlebih dahulu.',
            'pertemuan_id.required' => 'Pilih pertemuan terkait.',
            'poin.required'         => 'Jumlah poin wajib diisi.',
            'poin.min'              => 'Jumlah poin minimal 1.',
            'keterangan.required'   => 'Keterangan atau alasan poin wajib diisi.',
            'keterangan.min'        => 'Keterangan minimal 3 karakter.',
        ]);

        $pertemuan = Pertemuan::findOrFail($validated['pertemuan_id']);
        $tipeAksi = $request->input('tipe_aksi', 'tambah');
        $nilaiPoin = ($tipeAksi === 'kurang') ? -abs((int) $validated['poin']) : abs((int) $validated['poin']);

        $tanggal = !empty($validated['tanggal'])
            ? Carbon::parse($validated['tanggal'])->toDateString()
            : ($pertemuan->tanggal ? Carbon::parse($pertemuan->tanggal)->toDateString() : Carbon::now()->toDateString());

        $keaktifan = Keaktifan::create([
            'siswa_id'     => $validated['siswa_id'],
            'pertemuan_id' => $validated['pertemuan_id'],
            'poin'         => $nilaiPoin,
            'keterangan'   => $validated['keterangan'],
            'tanggal'      => $tanggal,
        ]);

        $siswa = Siswa::find($validated['siswa_id']);
        $totalPoin = (int) Keaktifan::where('siswa_id', $validated['siswa_id'])->sum('poin');

        $pesan = ($nilaiPoin < 0)
            ? 'Poin keaktifan ' . ($siswa ? $siswa->nama : 'siswa') . ' berhasil dikurangi (' . $nilaiPoin . ' Poin)!'
            : 'Poin keaktifan ' . ($siswa ? $siswa->nama : 'siswa') . ' berhasil ditambahkan (+' . $nilaiPoin . ' Poin)!';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => $pesan,
                'data'       => $keaktifan,
                'total_poin' => $totalPoin,
            ]);
        }

        return redirect()->route('admin.administrasi', ['tab' => 'keaktifan'])
            ->with('success', $pesan);
    }

    public function riwayatKeaktifan($siswa_id)
    {
        $siswa = Siswa::findOrFail($siswa_id);
        $riwayat = Keaktifan::with('pertemuan.bab')
            ->where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(function ($k) {
                $pertemuan = $k->pertemuan;
                $pertemuanKe = $pertemuan ? $pertemuan->pertemuan_ke : null;
                $topik = ($pertemuan && $pertemuan->topik) ? $pertemuan->topik : null;
                $namaBab = ($pertemuan && $pertemuan->bab && $pertemuan->bab->nama_bab) ? $pertemuan->bab->nama_bab : null;

                $pertemuanLabel = $pertemuanKe ? 'Pertemuan ke-' . $pertemuanKe : 'Aktivitas Kelas / Umum';

                // Sumber detail darimana poin didapat
                if ($topik) {
                    $sumber = $pertemuanLabel . ' • ' . $topik;
                } elseif ($namaBab) {
                    $sumber = $pertemuanLabel . ' • Bab: ' . $namaBab;
                } else {
                    $sumber = $pertemuanLabel;
                }

                // Format tanggal kapan poin didapat
                $tglCarbon = $k->tanggal ? Carbon::parse($k->tanggal)->locale('id') : null;
                $tanggalIndo = $tglCarbon ? $tglCarbon->translatedFormat('d M Y') : '-';
                $tanggalLengkap = $tglCarbon ? $tglCarbon->translatedFormat('l, d F Y') : '-';

                return [
                    'id'              => $k->id,
                    'poin'            => (int) $k->poin,
                    'keterangan'      => $k->keterangan ?? 'Aktivitas Keaktifan',
                    'tanggal'         => $tanggalIndo,
                    'tanggal_lengkap' => $tanggalLengkap,
                    'pertemuan'       => $pertemuanLabel,
                    'topik'           => $topik,
                    'bab'             => $namaBab,
                    'sumber'          => $sumber,
                ];
            });

        $totalPoin = (int) $riwayat->sum('poin');

        return response()->json([
            'success'    => true,
            'siswa'      => [
                'id'     => $siswa->id,
                'nama'   => $siswa->nama,
                'nis'    => $siswa->nis,
                'rombel' => $siswa->rombel,
                'rayon'  => $siswa->rayon,
            ],
            'total_poin' => $totalPoin,
            'riwayat'    => $riwayat,
        ]);
    }

    public function destroyKeaktifan($id)
    {
        $keaktifan = Keaktifan::findOrFail($id);
        $siswaId = $keaktifan->siswa_id;
        $poinTerhapus = $keaktifan->poin;
        $keaktifan->delete();

        $totalPoin = (int) Keaktifan::where('siswa_id', $siswaId)->sum('poin');

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Catatan poin (' . ($poinTerhapus > 0 ? '+' : '') . $poinTerhapus . ') berhasil dihapus.',
                'total_poin' => $totalPoin,
            ]);
        }

        return redirect()->route('admin.administrasi', ['tab' => 'keaktifan'])
            ->with('success', 'Catatan poin keaktifan berhasil dihapus!');
    }

    public function storeKolom(Request $request)
    {
        $validated = $request->validate([
            'judul'         => 'required|string|max:150',
            'kategori'      => 'required|string|max:50',
            'kkm'           => 'required|integer|min:0|max:100',
            'tipe_tampilan' => 'required|in:nilai_dan_ceklis,hanya_ceklis',
            'rombel'        => 'nullable|string|max:50',
        ], [
            'judul.required'         => 'Nama atau judul kolom penilaian wajib diisi.',
            'kategori.required'      => 'Kategori kolom wajib dipilih.',
            'kkm.required'           => 'Nilai KKM wajib diisi.',
            'tipe_tampilan.required' => 'Pilih opsi tampilan nilai untuk siswa.',
        ]);

        $maxUrutan = KolomPenilaian::max('urutan') ?? 0;
        $validated['urutan'] = $maxUrutan + 1;

        $kolom = KolomPenilaian::create($validated);

        // Inisialisasi default 'silang' untuk siswa
        $siswas = Siswa::when(!empty($validated['rombel']), function ($q) use ($validated) {
            return $q->where('rombel', $validated['rombel']);
        })->get();

        foreach ($siswas as $siswa) {
            NilaiSiswaKolom::create([
                'kolom_penilaian_id' => $kolom->id,
                'siswa_id'           => $siswa->id,
                'status_ceklis'      => 'silang',
                'skor'               => null,
            ]);
        }

        return redirect()->route('admin.administrasi', ['tab' => 'nilai'])
            ->with('success', 'Kolom penilaian baru "' . $kolom->judul . '" berhasil ditambahkan ke buku nilai!');
    }

    public function updateKolom(Request $request, $id)
    {
        $kolom = KolomPenilaian::findOrFail($id);

        $validated = $request->validate([
            'judul'         => 'required|string|max:150',
            'kategori'      => 'required|string|max:50',
            'kkm'           => 'required|integer|min:0|max:100',
            'tipe_tampilan' => 'required|in:nilai_dan_ceklis,hanya_ceklis',
        ]);

        $kolom->update($validated);

        return redirect()->route('admin.administrasi', ['tab' => 'nilai'])
            ->with('success', 'Pengaturan kolom penilaian "' . $kolom->judul . '" berhasil diperbarui!');
    }

    public function destroyKolom($id)
    {
        $kolom = KolomPenilaian::findOrFail($id);
        $judul = $kolom->judul;
        $kolom->delete();

        return redirect()->route('admin.administrasi', ['tab' => 'nilai'])
            ->with('success', 'Kolom penilaian "' . $judul . '" berhasil dihapus dari buku nilai!');
    }

    public function updateNilaiKolom(Request $request)
    {
        $validated = $request->validate([
            'kolom_penilaian_id' => 'required|exists:kolom_penilaian,id',
            'siswa_id'           => 'required|exists:siswa,id',
            'status_ceklis'      => 'required|in:ceklis,kkm,silang',
            'skor'               => 'nullable',
        ]);

        $skor = null;
        if ($validated['skor'] !== null && $validated['skor'] !== '') {
            $skorInt = intval($validated['skor']);
            if ($skorInt >= 0 && $skorInt <= 100) {
                $skor = $skorInt;
            }
        }

        $entry = NilaiSiswaKolom::updateOrCreate(
            [
                'kolom_penilaian_id' => $validated['kolom_penilaian_id'],
                'siswa_id'           => $validated['siswa_id'],
            ],
            [
                'status_ceklis' => $validated['status_ceklis'],
                'skor'          => $skor,
            ]
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Nilai & ceklis berhasil disimpan.',
                'data'    => $entry,
            ]);
        }

        return redirect()->route('admin.administrasi', ['tab' => 'nilai'])
            ->with('success', 'Status penilaian berhasil diperbarui.');
    }

    public function exportNilaiCsv(Request $request)
    {
        $filterType = $request->query('filter_type', 'semua');
        $selectedRombel = $request->query('rombel', '');
        $selectedRayon = $request->query('rayon', '');
        $search = $request->query('q', '');
        $format = strtolower($request->query('format', 'xlsx')); // 'xlsx' (default) or 'csv'

        $tanggal = date('d-m-Y');
        $siswaQuery = Siswa::query()->orderBy('nama', 'asc');

        $filterLabelPart = 'Semua_Siswa';
        if ($filterType === 'rombel' && !empty($selectedRombel)) {
            $siswaQuery->where('rombel', $selectedRombel);
            $cleanRombel = preg_replace('/[^A-Za-z0-9_\-]/', '_', $selectedRombel);
            $filterLabelPart = 'Per_Rombel_' . $cleanRombel;
        } elseif ($filterType === 'rayon' && !empty($selectedRayon)) {
            $siswaQuery->where('rayon', $selectedRayon);
            $cleanRayon = preg_replace('/[^A-Za-z0-9_\-]/', '_', $selectedRayon);
            $filterLabelPart = 'Per_Rayon_' . $cleanRayon;
        }

        if (!empty($search)) {
            $siswaQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $siswaList = $siswaQuery->get();

        $daftarTugas = Tugas::orderBy('id', 'asc')->get();
        $daftarKuis = Kuis::orderBy('id', 'asc')->get();
        $daftarKolomKustom = KolomPenilaian::orderBy('urutan')->orderBy('id')->get();

        $pengaturanNilai = PengaturanNilai::getSettings();
        $bobotT = $pengaturanNilai->bobot_tugas;
        $bobotK = $pengaturanNilai->bobot_kuis;
        $totalBobot = ($bobotT + $bobotK) > 0 ? ($bobotT + $bobotK) : 100;

        $pengumpulanTugas = PengumpulanTugas::whereIn('siswa_id', $siswaList->pluck('id'))->get();
        $jawabanKuis = JawabanKuis::whereIn('siswa_id', $siswaList->pluck('id'))->get();
        $nilaiKolomList = NilaiSiswaKolom::whereIn('siswa_id', $siswaList->pluck('id'))->get();
        $keaktifanList = Keaktifan::whereIn('siswa_id', $siswaList->pluck('id'))->get();

        Carbon::setLocale('id');

        // Format label filter
        $cakupanLabel = 'Semua Siswa';
        if ($filterType === 'rombel' && !empty($selectedRombel)) {
            $cakupanLabel = 'Per Rombel: ' . $selectedRombel;
        } elseif ($filterType === 'rayon' && !empty($selectedRayon)) {
            $cakupanLabel = 'Per Rayon: ' . $selectedRayon;
        }

        $rombelText = (!empty($selectedRombel)) ? $selectedRombel : 'Semua Rombel (Kelas)';
        $rayonText = (!empty($selectedRayon)) ? $selectedRayon : 'Semua Rayon';
        $searchText = (!empty($search)) ? $search : 'Tidak Ada (Semua Data)';
        $waktuCetak = Carbon::now()->translatedFormat('l, d F Y - H:i') . ' WIB';

        // Skema Bobot Ringkas
        $skemaBobotParts = [];
        if ($pengaturanNilai->pakai_bobot_tugas) {
            $skemaBobotParts[] = 'Tugas (' . $pengaturanNilai->bobot_tugas . '%)';
        }
        if ($pengaturanNilai->pakai_bobot_kuis) {
            $skemaBobotParts[] = 'Kuis (' . $pengaturanNilai->bobot_kuis . '%)';
        }
        if ($pengaturanNilai->pakai_bobot_manual) {
            $skemaBobotParts[] = 'Manual/Buku (' . $pengaturanNilai->bobot_manual . '%)';
        }
        foreach ($pengaturanNilai->kategori_kustom ?? [] as $k) {
            if (!empty($k['pakai_bobot'])) {
                $skemaBobotParts[] = ($k['header'] ?? 'Kategori') . ' (' . ($k['bobot'] ?? 0) . '%)';
            }
        }
        $bobotLabel = count($skemaBobotParts) > 0 ? implode(' + ', $skemaBobotParts) : 'Rata-rata Proporsional';

        // =========================================================================
        // OPS 1: EXCEL MURNI (.XLSX) - AUTO-FIT WIDTH, WARNA, BORDER & STYLING LENGKAP
        // =========================================================================
        if ($format === 'xlsx') {
            $filename = 'Rekap_Nilai_' . $filterLabelPart . '_' . $tanggal . '.xlsx';

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Rekap Nilai Siswa');

            // 1. Header Judul Dokumen
            $sheet->setCellValue('A1', 'BUKU NILAI & REKAPITULASI CAPAIAN HASIL BELAJAR SISWA');
            $sheet->setCellValue('A2', 'KONSENTRASI KEAHLIAN PENGEMBANGAN PERANGKAT LUNAK & GIM (PPLG) — SMK WIKRAMA BOGOR');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('0B132B');
            $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('2563EB');

            // 2. Parameter Filter
            $sheet->setCellValue('A4', 'Cakupan Siswa');
            $sheet->setCellValue('B4', ': ' . $cakupanLabel);
            $sheet->setCellValue('A5', 'Rombel / Kelas');
            $sheet->setCellValue('B5', ': ' . $rombelText);
            $sheet->setCellValue('A6', 'Rayon');
            $sheet->setCellValue('B6', ': ' . $rayonText);
            $sheet->setCellValue('A7', 'Kata Kunci');
            $sheet->setCellValue('B7', ': ' . $searchText);
            $sheet->setCellValue('A8', 'Skema Bobot');
            $sheet->setCellValue('B8', ': ' . $bobotLabel);
            $sheet->setCellValue('A9', 'KKM Kelulusan');
            $sheet->setCellValue('B9', ': 75');
            $sheet->setCellValue('A10', 'Total Siswa');
            $sheet->setCellValue('B10', ': ' . $siswaList->count() . ' Siswa Terdaftar');
            $sheet->setCellValue('A11', 'Waktu Ekspor');
            $sheet->setCellValue('B11', ': ' . $waktuCetak);
            $sheet->getStyle('A4:A11')->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('475569');
            $sheet->getStyle('B4:B11')->getFont()->setSize(9)->getColor()->setRGB('1E293B');

            // 3. Baris Header Tabel
            $headerRow = ['NO', 'NIS', 'NAMA SISWA', 'ROMBEL', 'RAYON'];
            $aliasTugas = $pengaturanNilai->alias_tugas ?? [];
            foreach ($daftarTugas as $idx => $t) {
                $lbl = $aliasTugas[$t->id] ?? ('T' . ($idx + 1));
                $headerRow[] = $lbl . "\n(" . $t->judul . ')';
            }
            $headerRow[] = 'RATA-RATA ' . strtoupper($pengaturanNilai->header_tugas);

            $aliasKuis = $pengaturanNilai->alias_kuis ?? [];
            foreach ($daftarKuis as $idx => $k) {
                $lbl = $aliasKuis[$k->id] ?? (($k->tipe === 'ujian' ? 'U' : 'K') . ($idx + 1));
                $headerRow[] = $lbl . "\n(" . $k->judul . ')';
            }
            $headerRow[] = 'RATA-RATA ' . strtoupper($pengaturanNilai->header_kuis);

            foreach ($daftarKolomKustom as $kol) {
                $headerRow[] = strtoupper($kol->kategori) . ":\n" . $kol->judul . ' (KKM ' . $kol->kkm . ')';
            }

            $headerRow[] = 'NILAI AKHIR';
            $headerRow[] = 'STATUS (KKM)';
            $headerRow[] = 'POIN KEAKTIFAN';

            $startTableIdx = 13;
            $maxColIdx = count($headerRow);
            $maxColStr = Coordinate::stringFromColumnIndex($maxColIdx);

            foreach ($headerRow as $i => $h) {
                $colStr = Coordinate::stringFromColumnIndex($i + 1);
                $sheet->setCellValue($colStr . $startTableIdx, $h);
            }

            $sheet->getStyle("A{$startTableIdx}:{$maxColStr}{$startTableIdx}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 9],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B132B']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true
                ],
            ]);
            $sheet->getRowDimension($startTableIdx)->setRowHeight(32);

            // 4. Baris Data Siswa
            $currentRow = $startTableIdx + 1;
            $no = 1;
            $kategoriKustomDef = $pengaturanNilai->kategori_kustom ?? [];
            $kumpulanNilaiAkhir = [];
            $jumlahTuntas = 0;
            $jumlahRemedial = 0;

            foreach ($siswaList as $s) {
                $sheet->setCellValue('A' . $currentRow, $no++);
                $sheet->setCellValueExplicit('B' . $currentRow, (string) ($s->nis ?? '-'), DataType::TYPE_STRING);
                $sheet->setCellValue('C' . $currentRow, strtoupper($s->nama));
                $sheet->setCellValue('D' . $currentRow, $s->rombel ?? '-');
                $sheet->setCellValue('E' . $currentRow, $s->rayon ?? '-');

                $curCol = 6;

                // Nilai Tugas
                $skorTugasList = [];
                $tugasBelum = 0;
                foreach ($daftarTugas as $t) {
                    $sub = $pengumpulanTugas->where('siswa_id', $s->id)->where('tugas_id', $t->id)->first();
                    $skor = $sub ? $sub->skor : null;
                    $colLetter = Coordinate::stringFromColumnIndex($curCol++);
                    if ($skor !== null) {
                        $sheet->setCellValue($colLetter . $currentRow, $skor);
                        $skorTugasList[] = $skor;
                    } else {
                        $sheet->setCellValue($colLetter . $currentRow, '-');
                        $tugasBelum++;
                    }
                    $sheet->getStyle($colLetter . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $rataTugas = count($skorTugasList) > 0 ? round(array_sum($skorTugasList) / count($skorTugasList), 1) : null;
                $colRataTugas = Coordinate::stringFromColumnIndex($curCol++);
                $sheet->setCellValue($colRataTugas . $currentRow, $rataTugas !== null ? $rataTugas : '-');
                $sheet->getStyle($colRataTugas . $currentRow)->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Nilai Kuis
                $skorKuisList = [];
                $kuisBelum = 0;
                foreach ($daftarKuis as $k) {
                    $jawabans = $jawabanKuis->where('siswa_id', $s->id)->where('kuis_id', $k->id);
                    $colLetter = Coordinate::stringFromColumnIndex($curCol++);
                    if ($jawabans->isNotEmpty()) {
                        $skorK = $jawabans->sum('skor');
                        $sheet->setCellValue($colLetter . $currentRow, $skorK);
                        $skorKuisList[] = $skorK;
                    } else {
                        $sheet->setCellValue($colLetter . $currentRow, '-');
                        $kuisBelum++;
                    }
                    $sheet->getStyle($colLetter . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $rataKuis = count($skorKuisList) > 0 ? round(array_sum($skorKuisList) / count($skorKuisList), 1) : null;
                $colRataKuis = Coordinate::stringFromColumnIndex($curCol++);
                $sheet->setCellValue($colRataKuis . $currentRow, $rataKuis !== null ? $rataKuis : '-');
                $sheet->getStyle($colRataKuis . $currentRow)->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Kolom Penilaian Tambahan
                foreach ($daftarKolomKustom as $kol) {
                    $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                    $statusCeklis = $entry ? $entry->status_ceklis : 'silang';
                    $skor = $entry ? $entry->skor : null;

                    $label = match($statusCeklis) {
                        'ceklis' => 'Lengkap [Tuntas]',
                        'kkm'    => 'Tuntas KKM',
                        default  => 'Belum Lengkap',
                    };

                    $colLetter = Coordinate::stringFromColumnIndex($curCol++);
                    if ($kol->tipe_tampilan === 'hanya_ceklis') {
                        $sheet->setCellValue($colLetter . $currentRow, $label);
                    } else {
                        $sheet->setCellValue($colLetter . $currentRow, ($skor !== null ? $skor . ' [' . $label . ']' : $label));
                    }
                    $sheet->getStyle($colLetter . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Hitung Nilai Akhir
                $rataKustomSiswa = [];
                $kolomManual = $daftarKolomKustom->where('kategori', 'manual');
                $skorManualList = [];
                foreach ($kolomManual as $kol) {
                    $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                    if ($entry && $entry->skor !== null) {
                        $skorManualList[] = $entry->skor;
                    }
                }
                $rataManual = count($skorManualList) > 0 ? round(array_sum($skorManualList) / count($skorManualList), 1) : null;
                $rataKustomSiswa['manual'] = [
                    'header' => $pengaturanNilai->header_manual,
                    'rata' => $rataManual,
                    'bobot' => $pengaturanNilai->bobot_manual ?? 0,
                    'pakai_bobot' => (bool) $pengaturanNilai->pakai_bobot_manual,
                ];

                foreach ($kategoriKustomDef as $kId => $kDef) {
                    $kolomSub = $daftarKolomKustom->where('kategori', 'kustom_' . $kId);
                    $skorSub = [];
                    foreach ($kolomSub as $kol) {
                        $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                        if ($entry && $entry->skor !== null) {
                            $skorSub[] = $entry->skor;
                        }
                    }
                    $rataSub = count($skorSub) > 0 ? round(array_sum($skorSub) / count($skorSub), 1) : null;
                    $rataKustomSiswa['kustom_' . $kId] = [
                        'header' => $kDef['header'] ?? 'Kategori',
                        'rata' => $rataSub,
                        'bobot' => (int) ($kDef['bobot'] ?? 0),
                        'pakai_bobot' => !empty($kDef['pakai_bobot']),
                    ];
                }

                $nilaiAkhir = $pengaturanNilai->hitungNilaiAkhir($rataTugas, $rataKuis, $rataKustomSiswa);
                $isLengkap = ($tugasBelum === 0 && $kuisBelum === 0);
                $isTuntas = ($nilaiAkhir !== null && $nilaiAkhir >= 75);

                if ($isTuntas && $isLengkap) {
                    $status = 'Tuntas';
                    $sColor = '166534'; $sBg = 'DCFCE7';
                    $jumlahTuntas++;
                } elseif ($nilaiAkhir !== null && $nilaiAkhir < 75) {
                    $status = 'Remedial';
                    $sColor = '991B1B'; $sBg = 'FEE2E2';
                    $jumlahRemedial++;
                } else {
                    $status = 'Belum Lengkap';
                    $sColor = '854D0E'; $sBg = 'FEF9C3';
                    if ($nilaiAkhir !== null && $nilaiAkhir >= 75) {
                        $jumlahTuntas++;
                    } else {
                        $jumlahRemedial++;
                    }
                }

                if ($nilaiAkhir !== null) {
                    $kumpulanNilaiAkhir[] = $nilaiAkhir;
                }

                // Kolom Nilai Akhir
                $colNilaiAkhir = Coordinate::stringFromColumnIndex($curCol++);
                $sheet->setCellValue($colNilaiAkhir . $currentRow, $nilaiAkhir !== null ? $nilaiAkhir : '-');
                $sheet->getStyle($colNilaiAkhir . $currentRow)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Kolom Status
                $colStatus = Coordinate::stringFromColumnIndex($curCol++);
                $sheet->setCellValue($colStatus . $currentRow, $status);
                $sheet->getStyle($colStatus . $currentRow)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => $sColor], 'size' => 9],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $sBg]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Kolom Poin Keaktifan
                $colKeaktifan = Coordinate::stringFromColumnIndex($curCol++);
                $poinAktif = (int) $keaktifanList->where('siswa_id', $s->id)->sum('poin');
                $sheet->setCellValue($colKeaktifan . $currentRow, $poinAktif);
                $sheet->getStyle($colKeaktifan . $currentRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Zebra striping
                $bgRow = ($currentRow % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
                $sheet->getStyle("A{$currentRow}:E{$currentRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bgRow);
                $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$currentRow}")->getFont()->setBold(true)->setSize(9);
                $sheet->getStyle("D{$currentRow}:E{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $currentRow++;
            }

            // 5. Footer & Ringkasan Statistik Kelas
            $footerRow = $currentRow;
            $sheet->mergeCells("A{$footerRow}:E{$footerRow}");
            $sheet->setCellValue("A{$footerRow}", 'TOTAL & STATISTIK KELAS');
            $sheet->getStyle("A{$footerRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $sheet->getStyle("A{$footerRow}:{$maxColStr}{$footerRow}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 9],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            // Border seluruh tabel data
            $sheet->getStyle("A{$startTableIdx}:{$maxColStr}{$footerRow}")
                ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('CBD5E1');

            // Ringkasan Statistik Kelas di bawah tabel
            $rataNilaiKelas = count($kumpulanNilaiAkhir) > 0 ? round(array_sum($kumpulanNilaiAkhir) / count($kumpulanNilaiAkhir), 1) : '-';
            $nilaiTertinggi = count($kumpulanNilaiAkhir) > 0 ? max($kumpulanNilaiAkhir) : '-';
            $nilaiTerendah = count($kumpulanNilaiAkhir) > 0 ? min($kumpulanNilaiAkhir) : '-';
            $totalSemuaSiswa = $siswaList->count();
            $pctLulus = $totalSemuaSiswa > 0 ? round(($jumlahTuntas / $totalSemuaSiswa) * 100, 1) . '%' : '0%';

            $statRow = $footerRow + 2;
            $sheet->setCellValue("A{$statRow}", 'RINGKASAN STATISTIK KELAS:');
            $sheet->getStyle("A{$statRow}")->getFont()->setBold(true)->setSize(9);
            
            $sheet->setCellValue("A" . ($statRow + 1), 'Rata-rata Nilai Akhir Kelas : ' . $rataNilaiKelas);
            $sheet->setCellValue("A" . ($statRow + 2), 'Nilai Akhir Tertinggi       : ' . $nilaiTertinggi);
            $sheet->setCellValue("A" . ($statRow + 3), 'Nilai Akhir Terendah        : ' . $nilaiTerendah);
            $sheet->setCellValue("A" . ($statRow + 4), 'Jumlah Siswa Tuntas (>= 75) : ' . $jumlahTuntas . ' Siswa');
            $sheet->setCellValue("A" . ($statRow + 5), 'Jumlah Siswa Remedial       : ' . $jumlahRemedial . ' Siswa');
            $sheet->setCellValue("A" . ($statRow + 6), 'Persentase Kelulusan Kelas  : ' . $pctLulus);
            $sheet->getStyle("A" . ($statRow + 1) . ":A" . ($statRow + 6))->getFont()->setSize(9)->getColor()->setRGB('475569');

            // Auto-size seluruh kolom agar tidak ada teks terpotong sama sekali
            for ($c = 1; $c <= $maxColIdx; $c++) {
                $colStr = Coordinate::stringFromColumnIndex($c);
                $sheet->getColumnDimension($colStr)->setAutoSize(true);
            }

            return response()->streamDownload(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        // =========================================================================
        // OPS 2: CSV (.CSV) - FORMAT TEKS DIOPTIMALKAN (TIDAK ADA LABEL TERPOTONG)
        // =========================================================================
        $filename = 'Rekap_Nilai_' . $filterLabelPart . '_' . $tanggal . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($siswaList, $daftarTugas, $daftarKuis, $daftarKolomKustom, $pengumpulanTugas, $jawabanKuis, $nilaiKolomList, $keaktifanList, $pengaturanNilai, $cakupanLabel, $rombelText, $rayonText, $searchText, $bobotLabel, $waktuCetak) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputs($file, "sep=;\n");

            // Informasi Header Laporan (Ditulis dalam satu sel per baris agar Excel tidak memotong teks)
            fputcsv($file, ['BUKU NILAI & REKAPITULASI CAPAIAN HASIL BELAJAR SISWA'], ';');
            fputcsv($file, ['KONSENTRASI KEAHLIAN PENGEMBANGAN PERANGKAT LUNAK & GIM (PPLG) - SMK WIKRAMA BOGOR'], ';');
            fputcsv($file, [], ';');
            fputcsv($file, ['PARAMETER FILTER & INFORMASI LAPORAN:'], ';');
            fputcsv($file, ['Cakupan Data Siswa : ' . $cakupanLabel], ';');
            fputcsv($file, ['Rombel / Kelas     : ' . $rombelText], ';');
            fputcsv($file, ['Rayon              : ' . $rayonText], ';');
            fputcsv($file, ['Kata Kunci         : ' . $searchText], ';');
            fputcsv($file, ['Skema Bobot Nilai  : ' . $bobotLabel], ';');
            fputcsv($file, ['KKM Kelulusan      : 75'], ';');
            fputcsv($file, ['Total Siswa        : ' . $siswaList->count() . ' Siswa Terdaftar'], ';');
            fputcsv($file, ['Waktu Unduh        : ' . $waktuCetak], ';');
            fputcsv($file, [], ';');

            // Header Tabel
            $headerRow = ['NO', 'NIS', 'NAMA SISWA', 'ROMBEL', 'RAYON'];
            $aliasTugas = $pengaturanNilai->alias_tugas ?? [];
            foreach ($daftarTugas as $idx => $t) {
                $lbl = $aliasTugas[$t->id] ?? ('T' . ($idx + 1));
                $headerRow[] = $lbl . ' (' . $t->judul . ')';
            }
            $headerRow[] = 'RATA ' . strtoupper($pengaturanNilai->header_tugas);

            $aliasKuis = $pengaturanNilai->alias_kuis ?? [];
            foreach ($daftarKuis as $idx => $k) {
                $lbl = $aliasKuis[$k->id] ?? (($k->tipe === 'ujian' ? 'U' : 'K') . ($idx + 1));
                $headerRow[] = $lbl . ' (' . $k->judul . ')';
            }
            $headerRow[] = 'RATA ' . strtoupper($pengaturanNilai->header_kuis);

            foreach ($daftarKolomKustom as $kol) {
                $headerRow[] = strtoupper($kol->kategori) . ': ' . $kol->judul . ' (KKM ' . $kol->kkm . ')';
            }

            $headerRow[] = 'NILAI AKHIR';
            $headerRow[] = 'STATUS (KKM)';
            $headerRow[] = 'POIN KEAKTIFAN';

            fputcsv($file, $headerRow, ';');

            // Baris Data Siswa
            $no = 1;
            $kategoriKustomDef = $pengaturanNilai->kategori_kustom ?? [];
            $kumpulanNilaiAkhir = [];
            $jumlahTuntas = 0;
            $jumlahRemedial = 0;

            foreach ($siswaList as $s) {
                $row = [
                    $no++,
                    $s->nis ?? '-', // Bersih tanpa tanda petik tunggal
                    strtoupper($s->nama),
                    $s->rombel ?? '-',
                    $s->rayon ?? '-',
                ];

                // Nilai Tugas
                $skorTugasList = [];
                $tugasBelum = 0;
                foreach ($daftarTugas as $t) {
                    $sub = $pengumpulanTugas->where('siswa_id', $s->id)->where('tugas_id', $t->id)->first();
                    $skor = $sub ? $sub->skor : null;
                    if ($skor !== null) {
                        $row[] = $skor;
                        $skorTugasList[] = $skor;
                    } else {
                        $row[] = '-';
                        $tugasBelum++;
                    }
                }
                $rataTugas = count($skorTugasList) > 0 ? round(array_sum($skorTugasList) / count($skorTugasList), 1) : null;
                $row[] = $rataTugas !== null ? $rataTugas : '-';

                // Nilai Kuis
                $skorKuisList = [];
                $kuisBelum = 0;
                foreach ($daftarKuis as $k) {
                    $jawabans = $jawabanKuis->where('siswa_id', $s->id)->where('kuis_id', $k->id);
                    if ($jawabans->isNotEmpty()) {
                        $skorK = $jawabans->sum('skor');
                        $row[] = $skorK;
                        $skorKuisList[] = $skorK;
                    } else {
                        $row[] = '-';
                        $kuisBelum++;
                    }
                }
                $rataKuis = count($skorKuisList) > 0 ? round(array_sum($skorKuisList) / count($skorKuisList), 1) : null;
                $row[] = $rataKuis !== null ? $rataKuis : '-';

                // Kolom Penilaian Tambahan
                foreach ($daftarKolomKustom as $kol) {
                    $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                    $statusCeklis = $entry ? $entry->status_ceklis : 'silang';
                    $skor = $entry ? $entry->skor : null;

                    $label = match($statusCeklis) {
                        'ceklis' => 'Lengkap [Tuntas]',
                        'kkm'    => 'Tuntas KKM',
                        default  => 'Belum Lengkap',
                    };

                    if ($kol->tipe_tampilan === 'hanya_ceklis') {
                        $row[] = $label;
                    } else {
                        $row[] = ($skor !== null ? $skor . ' [' . $label . ']' : $label);
                    }
                }

                // Hitung Rata Kategori Kustom / Manual untuk Nilai Akhir
                $rataKustomSiswa = [];
                $kolomManual = $daftarKolomKustom->where('kategori', 'manual');
                $skorManualList = [];
                foreach ($kolomManual as $kol) {
                    $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                    if ($entry && $entry->skor !== null) {
                        $skorManualList[] = $entry->skor;
                    }
                }
                $rataManual = count($skorManualList) > 0 ? round(array_sum($skorManualList) / count($skorManualList), 1) : null;
                $rataKustomSiswa['manual'] = [
                    'header' => $pengaturanNilai->header_manual,
                    'rata' => $rataManual,
                    'bobot' => $pengaturanNilai->bobot_manual ?? 0,
                    'pakai_bobot' => (bool) $pengaturanNilai->pakai_bobot_manual,
                ];

                foreach ($kategoriKustomDef as $kId => $kDef) {
                    $kolomSub = $daftarKolomKustom->where('kategori', 'kustom_' . $kId);
                    $skorSub = [];
                    foreach ($kolomSub as $kol) {
                        $entry = $nilaiKolomList->where('siswa_id', $s->id)->where('kolom_penilaian_id', $kol->id)->first();
                        if ($entry && $entry->skor !== null) {
                            $skorSub[] = $entry->skor;
                        }
                    }
                    $rataSub = count($skorSub) > 0 ? round(array_sum($skorSub) / count($skorSub), 1) : null;
                    $rataKustomSiswa['kustom_' . $kId] = [
                        'header' => $kDef['header'] ?? 'Kategori',
                        'rata' => $rataSub,
                        'bobot' => (int) ($kDef['bobot'] ?? 0),
                        'pakai_bobot' => !empty($kDef['pakai_bobot']),
                    ];
                }

                $nilaiAkhir = $pengaturanNilai->hitungNilaiAkhir($rataTugas, $rataKuis, $rataKustomSiswa);
                $isLengkap = ($tugasBelum === 0 && $kuisBelum === 0);
                $isTuntas = ($nilaiAkhir !== null && $nilaiAkhir >= 75);

                if ($isTuntas && $isLengkap) {
                    $status = 'Tuntas';
                    $jumlahTuntas++;
                } elseif ($nilaiAkhir !== null && $nilaiAkhir < 75) {
                    $status = 'Remedial';
                    $jumlahRemedial++;
                } else {
                    $status = 'Belum Lengkap';
                    if ($nilaiAkhir !== null && $nilaiAkhir >= 75) {
                        $jumlahTuntas++;
                    } else {
                        $jumlahRemedial++;
                    }
                }

                if ($nilaiAkhir !== null) {
                    $kumpulanNilaiAkhir[] = $nilaiAkhir;
                }

                $row[] = $nilaiAkhir !== null ? $nilaiAkhir : '-';
                $row[] = $status;
                $row[] = (int) $keaktifanList->where('siswa_id', $s->id)->sum('poin');

                fputcsv($file, $row, ';');
            }

            // Footer & Ringkasan Statistik Kelas
            fputcsv($file, [], ';');
            $rataNilaiKelas = count($kumpulanNilaiAkhir) > 0 ? round(array_sum($kumpulanNilaiAkhir) / count($kumpulanNilaiAkhir), 1) : '-';
            $nilaiTertinggi = count($kumpulanNilaiAkhir) > 0 ? max($kumpulanNilaiAkhir) : '-';
            $nilaiTerendah = count($kumpulanNilaiAkhir) > 0 ? min($kumpulanNilaiAkhir) : '-';
            $totalSemuaSiswa = $siswaList->count();
            $pctLulus = $totalSemuaSiswa > 0 ? round(($jumlahTuntas / $totalSemuaSiswa) * 100, 1) . '%' : '0%';

            fputcsv($file, ['RINGKASAN STATISTIK KELAS:'], ';');
            fputcsv($file, ['Rata-rata Nilai Akhir Kelas : ' . $rataNilaiKelas], ';');
            fputcsv($file, ['Nilai Akhir Tertinggi       : ' . $nilaiTertinggi], ';');
            fputcsv($file, ['Nilai Akhir Terendah        : ' . $nilaiTerendah], ';');
            fputcsv($file, ['Jumlah Siswa Tuntas (>= 75) : ' . $jumlahTuntas . ' Siswa'], ';');
            fputcsv($file, ['Jumlah Siswa Remedial       : ' . $jumlahRemedial . ' Siswa'], ';');
            fputcsv($file, ['Persentase Kelulusan Kelas  : ' . $pctLulus], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updatePengaturanNilai(Request $request)
    {
        $request->validate([
            'header_tugas'        => 'required|string|max:150',
            'bobot_tugas'         => 'required|integer|min:0|max:100',
            'header_kuis'         => 'required|string|max:150',
            'bobot_kuis'          => 'required|integer|min:0|max:100',
            'header_manual'       => 'required|string|max:150',
            'bobot_manual'        => 'nullable|integer|min:0|max:100',
            'alias_tugas'         => 'nullable|array',
            'alias_kuis'          => 'nullable|array',
            'kategori_kustom'     => 'nullable|array',
            'kategori_kustom.*.header'      => 'nullable|string|max:150',
            'kategori_kustom.*.bobot'       => 'nullable|integer|min:0|max:100',
            'kategori_kustom.*.pakai_bobot' => 'nullable',
        ]);

        // Proses kategori kustom dari request
        $kategoriKustom = [];
        if ($request->has('kategori_kustom') && is_array($request->input('kategori_kustom'))) {
            foreach ($request->input('kategori_kustom') as $idx => $kat) {
                $headerKat = trim($kat['header'] ?? '');
                if (!empty($headerKat)) {
                    $kategoriKustom[] = [
                        'header'      => $headerKat,
                        'bobot'       => (int) ($kat['bobot'] ?? 0),
                        'pakai_bobot' => isset($kat['pakai_bobot']) && $kat['pakai_bobot'] == '1',
                    ];
                }
            }
        }

        $settings = PengaturanNilai::getSettings();
        $settings->update([
            'header_tugas'       => $request->input('header_tugas'),
            'bobot_tugas'        => (int) $request->input('bobot_tugas'),
            'pakai_bobot_tugas'  => $request->has('pakai_bobot_tugas') ? (bool) $request->input('pakai_bobot_tugas') : false,
            'header_kuis'        => $request->input('header_kuis'),
            'bobot_kuis'         => (int) $request->input('bobot_kuis'),
            'pakai_bobot_kuis'   => $request->has('pakai_bobot_kuis') ? (bool) $request->input('pakai_bobot_kuis') : false,
            'header_manual'      => $request->input('header_manual'),
            'bobot_manual'       => (int) $request->input('bobot_manual', 0),
            'pakai_bobot_manual' => $request->has('pakai_bobot_manual') ? (bool) $request->input('pakai_bobot_manual') : false,
            'alias_tugas'        => $request->input('alias_tugas', []),
            'alias_kuis'         => $request->input('alias_kuis', []),
            'kategori_kustom'    => $kategoriKustom,
        ]);

        // Update judul tugas langsung jika diisi
        if ($request->has('judul_tugas') && is_array($request->input('judul_tugas'))) {
            foreach ($request->input('judul_tugas') as $tId => $judulBaru) {
                if (!empty($judulBaru)) {
                    Tugas::where('id', $tId)->update(['judul' => trim($judulBaru)]);
                }
            }
        }

        // Update judul kuis langsung jika diisi
        if ($request->has('judul_kuis') && is_array($request->input('judul_kuis'))) {
            foreach ($request->input('judul_kuis') as $kId => $judulBaru) {
                if (!empty($judulBaru)) {
                    Kuis::where('id', $kId)->update(['judul' => trim($judulBaru)]);
                }
            }
        }

        return redirect()->route('admin.administrasi', ['tab' => 'nilai'])->with('success', 'Pengaturan header tabel dan bobot penilaian berhasil diperbarui.');
    }
}
