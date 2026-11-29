<?php

namespace Tests\Unit;

use App\Services\Kuis\TemplateSoalExcel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PHPUnit\Framework\TestCase;

class TemplateSoalExcelTest extends TestCase
{
    private TemplateSoalExcel $template;
    private array $berkasSementara = [];

    protected function setUp(): void
    {
        $this->template = new TemplateSoalExcel();
    }

    protected function tearDown(): void
    {
        foreach ($this->berkasSementara as $berkas) {
            @unlink($berkas);
        }
    }

    /** Membuat berkas dari template asli, lalu mengisi baris soal mulai baris 2. */
    private function berkasDenganBaris(array $baris): string
    {
        $spreadsheet = $this->template->buat();
        $spreadsheet->getSheetByName('Soal')->fromArray($baris, null, 'A2', true);

        $path = tempnam(sys_get_temp_dir(), 'soal') . '.xlsx';
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);
        $this->berkasSementara[] = $path;

        return $path;
    }

    public function test_template_kosong_memberi_galat_yang_jelas(): void
    {
        $hasil = $this->template->baca($this->berkasDenganBaris([]));

        $this->assertSame([], $hasil['soal']);
        $this->assertCount(1, $hasil['galat']);
        $this->assertStringContainsString('tidak berisi soal', $hasil['galat'][0]);
    }

    public function test_membaca_soal_pg_dan_esai(): void
    {
        $hasil = $this->template->baca($this->berkasDenganBaris([
            ['PG', 'Ibu kota Indonesia?', 'Bandung', 'Jakarta', 'Surabaya', 'Medan', 'B', ''],
            ['Esai', 'Jelaskan fungsi paragraf!', 'abaikan', '', '', '', 'A', '25'],
        ]));

        $this->assertSame([], $hasil['galat']);
        $this->assertCount(2, $hasil['soal']);

        $this->assertSame([
            'jenis_soal' => 'pilihan_ganda',
            'pertanyaan' => 'Ibu kota Indonesia?',
            'pilihan_a' => 'Bandung',
            'pilihan_b' => 'Jakarta',
            'pilihan_c' => 'Surabaya',
            'pilihan_d' => 'Medan',
            'kunci_jawaban' => 'B',
            'bobot' => null,
        ], $hasil['soal'][0]);

        // Esai: pilihan dan kunci yang terlanjur diisi diabaikan.
        $this->assertSame('esai', $hasil['soal'][1]['jenis_soal']);
        $this->assertNull($hasil['soal'][1]['pilihan_a']);
        $this->assertNull($hasil['soal'][1]['kunci_jawaban']);
        $this->assertSame(25, $hasil['soal'][1]['bobot']);
    }

    public function test_menerima_variasi_isian_guru(): void
    {
        $hasil = $this->template->baca($this->berkasDenganBaris([
            ['pilihan ganda', 'Soal 1', '1945', '1946', '1947', '1948', ' a ', ''],
            ['pg', 'Soal 2', 'w', 'x', 'y', 'z', 'D.', ''],
            ['', 'Soal 3 tanpa jenis tapi ada pilihan', 'w', 'x', 'y', 'z', 'Pilihan C', ''],
            ['', 'Soal 4 tanpa jenis dan tanpa pilihan', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', ''],
        ]));

        $this->assertSame([], $hasil['galat']);
        $this->assertSame(['A', 'D', 'C', null], array_column($hasil['soal'], 'kunci_jawaban'));
        $this->assertSame(
            ['pilihan_ganda', 'pilihan_ganda', 'pilihan_ganda', 'esai'],
            array_column($hasil['soal'], 'jenis_soal')
        );
        // Angka di sel pilihan tetap terbaca sebagai teks.
        $this->assertSame('1945', $hasil['soal'][0]['pilihan_a']);
    }

    public function test_satu_baris_salah_membatalkan_seluruh_impor_dengan_nomor_baris(): void
    {
        $hasil = $this->template->baca($this->berkasDenganBaris([
            ['PG', 'Soal benar', 'a', 'b', 'c', 'd', 'A', ''],
            ['PG', 'Kunci salah', 'a', 'b', 'c', 'd', 'E', ''],
            ['PG', '', 'a', '', 'c', 'd', '', '200'],
            ['Pantun', 'Jenis aneh', '', '', '', '', '', ''],
        ]));

        $this->assertSame([], $hasil['soal'], 'Tidak boleh ada soal yang lolos bila ada galat.');
        $galat = implode("\n", $hasil['galat']);

        $this->assertStringContainsString('Baris 3: Kunci "E" tidak valid', $galat);
        $this->assertStringContainsString('Baris 4: kolom Pertanyaan kosong', $galat);
        $this->assertStringContainsString('Baris 4: Pilihan B kosong', $galat);
        $this->assertStringContainsString('Baris 4: kolom Kunci kosong', $galat);
        $this->assertStringContainsString('Baris 4: Bobot "200"', $galat);
        $this->assertStringContainsString('Baris 5: jenis "Pantun" tidak dikenal', $galat);
        $this->assertStringNotContainsString('Baris 2', $galat);
    }

    public function test_pilihan_terlalu_panjang_ditolak(): void
    {
        $hasil = $this->template->baca($this->berkasDenganBaris([
            ['PG', 'Soal', str_repeat('x', 256), 'b', 'c', 'd', 'A', ''],
        ]));

        $this->assertStringContainsString('Pilihan A terlalu panjang', $hasil['galat'][0]);
    }

    public function test_template_punya_lembar_soal_dan_petunjuk_dengan_header_yang_dikenali(): void
    {
        $spreadsheet = $this->template->buat();

        $this->assertSame(['Soal', 'Petunjuk'], $spreadsheet->getSheetNames());
        $this->assertSame('Pertanyaan', $spreadsheet->getSheetByName('Soal')->getCell('B1')->getValue());
        $this->assertSame('PG,Esai', trim($spreadsheet->getSheetByName('Soal')->getCell('A50')->getDataValidation()->getFormula1(), '"'));
    }
}
