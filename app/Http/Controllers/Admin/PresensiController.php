<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pertemuan;
use App\Models\Presensi;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class PresensiController extends Controller
{
    /**
     * Halaman Dashboard Utama Admin Guru.
     */
    public function dashboard()
    {
        $totalPresensi = Presensi::count();
        $persenHadir = $totalPresensi > 0
            ? round(Presensi::where('status', 'hadir')->count() / $totalPresensi * 100, 1)
            : null;

        $rombelDb = \App\Models\Rombel::pluck('nama');
        $rombelSiswa = Siswa::whereNotNull('rombel')->where('rombel', '!=', '')->distinct()->pluck('rombel');

        // Tahun ajaran berganti tiap Juli: Juli–Desember = Ganjil, Januari–Juni = Genap.
        $now = Carbon::now();
        $tahunAwal = $now->month >= 7 ? $now->year : $now->year - 1;

        return view('admin.dashboard', [
            'totalSiswa' => Siswa::count(),
            'persenHadir' => $persenHadir,
            'totalPertemuan' => Pertemuan::count(),
            'pertemuanTerakhir' => Pertemuan::max('pertemuan_ke'),
            'totalMateri' => \App\Models\Materi::count(),
            'totalTugasAktif' => \App\Models\Tugas::where(fn ($q) => $q->whereNull('deadline')->orWhere('deadline', '>=', $now))->count(),
            'totalKuis' => \App\Models\Kuis::count(),
            'totalRombel' => $rombelDb->merge($rombelSiswa)->filter()->unique()->count(),
            'tahunAjaran' => $tahunAwal . '/' . ($tahunAwal + 1),
            'semester' => $now->month >= 7 ? 'Ganjil' : 'Genap',
        ]);
    }

    /**
     * Halaman Kelola Presensi Siswa (Berbasis Database & Multi-Rombel).
     */
    public function index(Request $request)
    {
        try {
            // Ambil daftar rombel unik dari master rombel dan tabel siswa
            $rombelsDb = \App\Models\Rombel::orderBy('nama')->pluck('nama');
            $siswaRombel = Siswa::whereNotNull('rombel')->where('rombel', '!=', '')->distinct()->pluck('rombel');
            $daftarRombel = $rombelsDb->merge($siswaRombel)->filter()->unique()->values();

            if ($daftarRombel->isEmpty()) {
                $daftarRombel = collect(['XI PPLG 1', 'XI PPLG 2']);
            }

            // Tentukan rombel aktif dari parameter URL (default ke rombel pertama)
            $activeRombel = $request->query('rombel', $daftarRombel->first());

            // Pastikan jika rombel baru belum punya siswa tapi dipilih lewat query, tetap masuk di list
            if (!$daftarRombel->contains($activeRombel)) {
                $daftarRombel->push($activeRombel);
            }

            // Ambil daftar pertemuan dari database (bisa kosong; guru membuatnya lewat Tambah Pertemuan)
            $daftarPertemuan = Pertemuan::orderBy('pertemuan_ke')->get();

            // Tentukan pertemuan aktif (null bila belum ada pertemuan sama sekali)
            $pertemuanId = $request->query('pertemuan_id', $daftarPertemuan->last()?->id);
            $activePertemuan = ($pertemuanId ? Pertemuan::find($pertemuanId) : null) ?? $daftarPertemuan->last();

            // Ambil siswa untuk rombel terpilih diurutkan otomatis sesuai abjad nama (A-Z)
            $siswaDb = Siswa::where('rombel', $activeRombel)->orderBy('nama', 'asc')->get();

            // Ambil presensi yang sudah tersimpan untuk pertemuan ini
            $presensiMap = $activePertemuan
                ? Presensi::where('pertemuan_id', $activePertemuan->id)
                    ->whereIn('siswa_id', $siswaDb->pluck('id'))
                    ->pluck('status', 'siswa_id')
                : collect();

            $daftarSiswa = [];
            foreach ($siswaDb as $index => $s) {
                $status = $presensiMap[$s->id] ?? 'hadir';
                $daftarSiswa[] = [
                    'id' => $s->id,
                    'no' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                    'nama' => $s->nama,
                    'nis' => $s->nis,
                    'rombel' => $s->rombel,
                    'rayon' => $s->rayon,
                    'status' => $status,
                    'keterangan' => isset($presensiMap[$s->id]) ? 'Tersimpan' : 'Belum diabsen',
                ];
            }

            // Ambil daftar rayon unik dari data siswa
            $daftarRayon = Siswa::whereNotNull('rayon')->where('rayon', '!=', '')->distinct()->orderBy('rayon')->pluck('rayon');
        } catch (\Throwable $e) {
            $daftarRombel = collect(['XI PPLG 1', 'XI PPLG 2']);
            $daftarRayon = collect([]);
            $activeRombel = 'XI PPLG 1';
            $daftarPertemuan = collect([]);
            $activePertemuan = null;
            $daftarSiswa = [];
        }

        return view('admin.presensi.dashboard', [
            'daftarRombel' => $daftarRombel,
            'daftarRayon' => $daftarRayon,
            'activeRombel' => $activeRombel,
            'daftarPertemuan' => $daftarPertemuan,
            'activePertemuan' => $activePertemuan,
            'daftarSiswa' => $daftarSiswa,
        ]);
    }

    /**
     * Simpan Presensi ke Database MySQL.
     * Validasi dipindahkan dari routes/web.php ke controller ini.
     */
    public function simpan(Request $request)
    {
        $request->validate([
            'pertemuan_id' => 'required|integer',
            'presensi' => 'required|array',
        ], [
            'pertemuan_id.required' => 'Pertemuan wajib dipilih.',
            'presensi.required' => 'Data presensi wajib diisi.',
        ]);

        $pertemuanId = $request->input('pertemuan_id');
        $presensiData = $request->input('presensi');

        foreach ($presensiData as $siswaId => $status) {
            Presensi::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'pertemuan_id' => $pertemuanId,
                ],
                [
                    'status' => $status,
                ]
            );
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data presensi berhasil disimpan ke database!',
                'count' => count($presensiData),
            ]);
        }

        return back()->with('success', 'Data presensi berhasil disimpan ke database!');
    }

    /**
     * Tambah Pertemuan Baru ke Database.
     * Validasi dipindahkan dari routes/web.php ke controller ini.
     */
    public function tambahPertemuan(Request $request)
    {
        $validated = $request->validate([
            'pertemuan_ke' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'topik' => 'required|string|max:200',
            'bab_id' => 'nullable|integer|exists:bab,id',
        ], [
            'pertemuan_ke.required' => 'Nomor pertemuan wajib diisi.',
            'tanggal.required' => 'Tanggal pertemuan wajib diisi.',
            'topik.required' => 'Topik/judul materi pertemuan wajib diisi.',
            'bab_id.exists' => 'BAB yang dipilih tidak ditemukan.',
        ]);

        // BAB boleh kosong; tidak lagi dibuatkan BAB bawaan secara otomatis
        $pertemuan = Pertemuan::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pertemuan ' . $pertemuan->pertemuan_ke . ' berhasil dibuat!',
                'data' => $pertemuan,
            ]);
        }

        return redirect()->route('admin.presensi', [
            'rombel' => $request->input('rombel', 'XI PPLG 1'),
            'pertemuan_id' => $pertemuan->id,
        ])->with('success', 'Pertemuan berhasil ditambahkan!');
    }

    /**
     * Ekspor Laporan Rekap Presensi Siswa ke Excel (.csv UTF-8 BOM).
     * Mendukung filter Rombel, Rayon, atau Semua, serta rentang tanggal.
     */
    public function exportExcel(Request $request)
    {
        $selectedRombel = $request->query('rombel', 'semua');
        $selectedRayon = $request->query('rayon', 'semua');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');
        $format = strtolower($request->query('format', 'xlsx')); // 'xlsx' (default) or 'csv'

        // 1. Query Siswa Terfilter
        $siswaQuery = Siswa::query()->orderBy('nama', 'asc');

        if (!empty($selectedRombel) && $selectedRombel !== 'semua') {
            $siswaQuery->where('rombel', $selectedRombel);
        }
        if (!empty($selectedRayon) && $selectedRayon !== 'semua') {
            $siswaQuery->where('rayon', $selectedRayon);
        }

        $siswaList = $siswaQuery->get();

        // 2. Query Pertemuan sesuai Rentang Tanggal
        $pertemuanQuery = Pertemuan::orderBy('pertemuan_ke', 'asc')->orderBy('tanggal', 'asc');
        if (!empty($tanggalMulai)) {
            $pertemuanQuery->whereDate('tanggal', '>=', $tanggalMulai);
        }
        if (!empty($tanggalSelesai)) {
            $pertemuanQuery->whereDate('tanggal', '<=', $tanggalSelesai);
        }
        $daftarPertemuan = $pertemuanQuery->get();

        // 3. Query Presensi Terkait
        $presensiList = Presensi::whereIn('siswa_id', $siswaList->pluck('id'))
            ->whereIn('pertemuan_id', $daftarPertemuan->pluck('id'))
            ->get();

        // Format nama berkas dinamis
        $filterPart = 'Semua_Siswa';
        if ($selectedRombel !== 'semua' && $selectedRayon !== 'semua') {
            $filterPart = 'Rombel_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $selectedRombel) . '_Rayon_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $selectedRayon);
        } elseif ($selectedRombel !== 'semua') {
            $filterPart = 'Rombel_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $selectedRombel);
        } elseif ($selectedRayon !== 'semua') {
            $filterPart = 'Rayon_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $selectedRayon);
        }

        $datePart = 'Semua_Pertemuan';
        if (!empty($tanggalMulai) && !empty($tanggalSelesai)) {
            $datePart = $tanggalMulai . '_sd_' . $tanggalSelesai;
        } elseif (!empty($tanggalMulai)) {
            $datePart = 'Mulai_' . $tanggalMulai;
        } elseif (!empty($tanggalSelesai)) {
            $datePart = 'Sampai_' . $tanggalSelesai;
        }

        Carbon::setLocale('id');

        // Rombel & Rayon label
        $rombelLabel = (!empty($selectedRombel) && $selectedRombel !== 'semua') ? $selectedRombel : 'Semua Rombel (Kelas)';
        $rayonLabel = (!empty($selectedRayon) && $selectedRayon !== 'semua') ? $selectedRayon : 'Semua Rayon';

        // Rentang tanggal label
        if (!empty($tanggalMulai) && !empty($tanggalSelesai)) {
            $periodeLabel = Carbon::parse($tanggalMulai)->translatedFormat('d F Y') . ' s/d ' . Carbon::parse($tanggalSelesai)->translatedFormat('d F Y');
        } elseif (!empty($tanggalMulai)) {
            $periodeLabel = 'Mulai ' . Carbon::parse($tanggalMulai)->translatedFormat('d F Y') . ' s/d Sekarang';
        } elseif (!empty($tanggalSelesai)) {
            $periodeLabel = 'Awal Pertemuan s/d ' . Carbon::parse($tanggalSelesai)->translatedFormat('d F Y');
        } else {
            $periodeLabel = 'Seluruh Pertemuan (Semua Tanggal)';
        }

        $waktuCetak = Carbon::now()->translatedFormat('l, d F Y - H:i') . ' WIB';

        // =========================================================================
        // OPS 1: EXCEL MURNI (.XLSX) - AUTO-FIT WIDTH, WARNA, BORDER & STYLING LENGKAP
        // =========================================================================
        if ($format === 'xlsx') {
            $filename = 'Rekap_Presensi_' . $filterPart . '_' . $datePart . '_' . date('d-m-Y_His') . '.xlsx';
            
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Rekap Presensi');

            // 1. Header Judul Dokumen
            $sheet->setCellValue('A1', 'LAPORAN REKAPITULASI PRESENSI & KEHADIRAN SISWA');
            $sheet->setCellValue('A2', 'KONSENTRASI KEAHLIAN PENGEMBANGAN PERANGKAT LUNAK & GIM (PPLG) — SMK WIKRAMA BOGOR');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('0B132B');
            $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('2563EB');

            // 2. Parameter Filter
            $sheet->setCellValue('A4', 'Rombel / Kelas');
            $sheet->setCellValue('B4', ': ' . $rombelLabel);
            $sheet->setCellValue('A5', 'Rayon');
            $sheet->setCellValue('B5', ': ' . $rayonLabel);
            $sheet->setCellValue('A6', 'Rentang Periode');
            $sheet->setCellValue('B6', ': ' . $periodeLabel);
            $sheet->setCellValue('A7', 'Total Pertemuan');
            $sheet->setCellValue('B7', ': ' . $daftarPertemuan->count() . ' Pertemuan Terdata');
            $sheet->setCellValue('A8', 'Total Siswa');
            $sheet->setCellValue('B8', ': ' . $siswaList->count() . ' Siswa Terdaftar');
            $sheet->setCellValue('A9', 'Waktu Ekspor');
            $sheet->setCellValue('B9', ': ' . $waktuCetak);
            $sheet->getStyle('A4:A9')->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('475569');
            $sheet->getStyle('B4:B9')->getFont()->setSize(9)->getColor()->setRGB('1E293B');

            // 3. Baris Header Tabel
            $headerRow = ['NO', 'NIS', 'NAMA SISWA', 'ROMBEL', 'RAYON'];
            foreach ($daftarPertemuan as $p) {
                $tglStr = $p->tanggal ? Carbon::parse($p->tanggal)->format('d/m/Y') : '-';
                $headerRow[] = 'P' . $p->pertemuan_ke . "\n(" . $tglStr . ')';
            }
            $headerRow[] = 'HADIR (H)';
            $headerRow[] = 'IZIN (I)';
            $headerRow[] = 'SAKIT (S)';
            $headerRow[] = 'ALPA (A)';
            $headerRow[] = 'DISP (D)';
            $headerRow[] = 'TOTAL PERTEMUAN';
            $headerRow[] = '% KEHADIRAN';
            $headerRow[] = 'PREDIKAT';

            $startTableIdx = 11;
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
            $sheet->getRowDimension($startTableIdx)->setRowHeight(30);

            // 4. Baris Data Siswa
            $currentRow = $startTableIdx + 1;
            $no = 1;
            $sumHadirSemua = 0; $sumIzinSemua = 0; $sumSakitSemua = 0; $sumAlpaSemua = 0; $sumDispSemua = 0; $sumPctSemua = 0;

            foreach ($siswaList as $s) {
                $sheet->setCellValue('A' . $currentRow, $no++);
                $sheet->setCellValueExplicit('B' . $currentRow, (string) ($s->nis ?? '-'), DataType::TYPE_STRING);
                $sheet->setCellValue('C' . $currentRow, strtoupper($s->nama));
                $sheet->setCellValue('D' . $currentRow, $s->rombel ?? '-');
                $sheet->setCellValue('E' . $currentRow, $s->rayon ?? '-');

                $colPertemuanIdx = 6;
                $cntH = 0; $cntI = 0; $cntS = 0; $cntA = 0; $cntD = 0;

                foreach ($daftarPertemuan as $p) {
                    $item = $presensiList->first(function ($pres) use ($s, $p) {
                        return $pres->siswa_id === $s->id && $pres->pertemuan_id === $p->id;
                    });

                    $status = $item ? strtolower($item->status) : null;
                    $stCode = '-';
                    if ($status === 'hadir') { $cntH++; $stCode = 'H'; }
                    elseif ($status === 'izin') { $cntI++; $stCode = 'I'; }
                    elseif ($status === 'sakit') { $cntS++; $stCode = 'S'; }
                    elseif ($status === 'alpa') { $cntA++; $stCode = 'A'; }
                    elseif ($status === 'dispensasi') { $cntD++; $stCode = 'D'; }

                    $cellPertemuan = Coordinate::stringFromColumnIndex($colPertemuanIdx) . $currentRow;
                    $sheet->setCellValue($cellPertemuan, $stCode);
                    $sheet->getStyle($cellPertemuan)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $colPertemuanIdx++;
                }

                $totalPertemuan = $daftarPertemuan->count();
                $pctVal = $totalPertemuan > 0 ? round(($cntH / $totalPertemuan) * 100, 1) : 0;
                $pct = $totalPertemuan > 0 ? $pctVal . '%' : '0%';

                if ($pctVal >= 90) { $predikat = 'Sangat Baik'; $pColor = '166534'; $pBg = 'DCFCE7'; }
                elseif ($pctVal >= 75) { $predikat = 'Baik'; $pColor = '1E40AF'; $pBg = 'DBEAFE'; }
                elseif ($pctVal >= 60) { $predikat = 'Cukup'; $pColor = '854D0E'; $pBg = 'FEF9C3'; }
                else { $predikat = 'Perlu Pembinaan'; $pColor = '991B1B'; $pBg = 'FEE2E2'; }

                $cIdx = $colPertemuanIdx;
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $cntH);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $cntI);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $cntS);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $cntA);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $cntD);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $totalPertemuan);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $currentRow, $pct);
                
                $predCell = Coordinate::stringFromColumnIndex($cIdx++) . $currentRow;
                $sheet->setCellValue($predCell, $predikat);
                $sheet->getStyle($predCell)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => $pColor], 'size' => 9],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $pBg]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Zebra striping
                $bgRow = ($currentRow % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
                $sheet->getStyle("A{$currentRow}:" . Coordinate::stringFromColumnIndex($colPertemuanIdx - 1) . $currentRow)
                    ->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bgRow);

                $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$currentRow}")->getFont()->setBold(true)->setSize(9);
                $sheet->getStyle("D{$currentRow}:E{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle(Coordinate::stringFromColumnIndex($colPertemuanIdx) . "{$currentRow}:" . Coordinate::stringFromColumnIndex($cIdx - 2) . "{$currentRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sumHadirSemua += $cntH;
                $sumIzinSemua += $cntI;
                $sumSakitSemua += $cntS;
                $sumAlpaSemua += $cntA;
                $sumDispSemua += $cntD;
                $sumPctSemua += $pctVal;

                $currentRow++;
            }

            // 5. Footer Total & Rata-rata Kelas
            $footerRow = $currentRow;
            $sheet->mergeCells("A{$footerRow}:E{$footerRow}");
            $sheet->setCellValue("A{$footerRow}", 'TOTAL & RATA-RATA KELAS');
            $sheet->getStyle("A{$footerRow}")->getFont()->setBold(true);
            $sheet->getStyle("A{$footerRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $cIdx = 6 + $daftarPertemuan->count();
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $sumHadirSemua);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $sumIzinSemua);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $sumSakitSemua);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $sumAlpaSemua);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $sumDispSemua);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $daftarPertemuan->count());
            
            $avgPct = $siswaList->count() > 0 ? round($sumPctSemua / $siswaList->count(), 1) . '%' : '0%';
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, $avgPct);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx++) . $footerRow, '');

            $sheet->getStyle("A{$footerRow}:{$maxColStr}{$footerRow}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 9],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle(Coordinate::stringFromColumnIndex(6 + $daftarPertemuan->count()) . "{$footerRow}:{$maxColStr}{$footerRow}")
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Garis border tabel data
            $sheet->getStyle("A{$startTableIdx}:{$maxColStr}{$footerRow}")
                ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('CBD5E1');

            // Catatan kode presensi
            $noteRow = $footerRow + 2;
            $sheet->setCellValue("A{$noteRow}", 'Keterangan Kode: H = Hadir | I = Izin | S = Sakit | A = Alpa | D = Dispensasi | - = Belum Ada Catatan');
            $sheet->getStyle("A{$noteRow}")->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('64748B');
            $sheet->setCellValue("A" . ($noteRow + 1), 'Kriteria Kehadiran: >= 90% (Sangat Baik) | >= 75% (Baik) | >= 60% (Cukup) | < 60% (Perlu Pembinaan)');
            $sheet->getStyle("A" . ($noteRow + 1))->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('64748B');

            // Auto-size seluruh kolom agar tidak ada teks terpotong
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
        $filename = 'Rekap_Presensi_' . $filterPart . '_' . $datePart . '_' . date('d-m-Y_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($siswaList, $daftarPertemuan, $presensiList, $rombelLabel, $rayonLabel, $periodeLabel, $waktuCetak) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputs($file, "sep=;\n");

            // Informasi Header Laporan (Dibuat dalam satu sel per baris agar Excel tidak memotong teks)
            fputcsv($file, ['LAPORAN REKAPITULASI PRESENSI & KEHADIRAN SISWA'], ';');
            fputcsv($file, ['KONSENTRASI KEAHLIAN PENGEMBANGAN PERANGKAT LUNAK & GIM (PPLG) - SMK WIKRAMA BOGOR'], ';');
            fputcsv($file, [], ';');
            fputcsv($file, ['PARAMETER FILTER & INFORMASI LAPORAN:'], ';');
            fputcsv($file, ['Rombel / Kelas : ' . $rombelLabel], ';');
            fputcsv($file, ['Rayon          : ' . $rayonLabel], ';');
            fputcsv($file, ['Rentang Periode: ' . $periodeLabel], ';');
            fputcsv($file, ['Total Pertemuan: ' . $daftarPertemuan->count() . ' Pertemuan Terdata | Total Siswa: ' . $siswaList->count() . ' Siswa'], ';');
            fputcsv($file, ['Waktu Unduh    : ' . $waktuCetak], ';');
            fputcsv($file, [], ';');

            // Header Tabel
            $headerRow = ['NO', 'NIS', 'NAMA SISWA', 'ROMBEL', 'RAYON'];
            foreach ($daftarPertemuan as $p) {
                $tglStr = $p->tanggal ? Carbon::parse($p->tanggal)->format('d/m/Y') : '-';
                $headerRow[] = 'P' . $p->pertemuan_ke . ' (' . $tglStr . ')';
            }
            $headerRow[] = 'HADIR (H)';
            $headerRow[] = 'IZIN (I)';
            $headerRow[] = 'SAKIT (S)';
            $headerRow[] = 'ALPA (A)';
            $headerRow[] = 'DISP (D)';
            $headerRow[] = 'TOTAL PERTEMUAN';
            $headerRow[] = '% KEHADIRAN';
            $headerRow[] = 'PREDIKAT';
            fputcsv($file, $headerRow, ';');

            // Data Siswa
            $no = 1;
            $sumHadirSemua = 0; $sumIzinSemua = 0; $sumSakitSemua = 0; $sumAlpaSemua = 0; $sumDispSemua = 0; $sumPctSemua = 0;

            foreach ($siswaList as $s) {
                $row = [
                    $no++,
                    $s->nis ?? '-', // Bersih tanpa tanda petik tunggal
                    strtoupper($s->nama),
                    $s->rombel ?? '-',
                    $s->rayon ?? '-',
                ];

                $cntH = 0; $cntI = 0; $cntS = 0; $cntA = 0; $cntD = 0;
                foreach ($daftarPertemuan as $p) {
                    $item = $presensiList->first(function ($pres) use ($s, $p) {
                        return $pres->siswa_id === $s->id && $pres->pertemuan_id === $p->id;
                    });

                    $status = $item ? strtolower($item->status) : null;
                    if ($status === 'hadir') { $cntH++; $row[] = 'H'; }
                    elseif ($status === 'izin') { $cntI++; $row[] = 'I'; }
                    elseif ($status === 'sakit') { $cntS++; $row[] = 'S'; }
                    elseif ($status === 'alpa') { $cntA++; $row[] = 'A'; }
                    elseif ($status === 'dispensasi') { $cntD++; $row[] = 'D'; }
                    else { $row[] = '-'; }
                }

                $totalPertemuan = $daftarPertemuan->count();
                $pctVal = $totalPertemuan > 0 ? round(($cntH / $totalPertemuan) * 100, 1) : 0;
                $pct = $totalPertemuan > 0 ? $pctVal . '%' : '0%';

                if ($pctVal >= 90) { $predikat = 'Sangat Baik'; }
                elseif ($pctVal >= 75) { $predikat = 'Baik'; }
                elseif ($pctVal >= 60) { $predikat = 'Cukup'; }
                else { $predikat = 'Perlu Pembinaan'; }

                $row[] = $cntH;
                $row[] = $cntI;
                $row[] = $cntS;
                $row[] = $cntA;
                $row[] = $cntD;
                $row[] = $totalPertemuan;
                $row[] = $pct;
                $row[] = $predikat;

                $sumHadirSemua += $cntH;
                $sumIzinSemua += $cntI;
                $sumSakitSemua += $cntS;
                $sumAlpaSemua += $cntA;
                $sumDispSemua += $cntD;
                $sumPctSemua += $pctVal;

                fputcsv($file, $row, ';');
            }

            // Footer Rekapitulasi
            fputcsv($file, [], ';');
            $avgPct = $siswaList->count() > 0 ? round($sumPctSemua / $siswaList->count(), 1) . '%' : '0%';
            $rekapRow = ['', '', 'TOTAL & RATA-RATA KELAS', '', ''];
            foreach ($daftarPertemuan as $p) {
                $rekapRow[] = '';
            }
            $rekapRow[] = $sumHadirSemua;
            $rekapRow[] = $sumIzinSemua;
            $rekapRow[] = $sumSakitSemua;
            $rekapRow[] = $sumAlpaSemua;
            $rekapRow[] = $sumDispSemua;
            $rekapRow[] = $daftarPertemuan->count();
            $rekapRow[] = $avgPct;
            $rekapRow[] = '';
            fputcsv($file, $rekapRow, ';');

            fputcsv($file, [], ';');
            fputcsv($file, ['Keterangan Kode Presensi: H = Hadir | I = Izin | S = Sakit | A = Alpa | D = Dispensasi | - = Belum Ada Catatan'], ';');
            fputcsv($file, ['Kriteria Kehadiran: >= 90% (Sangat Baik) | >= 75% (Baik) | >= 60% (Cukup) | < 60% (Perlu Pembinaan)'], ';');

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
