<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JawabanKuis;
use App\Models\Keaktifan;
use App\Models\KolomPenilaian;
use App\Models\Kuis;
use App\Models\NilaiSiswaKolom;
use App\Models\PengumpulanTugas;
use App\Models\Presensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /**
     * Menampilkan dashboard Nilai Saya (Sesuai Figma: Nilai Saya — Dashboard.png & Pilih Nama.png)
     */
    public function index(Request $request)
    {
        $allStudents = Siswa::orderBy('nama')->get();
        $daftarRombel = Rombel::orderBy('nama')->pluck('nama');
        if ($daftarRombel->isEmpty()) {
            $daftarRombel = Siswa::whereNotNull('rombel')->distinct()->pluck('rombel');
        }

        $siswaId = $request->query('siswa_id');
        $showPilihModal = false;
        $activeSiswa = null;

        if ($siswaId) {
            $activeSiswa = Siswa::find($siswaId);
            if ($activeSiswa) {
                session(['active_siswa_id' => $activeSiswa->id]);
            }
        } elseif (session()->has('active_siswa_id')) {
            $activeSiswa = Siswa::find(session('active_siswa_id'));
        }

        // Tampilkan modal pilihan nama / identitas jika parameter siswa_id tidak disertakan dan belum ada siswa aktif di session
        if (!$request->has('siswa_id') && !session()->has('active_siswa_id')) {
            $showPilihModal = true;
        }

        // Jika tidak ada ID siswa di parameter atau session, ambil siswa pertama sebagai default latar belakang
        if (!$activeSiswa && $allStudents->isNotEmpty()) {
            $activeSiswa = $allStudents->first();
        }

        $rataTugas = 0;
        $rataKuis = 0;
        $totalKeaktifan = 0;
        $kehadiranStats = [
            'persentase' => 100,
            'keterangan' => 'Sangat Baik',
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpa' => 0,
        ];

        $rekapTugas = collect();
        $rekapKuis = collect();

        if ($activeSiswa) {
            // 1. REKAP & RATA-RATA NILAI TUGAS
            $semuaTugas = Tugas::orderBy('deadline', 'desc')->get();
            $pengumpulanSiswa = PengumpulanTugas::where('siswa_id', $activeSiswa->id)->get()->keyBy('tugas_id');
            $skorTugasList = [];

            foreach ($semuaTugas as $t) {
                $sub = $pengumpulanSiswa->get($t->id);
                $skor = $sub ? $sub->skor : null;
                $statusKelulusan = 'Belum Mengumpulkan';

                if ($sub) {
                    if ($skor !== null) {
                        $skorTugasList[] = $skor;
                        $statusKelulusan = $skor >= 75 ? 'Lulus KKM' : 'Belum Lulus';
                    } else {
                        $statusKelulusan = 'Menunggu Penilaian';
                    }
                }

                $rekapTugas->push([
                    'id' => $t->id,
                    'judul' => $t->judul,
                    'tanggal' => $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('d M Y') : 'Terbuka',
                    'skor' => $skor,
                    'status' => $statusKelulusan,
                    'is_lulus' => $skor !== null ? ($skor >= 75) : null,
                ]);
            }

            $rataTugas = count($skorTugasList) > 0 ? round(array_sum($skorTugasList) / count($skorTugasList), 1) : 0;

            // 2. REKAP & RATA-RATA NILAI KUIS & UJIAN
            $semuaKuis = Kuis::with('soalKuis')->orderBy('id', 'desc')->get();
            $skorKuisList = [];

            foreach ($semuaKuis as $k) {
                $jawabanList = JawabanKuis::where('kuis_id', $k->id)->where('siswa_id', $activeSiswa->id)->get();
                $sudahDikerjakan = $jawabanList->isNotEmpty();
                $totalSkorKuis = null;
                $isDirahasiakan = ($k->tipe === 'ujian' && !$k->tampilkan_nilai);
                $kkmKuis = $k->kkm ?? 75;
                $statusKelulusan = 'Belum Dikerjakan';

                if ($sudahDikerjakan) {
                    $totalSkorKuis = $jawabanList->sum('skor');
                    if (!$isDirahasiakan) {
                        $skorKuisList[] = $totalSkorKuis;
                        $statusKelulusan = $totalSkorKuis >= $kkmKuis ? 'Lulus KKM' : 'Belum Lulus';
                    } else {
                        $statusKelulusan = 'Dirahasiakan Pengawas';
                    }
                }

                $rekapKuis->push([
                    'id'              => $k->id,
                    'tipe'            => $k->tipe ?? 'kuis',
                    'judul'           => $k->judul,
                    'tanggal'         => $k->waktu_mulai ? \Carbon\Carbon::parse($k->waktu_mulai)->format('d M Y') : 'Aktif',
                    'kkm'             => $kkmKuis,
                    'skor'            => $isDirahasiakan ? null : $totalSkorKuis,
                    'is_dirahasiakan' => $isDirahasiakan,
                    'status'          => $statusKelulusan,
                    'is_lulus'        => (!$isDirahasiakan && $totalSkorKuis !== null) ? ($totalSkorKuis >= $kkmKuis) : null,
                ]);
            }

            $rataKuis = count($skorKuisList) > 0 ? round(array_sum($skorKuisList) / count($skorKuisList), 1) : 0;

            // =========================================================================
            // 3. SPREADSHEET BUKU NILAI & STATUS PENGERJAAN SAYA (FORMAT GARIS EXCEL)
            // =========================================================================
            $bukuNilaiExcelSiswa = collect();
            $itemNumber = 1;

            $summaryStatus = [
                'total'    => 0,
                'tuntas'   => 0,
                'remedial' => 0,
                'belum'    => 0,
                'menunggu' => 0,
            ];

            // Tambahkan Seluruh Tugas
            foreach ($semuaTugas as $idx => $t) {
                $sub = $pengumpulanSiswa->get($t->id);
                $skor = $sub ? $sub->skor : null;
                $statusKey = 'belum';
                $statusLabel = 'Belum Dikerjakan';

                if ($sub) {
                    if ($skor !== null) {
                        if ($skor >= 75) {
                            $statusKey = 'tuntas';
                            $statusLabel = 'Tuntas (Lulus KKM)';
                            $summaryStatus['tuntas']++;
                        } else {
                            $statusKey = 'remedial';
                            $statusLabel = 'Di Bawah KKM (Remedial)';
                            $summaryStatus['remedial']++;
                        }
                    } else {
                        $statusKey = 'menunggu';
                        $statusLabel = 'Menunggu Penilaian Guru';
                        $summaryStatus['menunggu']++;
                    }
                } else {
                    $summaryStatus['belum']++;
                }

                $summaryStatus['total']++;

                $bukuNilaiExcelSiswa->push([
                    'no'           => $itemNumber++,
                    'kode'         => 'TGS-' . str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
                    'kategori'     => 'Tugas',
                    'judul'        => $t->judul,
                    'deadline'     => $t->deadline ? \Carbon\Carbon::parse($t->deadline)->format('d M Y') : 'Terbuka',
                    'kkm'          => 75,
                    'skor'         => $skor,
                    'status_key'   => $statusKey,
                    'status_label' => $statusLabel,
                    'action_url'   => route('siswa.tugas'),
                    'action_label' => $statusKey === 'belum' ? 'Kumpulkan Tugas' : 'Lihat Detail',
                ]);
            }

            // Tambahkan Seluruh Kuis & Ujian
            foreach ($semuaKuis as $idx => $k) {
                $jawabans = JawabanKuis::where('kuis_id', $k->id)->where('siswa_id', $activeSiswa->id)->get();
                $sudah = $jawabans->isNotEmpty();
                $skorK = $sudah ? $jawabans->sum('skor') : null;
                $isDirahasiakan = ($k->tipe === 'ujian' && !$k->tampilkan_nilai);
                $kkmKuis = $k->kkm ?? 75;

                $statusKey = 'belum';
                $statusLabel = 'Belum Dikerjakan';

                if ($sudah) {
                    if ($isDirahasiakan) {
                        $statusKey = 'dirahasiakan';
                        $statusLabel = 'Dirahasiakan Pengawas';
                        $summaryStatus['menunggu']++;
                    } elseif ($skorK !== null) {
                        if ($skorK >= $kkmKuis) {
                            $statusKey = 'tuntas';
                            $statusLabel = 'Tuntas (Lulus KKM)';
                            $summaryStatus['tuntas']++;
                        } else {
                            $statusKey = 'remedial';
                            $statusLabel = 'Di Bawah KKM (Remedial)';
                            $summaryStatus['remedial']++;
                        }
                    }
                } else {
                    $summaryStatus['belum']++;
                }

                $summaryStatus['total']++;
                $labelTipe = ($k->tipe === 'ujian') ? 'Ujian' : 'Kuis';
                $prefixKode = ($k->tipe === 'ujian') ? 'UJN-' : 'KIS-';

                $bukuNilaiExcelSiswa->push([
                    'no'              => $itemNumber++,
                    'kode'            => $prefixKode . str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
                    'kategori'        => $labelTipe,
                    'judul'           => $k->judul,
                    'deadline'        => $k->waktu_mulai ? \Carbon\Carbon::parse($k->waktu_mulai)->format('d M Y') : 'Aktif',
                    'kkm'             => $kkmKuis,
                    'skor'            => $isDirahasiakan ? null : $skorK,
                    'is_dirahasiakan' => $isDirahasiakan,
                    'status_key'      => $statusKey,
                    'status_label'    => $statusLabel,
                    'action_url'      => route('siswa.kuis.index'),
                    'action_label'    => $statusKey === 'belum' ? 'Ikuti ' . $labelTipe : 'Sudah Dikerjakan',
                ]);
            }

            // Tambahkan Seluruh Kolom Penilaian Tambahan (Tugas Buku / Manual)
            $semuaKolomKustom = KolomPenilaian::orderBy('urutan')->orderBy('id')->get();
            $nilaiKolomSiswa = NilaiSiswaKolom::where('siswa_id', $activeSiswa->id)->get()->keyBy('kolom_penilaian_id');

            foreach ($semuaKolomKustom as $idx => $kol) {
                if (!empty($kol->rombel) && $activeSiswa->rombel !== $kol->rombel) {
                    continue;
                }

                $entry = $nilaiKolomSiswa->get($kol->id);
                $statusCeklis = $entry ? $entry->status_ceklis : 'silang';
                $skorKolom = $entry ? $entry->skor : null;
                $isHanyaCeklis = ($kol->tipe_tampilan === 'hanya_ceklis');

                if ($statusCeklis === 'ceklis') {
                    $statusKey = 'tuntas';
                    $statusLabel = 'Tuntas';
                    $summaryStatus['tuntas']++;
                } elseif ($statusCeklis === 'kkm') {
                    $statusKey = 'remedial';
                    $statusLabel = 'Di Bawah KKM';
                    $summaryStatus['remedial']++;
                } else {
                    $statusKey = 'belum';
                    $statusLabel = 'Belum Selesai';
                    $summaryStatus['belum']++;
                }

                $summaryStatus['total']++;

                $bukuNilaiExcelSiswa->push([
                    'no'              => $itemNumber++,
                    'kode'            => 'BKU-' . str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
                    'kategori'        => ucfirst($kol->kategori ?? 'Buku'),
                    'judul'           => $kol->judul,
                    'deadline'        => 'Buku Catatan / Fisik',
                    'kkm'             => $kol->kkm ?? 75,
                    'skor'            => $isHanyaCeklis ? null : $skorKolom,
                    'is_hanya_ceklis' => $isHanyaCeklis,
                    'status_ceklis'   => $statusCeklis,
                    'status_key'      => $statusKey,
                    'status_label'    => $statusLabel,
                    'action_url'      => null,
                    'action_label'    => 'Tugas Buku Fisik',
                ]);
            }

            // 4. TOTAL POIN KEAKTIFAN
            $totalKeaktifan = (int) Keaktifan::where('siswa_id', $activeSiswa->id)->sum('poin');

            // 5. STATISTIK KEHADIRAN PRESENSI
            $presensiData = Presensi::where('siswa_id', $activeSiswa->id)->get();
            if ($presensiData->isNotEmpty()) {
                $hadir = $presensiData->where('status', 'hadir')->count();
                $izin = $presensiData->where('status', 'izin')->count();
                $sakit = $presensiData->where('status', 'sakit')->count();
                $alpa = $presensiData->where('status', 'alpa')->count();
                $total = $presensiData->count();
                $pct = $total > 0 ? round(($hadir / $total) * 100) : 100;

                $kehadiranStats = [
                    'persentase' => $pct,
                    'keterangan' => $pct >= 90 ? 'Sangat Baik' : ($pct >= 75 ? 'Baik' : 'Perlu Ditingkatkan'),
                    'hadir'      => $hadir,
                    'izin'       => $izin,
                    'sakit'      => $sakit,
                    'alpa'       => $alpa,
                ];
            } else {
                $kehadiranStats = [
                    'persentase' => 100,
                    'keterangan' => 'Belum Ada Presensi',
                    'hadir'      => 0,
                    'izin'       => 0,
                    'sakit'      => 0,
                    'alpa'       => 0,
                ];
            }
        } else {
            $bukuNilaiExcelSiswa = collect();
            $summaryStatus = [
                'total'    => 0,
                'tuntas'   => 0,
                'remedial' => 0,
                'belum'    => 0,
                'menunggu' => 0,
            ];
        }

        return view('siswa.nilai.index', [
            'showPilihModal'      => $showPilihModal,
            'activeSiswa'         => $activeSiswa,
            'allStudents'         => $allStudents,
            'daftarRombel'        => $daftarRombel,
            'rataTugas'           => $rataTugas,
            'rataKuis'            => $rataKuis,
            'totalKeaktifan'      => $totalKeaktifan,
            'kehadiranStats'      => $kehadiranStats,
            'rekapTugas'          => $rekapTugas,
            'rekapKuis'           => $rekapKuis,
            'bukuNilaiExcelSiswa' => $bukuNilaiExcelSiswa,
            'summaryStatus'       => $summaryStatus,
        ]);
    }
}
