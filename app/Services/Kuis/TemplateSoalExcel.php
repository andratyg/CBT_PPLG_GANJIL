<?php

namespace App\Services\Kuis;

use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Template Excel untuk menulis soal kuis di luar aplikasi, lalu membacanya kembali.
 *
 * Kolom lembar "Soal": Jenis | Pertanyaan | Pilihan A | Pilihan B | Pilihan C | Pilihan D | Kunci | Bobot
 */
class TemplateSoalExcel
{
    public const NAMA_LEMBAR = 'Soal';
    public const MAKS_SOAL = 200;
    public const MAKS_PANJANG_PILIHAN = 255;

    private const HEADER = ['Jenis', 'Pertanyaan', 'Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D', 'Kunci', 'Bobot'];
    private const BARIS_SIAP_ISI = 100;

    public function buat(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setTitle('Template Soal Kuis')->setCreator('Aksara Wikrama');

        $soal = $spreadsheet->getActiveSheet();
        $soal->setTitle(self::NAMA_LEMBAR);
        $this->isiLembarSoal($soal);

        $petunjuk = $spreadsheet->createSheet();
        $petunjuk->setTitle('Petunjuk');
        $this->isiLembarPetunjuk($petunjuk);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    /**
     * Membaca berkas soal. Hasilnya hanya berisi soal bila tidak ada satu pun galat,
     * supaya guru tidak mendapat kuis setengah jadi lalu mengimpor ulang dan menggandakan soal.
     *
     * @return array{soal: list<array<string, mixed>>, galat: list<string>}
     */
    public function baca(string $path): array
    {
        $spreadsheet = IOFactory::load($path);
        $lembar = $spreadsheet->getSheetByName(self::NAMA_LEMBAR) ?? $spreadsheet->getSheet(0);
        $baris = $lembar->toArray(null, true, true, false);

        $soal = [];
        $galat = [];

        foreach ($baris as $i => $sel) {
            $nomorBaris = $i + 1;
            if ($nomorBaris === 1 && $this->adalahHeader($sel)) {
                continue;
            }

            $sel = array_map(fn ($v) => trim((string) ($v ?? '')), array_pad(array_slice($sel, 0, 8), 8, ''));
            if (implode('', $sel) === '') {
                continue;
            }

            [$hasil, $galatBaris] = $this->bacaBaris($sel, $nomorBaris);
            array_push($galat, ...$galatBaris);
            if ($hasil !== null) {
                $soal[] = $hasil;
            }
        }

        if ($soal === [] && $galat === []) {
            $galat[] = 'Berkas tidak berisi soal. Isi soal mulai baris 2 pada lembar "' . self::NAMA_LEMBAR . '".';
        }

        if (count($soal) > self::MAKS_SOAL) {
            $galat[] = 'Jumlah soal ' . count($soal) . ', melebihi batas ' . self::MAKS_SOAL . ' soal per impor.';
        }

        return ['soal' => $galat === [] ? $soal : [], 'galat' => $galat];
    }

    /**
     * @param  list<string>  $sel
     * @return array{0: array<string, mixed>|null, 1: list<string>}
     */
    private function bacaBaris(array $sel, int $nomorBaris): array
    {
        [$jenisMentah, $pertanyaan, $a, $b, $c, $d, $kunciMentah, $bobotMentah] = $sel;
        $galat = [];
        $awalan = "Baris {$nomorBaris}: ";

        $jenis = $this->normalkanJenis($jenisMentah, [$a, $b, $c, $d]);
        if ($jenis === null) {
            $galat[] = $awalan . "jenis \"{$jenisMentah}\" tidak dikenal. Isi PG atau Esai.";
        }

        if ($pertanyaan === '') {
            $galat[] = $awalan . 'kolom Pertanyaan kosong.';
        }

        $kunci = null;
        if ($jenis === 'pilihan_ganda') {
            foreach (['A' => $a, 'B' => $b, 'C' => $c, 'D' => $d] as $huruf => $isi) {
                if ($isi === '') {
                    $galat[] = $awalan . "Pilihan {$huruf} kosong.";
                } elseif (mb_strlen($isi) > self::MAKS_PANJANG_PILIHAN) {
                    $galat[] = $awalan . "Pilihan {$huruf} terlalu panjang (maksimal " . self::MAKS_PANJANG_PILIHAN . ' karakter).';
                }
            }

            $kunci = $this->normalkanKunci($kunciMentah);
            if ($kunci === null) {
                $galat[] = $awalan . ($kunciMentah === ''
                    ? 'kolom Kunci kosong. Isi A, B, C, atau D.'
                    : "Kunci \"{$kunciMentah}\" tidak valid. Isi A, B, C, atau D.");
            }
        }

        $bobot = null;
        if ($bobotMentah !== '') {
            if (!preg_match('/^\d+$/', $bobotMentah) || (int) $bobotMentah < 1 || (int) $bobotMentah > 100) {
                $galat[] = $awalan . "Bobot \"{$bobotMentah}\" harus bilangan bulat 1–100, atau dikosongkan.";
            } else {
                $bobot = (int) $bobotMentah;
            }
        }

        if ($galat !== []) {
            return [null, $galat];
        }

        $isPg = $jenis === 'pilihan_ganda';

        return [[
            'jenis_soal'    => $jenis,
            'pertanyaan'    => $pertanyaan,
            'pilihan_a'     => $isPg ? $a : null,
            'pilihan_b'     => $isPg ? $b : null,
            'pilihan_c'     => $isPg ? $c : null,
            'pilihan_d'     => $isPg ? $d : null,
            'kunci_jawaban' => $kunci,
            'bobot'         => $bobot,
        ], []];
    }

    /** @param list<string> $pilihan */
    private function normalkanJenis(string $mentah, array $pilihan): ?string
    {
        $kunci = preg_replace('/[\s_\-]+/', '', mb_strtolower($mentah));

        return match (true) {
            in_array($kunci, ['pg', 'pilihanganda', 'pilgan', 'multiplechoice'], true) => 'pilihan_ganda',
            in_array($kunci, ['esai', 'essay', 'esay', 'uraian', 'isian'], true) => 'esai',
            // Jenis dikosongkan: tebak dari ada tidaknya pilihan jawaban.
            $kunci === '' => implode('', $pilihan) !== '' ? 'pilihan_ganda' : 'esai',
            default => null,
        };
    }

    private function normalkanKunci(string $mentah): ?string
    {
        // Terima "b", " B ", "B.", "(B)", "Pilihan B".
        $bersih = strtoupper(preg_replace('/^pilihan\s+/i', '', $mentah));
        $bersih = trim($bersih, " \t.()");

        return in_array($bersih, ['A', 'B', 'C', 'D'], true) ? $bersih : null;
    }

    /** @param array<int, mixed> $sel */
    private function adalahHeader(array $sel): bool
    {
        return mb_strtolower(trim((string) ($sel[0] ?? ''))) === 'jenis'
            || mb_strtolower(trim((string) ($sel[1] ?? ''))) === 'pertanyaan';
    }

    private function isiLembarSoal(Worksheet $lembar): void
    {
        $lembar->fromArray(self::HEADER, null, 'A1');
        $lembar->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $lembar->getRowDimension(1)->setRowHeight(22);
        $lembar->freezePane('A2');

        foreach (['A' => 12, 'B' => 60, 'C' => 26, 'D' => 26, 'E' => 26, 'F' => 26, 'G' => 9, 'H' => 9] as $kolom => $lebar) {
            $lembar->getColumnDimension($kolom)->setWidth($lebar);
        }

        $akhir = self::BARIS_SIAP_ISI + 1;
        $lembar->getStyle("A2:H{$akhir}")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
        $lembar->getStyle("A2:H{$akhir}")->getNumberFormat()->setFormatCode('@');

        $this->pasangDaftarPilihan($lembar, "A2:A{$akhir}", '"PG,Esai"', 'Jenis soal', 'Pilih PG (pilihan ganda) atau Esai.');
        $this->pasangDaftarPilihan($lembar, "G2:G{$akhir}", '"A,B,C,D"', 'Kunci jawaban', 'Huruf jawaban benar. Kosongkan untuk soal Esai.');

        $bobot = $lembar->getCell('H2')->getDataValidation();
        $bobot->setType(DataValidation::TYPE_WHOLE)
            ->setOperator(DataValidation::OPERATOR_BETWEEN)
            ->setFormula1('1')->setFormula2('100')
            ->setAllowBlank(true)->setShowErrorMessage(true)
            ->setErrorTitle('Bobot tidak valid')->setError('Isi bilangan bulat 1–100, atau kosongkan.')
            ->setShowInputMessage(true)->setPromptTitle('Bobot (opsional)')
            ->setPrompt('Kosongkan semua bobot agar nilai dibagi rata otomatis.');
        $lembar->setDataValidation("H2:H{$akhir}", $bobot);
    }

    private function pasangDaftarPilihan(Worksheet $lembar, string $rentang, string $daftar, string $judul, string $pesan): void
    {
        $validasi = $lembar->getCell(explode(':', $rentang)[0])->getDataValidation();
        $validasi->setType(DataValidation::TYPE_LIST)
            ->setFormula1($daftar)
            ->setAllowBlank(true)->setShowDropDown(true)
            ->setShowErrorMessage(true)->setErrorTitle($judul . ' tidak valid')->setError($pesan)
            ->setShowInputMessage(true)->setPromptTitle($judul)->setPrompt($pesan);
        $lembar->setDataValidation($rentang, $validasi);
    }

    private function isiLembarPetunjuk(Worksheet $lembar): void
    {
        $baris = [
            ['Cara mengisi template soal'],
            [],
            ['1.', 'Tulis satu soal per baris di lembar "Soal", mulai baris 2. Jangan ubah baris judul.'],
            ['2.', 'Jenis: PG untuk pilihan ganda, Esai untuk jawaban bebas.'],
            ['3.', 'Soal PG wajib punya Pilihan A sampai D dan Kunci (A, B, C, atau D).'],
            ['4.', 'Soal Esai cukup diisi Pertanyaan. Kolom pilihan dan kunci dikosongkan.'],
            ['5.', 'Bobot boleh dikosongkan. Jika semua soal diberi bobot, mode bobot berubah ke Manual.'],
            ['6.', 'Simpan berkas, lalu di aplikasi buka Buat Kuis atau Edit Soal dan klik "Impor dari Excel".'],
            ['7.', 'Soal hasil impor bisa diperiksa dan diubah dulu sebelum menekan Simpan.'],
            [],
            ['Contoh pengisian (salin ke lembar "Soal" jika perlu):'],
            self::HEADER,
            ['PG', 'Kalimat utama paragraf deduktif terletak di …', 'awal paragraf', 'akhir paragraf', 'tengah paragraf', 'awal dan akhir paragraf', 'A', ''],
            ['PG', 'Teks yang bertujuan meyakinkan pembaca dengan argumen disebut teks …', 'narasi', 'deskripsi', 'eksposisi', 'prosedur', 'C', ''],
            ['Esai', 'Jelaskan perbedaan fakta dan opini disertai satu contoh masing-masing!', '', '', '', '', '', ''],
        ];
        $lembar->fromArray($baris, null, 'A1', true);

        $lembar->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $lembar->getStyle('A11')->getFont()->setBold(true);
        $lembar->getStyle('A12:H12')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '64748B']],
        ]);
        $lembar->getColumnDimension('A')->setWidth(8);
        $lembar->getColumnDimension('B')->setWidth(70);
        foreach (['C', 'D', 'E', 'F'] as $kolom) {
            $lembar->getColumnDimension($kolom)->setWidth(22);
        }
        $lembar->getStyle('B3:B9')->getAlignment()->setWrapText(true);
    }
}
