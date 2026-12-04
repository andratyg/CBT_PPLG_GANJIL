<?php

namespace App\Services\Kuis;

use App\Models\SoalKuis;
use Illuminate\Support\Collection;

/**
 * Analisis butir soal klasik: tingkat kesukaran (p), daya pembeda (D), dan sebaran pengecoh.
 *
 * Kelompok atas/bawah memakai 27% bila peserta >= 20, dan dibagi dua bila lebih sedikit,
 * karena 27% dari kelas kecil hanya menyisakan satu-dua siswa per kelompok.
 */
class AnalisisButirSoal
{
    public const MIN_PESERTA_DAYA_PEMBEDA = 4;
    public const MIN_PESERTA_KELOMPOK_27 = 20;
    public const BATAS_PENGECOH_LEMAH = 5.0;

    private const HURUF = ['A', 'B', 'C', 'D'];

    /**
     * @param  iterable<mixed>  $soal     baris soal_kuis (model atau array): id, jenis_soal, pertanyaan, kunci_jawaban, bobot, pilihan_a..d
     * @param  iterable<mixed>  $jawaban  baris jawaban_kuis: siswa_id, soal_id, jawaban, skor
     */
    public function hitung(iterable $soal, iterable $jawaban): array
    {
        $soal = collect($soal)->values();
        $jawaban = collect($jawaban);

        $peringkat = $jawaban
            ->groupBy(fn ($j) => (int) data_get($j, 'siswa_id'))
            ->map(fn (Collection $baris, int $siswaId) => [
                'id' => $siswaId,
                'total' => $baris->sum(fn ($j) => (float) (data_get($j, 'skor') ?? 0)),
            ])
            ->values()
            ->sort(fn ($x, $y) => [$y['total'], $x['id']] <=> [$x['total'], $y['id']])
            ->values();

        $n = $peringkat->count();
        $k = $n >= self::MIN_PESERTA_KELOMPOK_27 ? (int) round($n * 0.27) : intdiv($n, 2);
        $bisaDayaPembeda = $n >= self::MIN_PESERTA_DAYA_PEMBEDA && $k >= 1;

        $kelompok = [
            'semua' => $peringkat->pluck('id')->all(),
            'atas' => $bisaDayaPembeda ? $peringkat->take($k)->pluck('id')->all() : [],
            'bawah' => $bisaDayaPembeda ? $peringkat->slice($n - $k)->pluck('id')->all() : [],
        ];

        $indeks = $jawaban
            ->groupBy(fn ($j) => (int) data_get($j, 'soal_id'))
            ->map(fn (Collection $baris) => $baris->keyBy(fn ($j) => (int) data_get($j, 'siswa_id')));

        // soal tanpa bobot mendapat bagian rata dari total 100, sama seperti saat penilaian
        $bobotBawaan = SoalKuis::bagiBobotRata($soal->count());

        $butir = $soal->map(function ($s, int $i) use ($indeks, $kelompok, $bisaDayaPembeda, $bobotBawaan) {
            $jawabanSoal = $indeks->get((int) data_get($s, 'id'), collect());

            $hasil = data_get($s, 'jenis_soal') === 'esai'
                ? $this->analisisEsai($s, $jawabanSoal, $kelompok, $bisaDayaPembeda, $bobotBawaan[$i])
                : $this->analisisPilihanGanda($s, $jawabanSoal, $kelompok, $bisaDayaPembeda);

            $hasil['kategori_p'] = $this->kategoriKesukaran($hasil['p']);
            $hasil['kategori_d'] = $this->kategoriDayaPembeda($hasil['d']);
            $hasil['rekomendasi'] = $this->rekomendasi($hasil, count($kelompok['semua']));

            return ['nomor' => $i + 1, 'id' => (int) data_get($s, 'id'), 'pertanyaan' => (string) data_get($s, 'pertanyaan')] + $hasil;
        })->all();

        return [
            'peserta' => $n,
            'ukuran_kelompok' => $bisaDayaPembeda ? $k : 0,
            'metode_kelompok' => $n >= self::MIN_PESERTA_KELOMPOK_27 ? '27%' : '50%',
            'bisa_daya_pembeda' => $bisaDayaPembeda,
            'butir' => $butir,
            'ringkasan' => $this->ringkasan($butir),
        ];
    }

    private function analisisPilihanGanda($s, Collection $jawabanSoal, array $kelompok, bool $bisaDayaPembeda): array
    {
        $kunci = strtoupper(trim((string) data_get($s, 'kunci_jawaban')));
        $hitung = fn (array $ids) => $this->hitungPilihan($jawabanSoal, $ids);

        $semua = $hitung($kelompok['semua']);
        $atas = $hitung($kelompok['atas']);
        $bawah = $hitung($kelompok['bawah']);
        $n = count($kelompok['semua']);
        $k = count($kelompok['atas']);

        $p = $n > 0 ? ($semua[$kunci] ?? 0) / $n : null;
        $d = $bisaDayaPembeda ? (($atas[$kunci] ?? 0) - ($bawah[$kunci] ?? 0)) / $k : null;

        $sebaran = [];
        foreach (self::HURUF as $huruf) {
            $jumlah = $semua[$huruf];
            $persen = $n > 0 ? $jumlah / $n * 100 : 0.0;
            $isKunci = $huruf === $kunci;

            $status = match (true) {
                $isKunci => 'kunci',
                $n === 0 => 'netral',
                // Pengecoh yang lebih menarik bagi siswa pintar daripada siswa lemah biasanya ambigu.
                $bisaDayaPembeda && $atas[$huruf] > $bawah[$huruf] => 'menyesatkan',
                $persen < self::BATAS_PENGECOH_LEMAH => 'lemah',
                default => 'berfungsi',
            };

            $sebaran[$huruf] = [
                'isi' => (string) data_get($s, 'pilihan_' . strtolower($huruf)),
                'jumlah' => $jumlah,
                'persen' => round($persen, 1),
                'atas' => $atas[$huruf],
                'bawah' => $bawah[$huruf],
                'status' => $status,
            ];
        }

        // Kunci patut dicek bila kelompok atas lebih memilih salah satu pengecoh daripada kunci.
        $kunciMeragukan = $bisaDayaPembeda && collect(self::HURUF)
            ->reject(fn ($h) => $h === $kunci)
            ->contains(fn ($h) => $atas[$h] > ($atas[$kunci] ?? 0));

        return [
            'jenis' => 'pilihan_ganda',
            'kunci' => $kunci,
            'p' => $p,
            'd' => $d,
            'sebaran' => $sebaran,
            'kosong' => $semua['kosong'],
            'pengecoh_lemah' => array_keys(array_filter($sebaran, fn ($x) => $x['status'] === 'lemah')),
            'pengecoh_menyesatkan' => array_keys(array_filter($sebaran, fn ($x) => $x['status'] === 'menyesatkan')),
            'kunci_meragukan' => $kunciMeragukan,
            'belum_dinilai' => 0,
        ];
    }

    /** @return array<string, int> jumlah pemilih per huruf + 'kosong' */
    private function hitungPilihan(Collection $jawabanSoal, array $siswaIds): array
    {
        $hitung = array_fill_keys([...self::HURUF, 'kosong'], 0);
        foreach ($siswaIds as $id) {
            $pilihan = strtoupper(trim((string) data_get($jawabanSoal->get($id), 'jawaban')));
            $hitung[in_array($pilihan, self::HURUF, true) ? $pilihan : 'kosong']++;
        }

        return $hitung;
    }

    private function analisisEsai($s, Collection $jawabanSoal, array $kelompok, bool $bisaDayaPembeda, float $bobotBawaan): array
    {
        $bobot = (float) (data_get($s, 'bobot') ?: $bobotBawaan);
        $skorKelompok = fn (array $ids) => collect($ids)
            ->map(fn ($id) => data_get($jawabanSoal->get($id), 'skor'))
            ->reject(fn ($skor) => $skor === null)
            ->map(fn ($skor) => min(1.0, max(0.0, (float) $skor / $bobot)));

        $semua = $skorKelompok($kelompok['semua']);
        $atas = $skorKelompok($kelompok['atas']);
        $bawah = $skorKelompok($kelompok['bawah']);
        $belumDinilai = count($kelompok['semua']) - $semua->count();

        // Daya pembeda esai baru jujur bila semua jawaban sudah dinilai.
        $d = ($bisaDayaPembeda && $belumDinilai === 0 && $atas->isNotEmpty() && $bawah->isNotEmpty())
            ? $atas->avg() - $bawah->avg()
            : null;

        return [
            'jenis' => 'esai',
            'kunci' => null,
            'p' => $semua->isNotEmpty() ? $semua->avg() : null,
            'd' => $d,
            'sebaran' => [],
            'kosong' => 0,
            'pengecoh_lemah' => [],
            'pengecoh_menyesatkan' => [],
            'kunci_meragukan' => false,
            'belum_dinilai' => $belumDinilai,
        ];
    }

    private function kategoriKesukaran(?float $p): ?string
    {
        return match (true) {
            $p === null => null,
            $p <= 0.30 => 'Sukar',
            $p <= 0.70 => 'Sedang',
            default => 'Mudah',
        };
    }

    private function kategoriDayaPembeda(?float $d): ?string
    {
        return match (true) {
            $d === null => null,
            $d < 0 => 'Negatif',
            $d < 0.20 => 'Jelek',
            $d < 0.30 => 'Cukup',
            $d < 0.40 => 'Baik',
            default => 'Sangat baik',
        };
    }

    /** @return array{label: string, nada: string, alasan: string} */
    private function rekomendasi(array $h, int $peserta): array
    {
        if ($h['d'] === null) {
            return ['label' => 'Tunggu data', 'nada' => 'netral', 'alasan' => match (true) {
                $peserta < self::MIN_PESERTA_DAYA_PEMBEDA => 'Daya pembeda butuh minimal ' . self::MIN_PESERTA_DAYA_PEMBEDA . ' peserta.',
                $h['belum_dinilai'] > 0 => "Masih ada {$h['belum_dinilai']} jawaban esai yang belum dinilai.",
                default => 'Data jawaban belum cukup.',
            }];
        }

        if ($h['kunci_meragukan']) {
            return ['label' => 'Cek kunci', 'nada' => 'buruk', 'alasan' => 'Siswa kelompok atas lebih banyak memilih pengecoh daripada kunci. Pastikan kunci jawabannya benar.'];
        }

        $pengecoh = $this->daftarHuruf($h['pengecoh_lemah']);

        return match (true) {
            $h['d'] < 0 => ['label' => 'Ganti soal', 'nada' => 'buruk', 'alasan' => 'Siswa kelompok bawah lebih sering benar daripada kelompok atas.'],
            $h['d'] < 0.20 => ['label' => 'Revisi', 'nada' => 'buruk', 'alasan' => 'Soal belum bisa membedakan siswa yang paham dan yang belum.'],
            $h['d'] < 0.30 => ['label' => 'Perbaiki', 'nada' => 'sedang', 'alasan' => $pengecoh
                ? "Daya pembeda masih cukup. Pengecoh {$pengecoh} hampir tidak dipilih."
                : 'Daya pembeda masih cukup. Perjelas redaksi soal atau pengecohnya.'],
            $pengecoh !== '' => ['label' => 'Pertahankan', 'nada' => 'baik', 'alasan' => "Soal sudah baik. Pengecoh {$pengecoh} bisa dibuat lebih meyakinkan."],
            default => ['label' => 'Pertahankan', 'nada' => 'baik', 'alasan' => 'Soal membedakan siswa dengan baik.'],
        };
    }

    private function daftarHuruf(array $huruf): string
    {
        return match (count($huruf)) {
            0 => '',
            1 => $huruf[0],
            default => implode(', ', array_slice($huruf, 0, -1)) . ' dan ' . end($huruf),
        };
    }

    private function ringkasan(array $butir): array
    {
        $koleksi = collect($butir);

        return [
            'mudah' => $koleksi->where('kategori_p', 'Mudah')->count(),
            'sedang' => $koleksi->where('kategori_p', 'Sedang')->count(),
            'sukar' => $koleksi->where('kategori_p', 'Sukar')->count(),
            'perlu_tindakan' => $koleksi->filter(fn ($b) => $b['rekomendasi']['nada'] === 'buruk')->count(),
            'perlu_perbaikan' => $koleksi->filter(fn ($b) => $b['rekomendasi']['nada'] === 'sedang')->count(),
        ];
    }
}
