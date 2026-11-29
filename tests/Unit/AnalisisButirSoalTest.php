<?php

namespace Tests\Unit;

use App\Services\Kuis\AnalisisButirSoal;
use PHPUnit\Framework\TestCase;

class AnalisisButirSoalTest extends TestCase
{
    private AnalisisButirSoal $analisis;

    protected function setUp(): void
    {
        $this->analisis = new AnalisisButirSoal();
    }

    private function pg(int $id, string $kunci, int $bobot): array
    {
        return ['id' => $id, 'jenis_soal' => 'pilihan_ganda', 'pertanyaan' => "Soal {$id}", 'kunci_jawaban' => $kunci, 'bobot' => $bobot,
            'pilihan_a' => 'a', 'pilihan_b' => 'b', 'pilihan_c' => 'c', 'pilihan_d' => 'd'];
    }

    private function esai(int $id, int $bobot): array
    {
        return ['id' => $id, 'jenis_soal' => 'esai', 'pertanyaan' => "Esai {$id}", 'kunci_jawaban' => null, 'bobot' => $bobot];
    }

    /** Baris jawaban PG; skor mengikuti aturan aplikasi (benar = bobot, salah = 0). */
    private function jawabPg(int $siswa, int $soal, ?string $pilihan, string $kunci, int $bobot): array
    {
        return ['siswa_id' => $siswa, 'soal_id' => $soal, 'jawaban' => $pilihan, 'skor' => $pilihan === $kunci ? $bobot : 0];
    }

    private function jawabEsai(int $siswa, int $soal, ?int $skor): array
    {
        return ['siswa_id' => $siswa, 'soal_id' => $soal, 'jawaban' => 'uraian', 'skor' => $skor];
    }

    /**
     * 10 peserta → kelompok dibagi dua (5 atas, 5 bawah).
     * Peringkat total: s1 100, s2 90, s3 80, s4 70, s5 50, s6 50, s7 30, s8 20, s9 10, s10 0.
     * s5 dan s6 seri; s5 masuk kelompok atas karena id lebih kecil.
     */
    private function kelasSepuluhSiswa(): array
    {
        $pilihanPg = [1 => 'B', 2 => 'B', 3 => 'B', 4 => 'B', 5 => 'A', 6 => 'B', 7 => 'A', 8 => 'C', 9 => 'A', 10 => null];
        $skorEsai = [1 => 50, 2 => 40, 3 => 30, 4 => 20, 5 => 50, 6 => 0, 7 => 30, 8 => 20, 9 => 10, 10 => 0];

        $jawaban = [];
        foreach ($pilihanPg as $siswa => $pilihan) {
            $jawaban[] = $this->jawabPg($siswa, 1, $pilihan, 'B', 50);
            $jawaban[] = $this->jawabEsai($siswa, 2, $skorEsai[$siswa]);
        }

        return $this->analisis->hitung([$this->pg(1, 'B', 50), $this->esai(2, 50)], $jawaban);
    }

    public function test_tingkat_kesukaran_dan_daya_pembeda_pilihan_ganda(): void
    {
        $hasil = $this->kelasSepuluhSiswa();
        $pg = $hasil['butir'][0];

        $this->assertSame(10, $hasil['peserta']);
        $this->assertSame(5, $hasil['ukuran_kelompok']);
        $this->assertSame('50%', $hasil['metode_kelompok']);

        // 5 dari 10 menjawab B.
        $this->assertEqualsWithDelta(0.5, $pg['p'], 1e-9);
        $this->assertSame('Sedang', $pg['kategori_p']);

        // Atas: s1–s4 benar (4/5). Bawah: hanya s6 benar (1/5). D = 0,8 − 0,2.
        $this->assertEqualsWithDelta(0.6, $pg['d'], 1e-9);
        $this->assertSame('Sangat baik', $pg['kategori_d']);
    }

    public function test_sebaran_jawaban_dan_status_pengecoh(): void
    {
        $pg = $this->kelasSepuluhSiswa()['butir'][0];

        $this->assertSame([3, 5, 1, 0], array_column($pg['sebaran'], 'jumlah'));
        $this->assertSame([30.0, 50.0, 10.0, 0.0], array_column($pg['sebaran'], 'persen'));
        $this->assertSame(1, $pg['kosong']);

        $this->assertSame('kunci', $pg['sebaran']['B']['status']);
        $this->assertSame('berfungsi', $pg['sebaran']['A']['status']);   // atas 1, bawah 2
        $this->assertSame('berfungsi', $pg['sebaran']['C']['status']);
        $this->assertSame('lemah', $pg['sebaran']['D']['status']);        // 0% pemilih
        $this->assertSame(['D'], $pg['pengecoh_lemah']);

        $this->assertSame('Pertahankan', $pg['rekomendasi']['label']);
        $this->assertStringContainsString('Pengecoh D', $pg['rekomendasi']['alasan']);
    }

    public function test_esai_memakai_rata_rata_skor_dibagi_bobot(): void
    {
        $esai = $this->kelasSepuluhSiswa()['butir'][1];

        // Rata-rata skor 25 dari bobot 50.
        $this->assertEqualsWithDelta(0.5, $esai['p'], 1e-9);
        // Atas (s1–s5): 190/250 = 0,76. Bawah (s6–s10): 60/250 = 0,24.
        $this->assertEqualsWithDelta(0.52, $esai['d'], 1e-9);
        $this->assertSame([], $esai['sebaran']);
    }

    public function test_kunci_meragukan_bila_kelompok_atas_memilih_pengecoh(): void
    {
        // Kunci tersimpan A, padahal siswa terbaik memilih C. Peringkat ditentukan soal esai.
        $soal = [$this->pg(1, 'A', 10), $this->esai(2, 50)];
        $jawaban = [
            $this->jawabPg(1, 1, 'C', 'A', 10), $this->jawabEsai(1, 2, 50),
            $this->jawabPg(2, 1, 'C', 'A', 10), $this->jawabEsai(2, 2, 45),
            $this->jawabPg(3, 1, 'A', 'A', 10), $this->jawabEsai(3, 2, 5),
            $this->jawabPg(4, 1, 'A', 'A', 10), $this->jawabEsai(4, 2, 0),
        ];

        $pg = $this->analisis->hitung($soal, $jawaban)['butir'][0];

        $this->assertEqualsWithDelta(-1.0, $pg['d'], 1e-9);
        $this->assertSame('Negatif', $pg['kategori_d']);
        $this->assertTrue($pg['kunci_meragukan']);
        $this->assertSame('menyesatkan', $pg['sebaran']['C']['status']);
        $this->assertSame('Cek kunci', $pg['rekomendasi']['label']);
    }

    public function test_peserta_kurang_dari_empat_belum_ada_daya_pembeda(): void
    {
        $hasil = $this->analisis->hitung([$this->pg(1, 'A', 100)], [
            $this->jawabPg(1, 1, 'A', 'A', 100),
            $this->jawabPg(2, 1, 'B', 'A', 100),
            $this->jawabPg(3, 1, 'A', 'A', 100),
        ]);
        $pg = $hasil['butir'][0];

        $this->assertFalse($hasil['bisa_daya_pembeda']);
        $this->assertEqualsWithDelta(2 / 3, $pg['p'], 1e-9);
        $this->assertNull($pg['d']);
        $this->assertSame('Tunggu data', $pg['rekomendasi']['label']);
        $this->assertStringContainsString('minimal 4 peserta', $pg['rekomendasi']['alasan']);
    }

    public function test_esai_yang_belum_dinilai_menunda_daya_pembeda(): void
    {
        $esai = $this->analisis->hitung([$this->esai(1, 100)], [
            $this->jawabEsai(1, 1, 90),
            $this->jawabEsai(2, 1, 70),
            $this->jawabEsai(3, 1, null),
            $this->jawabEsai(4, 1, 20),
        ])['butir'][0];

        $this->assertSame(1, $esai['belum_dinilai']);
        $this->assertEqualsWithDelta(0.6, $esai['p'], 1e-9); // (0,9 + 0,7 + 0,2) / 3
        $this->assertNull($esai['d']);
        $this->assertStringContainsString('1 jawaban esai yang belum dinilai', $esai['rekomendasi']['alasan']);
    }

    public function test_kelas_besar_memakai_kelompok_27_persen(): void
    {
        $jawaban = [];
        foreach (range(1, 22) as $siswa) {
            $jawaban[] = $this->jawabPg($siswa, 1, $siswa <= 11 ? 'A' : 'B', 'A', 100);
        }

        $hasil = $this->analisis->hitung([$this->pg(1, 'A', 100)], $jawaban);

        $this->assertSame('27%', $hasil['metode_kelompok']);
        $this->assertSame(6, $hasil['ukuran_kelompok']); // round(22 × 0,27) = 6
        $this->assertEqualsWithDelta(1.0, $hasil['butir'][0]['d'], 1e-9);
    }

    public function test_tanpa_peserta_tidak_error(): void
    {
        $hasil = $this->analisis->hitung([$this->pg(1, 'A', 100), $this->esai(2, 50)], []);

        $this->assertSame(0, $hasil['peserta']);
        $this->assertNull($hasil['butir'][0]['p']);
        $this->assertNull($hasil['butir'][1]['p']);
        $this->assertSame('Tunggu data', $hasil['butir'][0]['rekomendasi']['label']);
    }

    public function test_ringkasan_menghitung_kategori(): void
    {
        $ringkasan = $this->kelasSepuluhSiswa()['ringkasan'];

        $this->assertSame(['mudah' => 0, 'sedang' => 2, 'sukar' => 0, 'perlu_tindakan' => 0, 'perlu_perbaikan' => 0], $ringkasan);
    }
}
