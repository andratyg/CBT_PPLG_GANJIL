<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\JawabanKuis;
use App\Models\Keaktifan;
use App\Models\NilaiSiswaKolom;
use App\Models\PelanggaranKuis;
use App\Models\PengumpulanTugas;
use App\Models\Presensi;
use App\Models\Rombel;
use App\Models\SesiUjian;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yajra\DataTables\Facades\DataTables;

class MasterDataController extends Controller
{
    /**
     * Tampilkan halaman utama Data Master (dialihkan ke Administrasi & Data).
     */
    public function index(Request $request)
    {
        if ($request->query('tab') === 'bab') {
            return redirect()->route('admin.materi', ['tab' => 'bab']);
        }

        return redirect()->route('admin.administrasi', array_merge(['tab' => 'siswa'], $request->except(['tab'])));
    }

    /**
     * Endpoint DataTables Server-Side untuk Data Siswa.
     */
    public function dataSiswa(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('rombel')) {
            $query->where('rombel', $request->query('rombel'));
        }

        // Urutkan default berdasarkan abjad nama siswa (A-Z)
        if (!$request->has('order')) {
            $query->orderBy('nama', 'asc');
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('nis', function ($row) {
                return '<span class="font-semibold text-slate-800">' . e($row->nis) . '</span>';
            })
            ->editColumn('nama', function ($row) {
                return '<span class="font-bold text-slate-900">' . e($row->nama) . '</span>';
            })
            ->editColumn('rombel', function ($row) {
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">' . e($row->rombel) . '</span>';
            })
            ->editColumn('rayon', function ($row) {
                return '<span class="text-slate-600">' . e($row->rayon ?? '-') . '</span>';
            })
            ->addColumn('status_kode', function ($row) {
                // guru hanya melihat status kode akses, bukan kodenya
                if ($row->kodeAksesMasihNis()) {
                    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">Masih NIS</span>';
                }

                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah diganti</span>';
            })
            ->addColumn('aksi', function ($row) {
                $btnEdit = '<button type="button" onclick="openModalEditSiswa(' . $row->id . ', \'' . addslashes(e($row->nis)) . '\', \'' . addslashes(e($row->nama)) . '\', \'' . addslashes(e($row->rombel)) . '\', \'' . addslashes(e($row->rayon ?? '')) . '\')" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition cursor-pointer" title="Edit Siswa">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                </button>';

                $btnDelete = '<form action="' . route('admin.master.siswa.destroy', $row->id) . '" method="POST" class="inline" onsubmit="return confirm(\'Hapus data siswa ' . addslashes(e($row->nama)) . '? Presensi, pengumpulan tugas, jawaban kuis, dan poin keaktifan siswa ini juga akan terhapus.\')">
                    ' . csrf_field() . '
                    ' . method_field('DELETE') . '
                    <button type="submit" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Siswa">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </button>
                </form>';

                // tombol reset hanya muncul kalau siswa sudah mengganti kode aksesnya
                $btnReset = '';
                if (!$row->kodeAksesMasihNis()) {
                    $btnReset = '<form action="' . route('admin.master.siswa.reset-kode-akses', $row->id) . '" method="POST" class="inline" onsubmit="return confirm(\'Reset kode akses ' . addslashes(e($row->nama)) . ' supaya kembali menjadi NIS?\')">
                        ' . csrf_field() . '
                        <button type="submit" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg transition cursor-pointer" title="Reset kode akses ke NIS">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                            </svg>
                        </button>
                    </form>';
                }

                return '<div class="inline-flex items-center justify-end gap-1.5 w-full">' . $btnReset . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['nis', 'nama', 'rombel', 'rayon', 'status_kode', 'aksi'])
            ->make(true);
    }

    // ==========================================
    // CRUD DATA MASTER ROMBEL (KELAS)
    // ==========================================

    public function storeRombel(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:50|unique:rombel,nama',
        ], [
            'nama.required' => 'Nama rombel/kelas wajib diisi.',
            'nama.unique' => 'Rombel ini sudah terdaftar.',
        ]);

        $rombel = Rombel::create([
            'nama' => trim($validated['nama']),
        ]);

        return redirect()->route('admin.administrasi', ['tab' => 'siswa', 'rombel' => $rombel->nama])
            ->with('success', "Rombel {$rombel->nama} berhasil ditambahkan!");
    }

    // ==========================================
    // CRUD DATA MASTER SISWA
    // ==========================================

    public function storeSiswa(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|digits:8|unique:siswa,nis',
            'nama' => 'required|string|max:100',
            'rombel' => 'required|string|max:50',
            'rayon' => 'required|string|max:50',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits' => 'NIS harus berupa 8 digit angka (contoh: 12345678).',
            'nis.unique' => 'NIS sudah terdaftar untuk siswa lain.',
            'nama.required' => 'Nama siswa wajib diisi.',
            'rombel.required' => 'Rombel/Kelas wajib diisi.',
            'rayon.required' => 'Rayon siswa wajib diisi.',
        ]);

        // Pastikan rombel tersimpan di master rombel
        Rombel::firstOrCreate(['nama' => trim($validated['rombel'])]);

        $siswa = Siswa::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Siswa {$siswa->nama} berhasil ditambahkan!",
                'data' => $siswa,
            ]);
        }

        return redirect()->route('admin.administrasi', ['tab' => 'siswa', 'rombel' => $siswa->rombel])->with('success', "Siswa {$siswa->nama} berhasil ditambahkan!");
    }

    public function updateSiswa(Request $request, int $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nis' => 'required|digits:8|unique:siswa,nis,' . $id,
            'nama' => 'required|string|max:100',
            'rombel' => 'required|string|max:50',
            'rayon' => 'required|string|max:50',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.digits' => 'NIS harus berupa 8 digit angka (contoh: 12511245).',
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain.',
            'nama.required' => 'Nama siswa wajib diisi.',
            'rombel.required' => 'Rombel wajib diisi.',
            'rayon.required' => 'Rayon siswa wajib diisi.',
        ]);

        // Pastikan rombel tersimpan di master rombel
        Rombel::firstOrCreate(['nama' => trim($validated['rombel'])]);

        $siswa->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Data siswa {$siswa->nama} berhasil diperbarui!",
                'data' => $siswa,
            ]);
        }

        return redirect()->route('admin.administrasi', ['tab' => 'siswa'])->with('success', "Data siswa {$siswa->nama} berhasil diperbarui!");
    }

    /**
     * Reset kode akses siswa supaya kembali menjadi NIS (misalnya siswa lupa kodenya)
     */
    public function resetKodeAksesSiswa(int $id)
    {
        $siswa = Siswa::findOrFail($id);

        // kode akses kosong = kembali memakai NIS
        $siswa->kode_akses = null;
        $siswa->save();

        // tetap di rombel siswa itu supaya guru bisa langsung melihat statusnya
        return redirect()->route('admin.administrasi', ['tab' => 'siswa', 'rombel' => $siswa->rombel])
            ->with('success', "Kode akses {$siswa->nama} sudah dikembalikan menjadi NIS.");
    }

    /**
     * Hapus siswa beserta data yang terhubung dalam satu transaksi, supaya siswa
     * tidak terhapus setengah jalan bila salah satu tabel gagal diproses.
     */
    public function destroySiswa(int $id)
    {
        $siswa = Siswa::findOrFail($id);
        $nama = $siswa->nama;

        $berkasTugas = DB::transaction(function () use ($siswa) {
            $berkas = PengumpulanTugas::where('siswa_id', $siswa->id)
                ->whereNotNull('path_file')
                ->pluck('path_file')
                ->all();

            Presensi::where('siswa_id', $siswa->id)->delete();
            Keaktifan::where('siswa_id', $siswa->id)->delete();
            JawabanKuis::where('siswa_id', $siswa->id)->delete();
            PengumpulanTugas::where('siswa_id', $siswa->id)->delete();
            NilaiSiswaKolom::where('siswa_id', $siswa->id)->delete();
            PelanggaranKuis::where('siswa_id', $siswa->id)->delete();
            SesiUjian::where('siswa_id', $siswa->id)->delete();
            $siswa->delete();

            return $berkas;
        });

        // Berkas jawaban baru dihapus setelah transaksi berhasil, agar tidak hilang bila transaksi dibatalkan
        Storage::disk('public')->delete($berkasTugas);

        return redirect()->route('admin.administrasi', ['tab' => 'siswa'])
            ->with('success', "Data siswa {$nama} beserta presensi, tugas, jawaban kuis, dan poin keaktifannya berhasil dihapus.");
    }

    /**
     * Ekspor data siswa ke berkas Excel (.xlsx), mendukung filter rombel.
     */
    public function exportSiswaExcel(Request $request)
    {
        $selectedRombel = trim((string) $request->query('rombel', ''));

        $query = Siswa::query();
        if ($selectedRombel !== '') {
            $query->where('rombel', $selectedRombel);
        }

        $siswaList = $query->orderBy('rombel', 'asc')->orderBy('nama', 'asc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Siswa');

        // Judul & Info Ekspor
        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'DATA SISWA AKSARA WIKRAMA');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '0F172A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(24);

        $sheet->mergeCells('A2:E2');
        $labelRombel = $selectedRombel !== '' ? "Rombel: {$selectedRombel}" : 'Semua Rombel';
        $sheet->setCellValue('A2', "{$labelRombel} | Total: {$siswaList->count()} siswa | Diekspor: " . Carbon::now()->format('d/m/Y H:i'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['size' => 10, 'color' => ['rgb' => '475569']],
        ]);

        // Header Kolom (Row 4)
        $headers = ['NO', 'NIS', 'NAMA LENGKAP', 'ROMBEL', 'RAYON'];
        $cols = ['A', 'B', 'C', 'D', 'E'];
        foreach ($headers as $i => $text) {
            $sheet->setCellValue($cols[$i] . '4', $text);
        }
        $sheet->getStyle('A4:E4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(24);

        // Isi Data Siswa
        $row = 5;
        foreach ($siswaList as $idx => $s) {
            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->setCellValueExplicit('B' . $row, (string) ($s->nis ?? ''), DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $row, $s->nama ?? '');
            $sheet->setCellValue('D' . $row, $s->rombel ?? '');
            $sheet->setCellValue('E' . $row, $s->rayon ?? '');

            $rowStyle = [
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ];
            if ($idx % 2 === 1) {
                $rowStyle['fill'] = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']];
            }
            $sheet->getStyle("A{$row}:E{$row}")->applyFromArray($rowStyle);
            $sheet->getStyle("A{$row}:B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(20);
            $row++;
        }

        // Lebar Kolom
        $sheet->getColumnDimension('A')->setWidth(7);
        $sheet->getColumnDimension('B')->setWidth(16);
        $sheet->getColumnDimension('C')->setWidth(36);
        $sheet->getColumnDimension('D')->setWidth(18);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->freezePane('A5');

        $slugRombel = $selectedRombel !== '' ? '_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $selectedRombel) : '_Semua_Rombel';
        $fileName = 'Data_Siswa' . $slugRombel . '_' . Carbon::now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Unduh template Excel (.xlsx) untuk import data siswa.
     */
    public function templateSiswaExcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Siswa');

        $headers = ['NIS', 'NAMA', 'ROMBEL', 'RAYON'];
        $cols = ['A', 'B', 'C', 'D'];
        foreach ($headers as $i => $text) {
            $sheet->setCellValue($cols[$i] . '1', $text);
        }
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F766E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(24);

        // Contoh baris agar format langsung jelas
        $examples = [
            ['12409001', 'Contoh Nama Siswa 1', 'XI PPLG 1', 'Cicurug 1'],
            ['12409002', 'Contoh Nama Siswa 2', 'XI PPLG 1', 'Ciawi 2'],
        ];
        foreach ($examples as $idx => $ex) {
            $r = $idx + 2;
            $sheet->setCellValueExplicit('A' . $r, $ex[0], DataType::TYPE_STRING);
            $sheet->setCellValue('B' . $r, $ex[1]);
            $sheet->setCellValue('C' . $r, $ex[2]);
            $sheet->setCellValue('D' . $r, $ex[3]);
            $sheet->getStyle("A{$r}:D{$r}")->applyFromArray([
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']],
                ],
                'font' => ['italic' => true, 'color' => ['rgb' => '64748B']],
            ]);
            $sheet->getRowDimension($r)->setRowHeight(20);
        }

        $sheet->getColumnDimension('A')->setWidth(16);
        $sheet->getColumnDimension('B')->setWidth(32);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(18);

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'Template_Import_Data_Siswa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Impor data siswa secara massal dari berkas Excel (.xlsx, .xls) atau CSV.
     */
    public function importSiswaExcel(Request $request)
    {
        $request->validate([
            'file_excel'     => 'required|file|mimes:xlsx,xls,csv,txt|max:5120',
            'mode_duplikat'  => 'nullable|in:lewati,perbarui',
            'default_rombel' => 'nullable|string|max:50',
        ], [
            'file_excel.required' => 'Pilih berkas Excel (.xlsx, .xls, atau .csv) terlebih dahulu.',
            'file_excel.mimes'    => 'Format berkas harus berupa .xlsx, .xls, atau .csv.',
            'file_excel.max'      => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $modeDuplikat = $request->input('mode_duplikat', 'lewati');
        $defaultRombel = trim((string) $request->input('default_rombel', ''));

        try {
            $spreadsheet = IOFactory::load($request->file('file_excel')->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            return redirect()->route('admin.administrasi', ['tab' => 'siswa'])
                ->withErrors(['file_excel' => 'Gagal membaca berkas Excel. Pastikan berkas tidak rusak atau terproteksi kata sandi.']);
        }

        if (empty($rows)) {
            return redirect()->route('admin.administrasi', ['tab' => 'siswa'])
                ->withErrors(['file_excel' => 'Berkas Excel kosong dan tidak memiliki baris data.']);
        }

        // Deteksi otomatis baris header pada 15 baris pertama
        $headerRowIndex = null;
        $colMap = ['nis' => null, 'nama' => null, 'rombel' => null, 'rayon' => null];

        $maxScan = min(15, count($rows));
        for ($r = 0; $r < $maxScan; $r++) {
            $candidate = ['nis' => null, 'nama' => null, 'rombel' => null, 'rayon' => null];
            foreach ($rows[$r] as $colIdx => $cellVal) {
                $norm = strtolower(trim(preg_replace('/[^a-zA-Z0-9\s]/', ' ', (string) $cellVal)));
                $norm = preg_replace('/\s+/', ' ', $norm);

                if ($candidate['nis'] === null && in_array($norm, ['nis', 'nisn', 'nomor induk', 'no induk', 'nis siswa'], true)) {
                    $candidate['nis'] = $colIdx;
                } elseif ($candidate['nama'] === null && in_array($norm, ['nama', 'nama lengkap', 'nama siswa', 'nama peserta didik', 'siswa'], true)) {
                    $candidate['nama'] = $colIdx;
                } elseif ($candidate['rombel'] === null && in_array($norm, ['rombel', 'kelas', 'rombel kelas', 'nama rombel', 'nama kelas'], true)) {
                    $candidate['rombel'] = $colIdx;
                } elseif ($candidate['rayon'] === null && in_array($norm, ['rayon', 'asal rayon', 'rayon siswa'], true)) {
                    $candidate['rayon'] = $colIdx;
                }
            }

            if ($candidate['nama'] !== null && ($candidate['nis'] !== null || $candidate['rombel'] !== null)) {
                $headerRowIndex = $r;
                $colMap = $candidate;
                break;
            }
        }

        // Fallback jika file tidak memiliki baris header
        $startRow = $headerRowIndex !== null ? $headerRowIndex + 1 : 0;
        if ($headerRowIndex === null) {
            $firstRow = $rows[0] ?? [];
            $col0 = trim((string) ($firstRow[0] ?? ''));
            $col1 = trim((string) ($firstRow[1] ?? ''));
            // Jika kolom 0 adalah nomor urut (1-3 digit) dan kolom 1 adalah NIS (>= 4 digit)
            if (preg_match('/^\d{1,3}$/', $col0) && preg_match('/^\d{4,}$/', preg_replace('/\D/', '', $col1))) {
                $colMap = ['nis' => 1, 'nama' => 2, 'rombel' => 3, 'rayon' => 4];
            } else {
                $colMap = ['nis' => 0, 'nama' => 1, 'rombel' => 2, 'rayon' => 3];
            }
        }

        $ditambahkan = 0;
        $diperbarui = 0;
        $dilewati = 0;
        $warnings = [];

        DB::transaction(function () use (
            $rows,
            $startRow,
            $colMap,
            $modeDuplikat,
            $defaultRombel,
            &$ditambahkan,
            &$diperbarui,
            &$dilewati,
            &$warnings
        ) {
            $existingByNis = Siswa::all()->keyBy(fn($s) => trim((string) $s->nis));
            $rombelCache = Rombel::pluck('nama')->flip()->toArray();

            for ($i = $startRow; $i < count($rows); $i++) {
                $row = $rows[$i];
                $excelRowNum = $i + 1;

                // Lewati baris yang seluruh selnya kosong
                $nonEmpty = array_filter($row, fn($v) => trim((string) $v) !== '');
                if (empty($nonEmpty)) {
                    continue;
                }

                $rawNis = $colMap['nis'] !== null ? ($row[$colMap['nis']] ?? '') : '';
                $nis = trim((string) $rawNis);
                // Normalisasi jika Excel menyimpan angka dengan format desimal (misal 12409001.0)
                if (preg_match('/^\d+\.0+$/', $nis)) {
                    $nis = preg_replace('/\.0+$/', '', $nis);
                }
                $nis = preg_replace('/\s+/', '', $nis);

                $nama = $colMap['nama'] !== null ? trim((string) ($row[$colMap['nama']] ?? '')) : '';
                $rombel = $colMap['rombel'] !== null ? trim((string) ($row[$colMap['rombel']] ?? '')) : '';
                $rayon = $colMap['rayon'] !== null ? trim((string) ($row[$colMap['rayon']] ?? '')) : '';

                if ($rombel === '' && $defaultRombel !== '') {
                    $rombel = $defaultRombel;
                }

                // Lewati baris contoh template jika belum dihapus guru
                if (str_starts_with(strtolower($nama), 'contoh nama siswa')) {
                    continue;
                }

                if ($nis === '' || $nama === '') {
                    $dilewati++;
                    if (count($warnings) < 5) {
                        $warnings[] = "Baris {$excelRowNum}: NIS atau Nama kosong.";
                    }
                    continue;
                }

                if (strlen($nis) > 20) {
                    $dilewati++;
                    if (count($warnings) < 5) {
                        $warnings[] = "Baris {$excelRowNum} ({$nama}): NIS terlalu panjang (maks 20 karakter).";
                    }
                    continue;
                }

                if ($rombel === '') {
                    $dilewati++;
                    if (count($warnings) < 5) {
                        $warnings[] = "Baris {$excelRowNum} ({$nama}): Rombel kosong (isi kolom Rombel atau pilih Rombel Default).";
                    }
                    continue;
                }

                // Daftarkan rombel otomatis ke tabel master rombel jika belum ada
                if (!isset($rombelCache[$rombel])) {
                    Rombel::firstOrCreate(['nama' => $rombel]);
                    $rombelCache[$rombel] = true;
                }

                $existing = $existingByNis->get($nis);
                if ($existing) {
                    if ($modeDuplikat === 'perbarui') {
                        $existing->update([
                            'nama'   => mb_substr($nama, 0, 100),
                            'rombel' => mb_substr($rombel, 0, 50),
                            'rayon'  => $rayon !== '' ? mb_substr($rayon, 0, 50) : ($existing->rayon ?? '-'),
                        ]);
                        $diperbarui++;
                    } else {
                        $dilewati++;
                    }
                } else {
                    $created = Siswa::create([
                        'nis'    => $nis,
                        'nama'   => mb_substr($nama, 0, 100),
                        'rombel' => mb_substr($rombel, 0, 50),
                        'rayon'  => $rayon !== '' ? mb_substr($rayon, 0, 50) : '-',
                    ]);
                    $existingByNis->put($nis, $created);
                    $ditambahkan++;
                }
            }
        });

        $ringkasan = [];
        if ($ditambahkan > 0) $ringkasan[] = "{$ditambahkan} siswa ditambahkan";
        if ($diperbarui > 0) $ringkasan[] = "{$diperbarui} siswa diperbarui";
        if ($dilewati > 0) $ringkasan[] = "{$dilewati} baris dilewati";

        $pesan = empty($ringkasan)
            ? 'Tidak ada data siswa baru yang diproses dari berkas Excel.'
            : 'Import Excel selesai: ' . implode(', ', $ringkasan) . '.';

        $redirect = redirect()->route('admin.administrasi', array_filter([
            'tab' => 'siswa',
            'rombel' => $defaultRombel !== '' ? $defaultRombel : null,
        ]))->with('success', $pesan);

        if (!empty($warnings)) {
            $redirect->with('import_warnings', $warnings);
        }

        return $redirect;
    }

    // ==========================================
    // CRUD DATA MASTER GURU
    // ==========================================

    public function storeGuru(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:guru,email',
            'password' => 'required|string|min:6|max:255',
        ], [
            'nama.required' => 'Nama guru wajib diisi.',
            'email.required' => 'Email guru wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email guru sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal :min karakter.',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $guru = Guru::create($validated);

        return redirect()->route('admin.master', ['tab' => 'guru'])->with('success', "Data guru {$guru->nama} berhasil ditambahkan!");
    }

    public function updateGuru(Request $request, int $id)
    {
        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:guru,email,' . $id,
            'password' => 'nullable|string|min:6|max:255',
        ], [
            'nama.required' => 'Nama guru wajib diisi.',
            'email.required' => 'Email guru wajib diisi.',
            'email.unique' => 'Email sudah digunakan guru lain.',
            'password.min' => 'Password minimal :min karakter.',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $guru->update($validated);

        return redirect()->route('admin.master', ['tab' => 'guru'])->with('success', "Data guru {$guru->nama} berhasil diperbarui!");
    }

    public function destroyGuru(int $id)
    {
        $guru = Guru::findOrFail($id);
        $nama = $guru->nama;
        $guru->delete();

        return redirect()->route('admin.master', ['tab' => 'guru'])->with('success', "Data guru {$nama} berhasil dihapus.");
    }
}
