<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanNilai extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_nilai';

    protected $fillable = [
        'header_tugas',
        'bobot_tugas',
        'pakai_bobot_tugas',
        'header_kuis',
        'bobot_kuis',
        'pakai_bobot_kuis',
        'header_manual',
        'bobot_manual',
        'pakai_bobot_manual',
        'alias_tugas',
        'alias_kuis',
        'kategori_kustom',
    ];

    protected $casts = [
        'bobot_tugas'        => 'integer',
        'bobot_kuis'         => 'integer',
        'bobot_manual'       => 'integer',
        'pakai_bobot_tugas'  => 'boolean',
        'pakai_bobot_kuis'   => 'boolean',
        'pakai_bobot_manual' => 'boolean',
        'alias_tugas'        => 'array',
        'alias_kuis'         => 'array',
        'kategori_kustom'    => 'array',
    ];

    public static function getSettings(): self
    {
        return static::firstOrCreate([], [
            'header_tugas'       => 'LATIHAN & TUGAS LMS',
            'bobot_tugas'        => 40,
            'pakai_bobot_tugas'  => true,
            'header_kuis'        => 'KUIS & UJIAN LMS',
            'bobot_kuis'         => 60,
            'pakai_bobot_kuis'   => true,
            'header_manual'      => 'TUGAS BUKU & PENILAIAN MANUAL',
            'bobot_manual'       => 0,
            'pakai_bobot_manual' => false,
            'alias_tugas'        => [],
            'alias_kuis'         => [],
            'kategori_kustom'    => [],
        ]);
    }

    /**
     * Hitung nilai akhir berdasarkan rata kategori berbobot.
     * @param float|null $rataTugas
     * @param float|null $rataKuis
     * @param array      $rataKustom ['header'=>..., 'rata'=>float|null, 'bobot'=>int, 'pakai_bobot'=>bool]
     */
    public function hitungNilaiAkhir(?float $rataTugas, ?float $rataKuis, array $rataKustom = []): ?float
    {
        $komponen = [];

        if ($this->pakai_bobot_tugas && $rataTugas !== null) {
            $komponen[] = ['nilai' => $rataTugas, 'bobot' => $this->bobot_tugas];
        }
        if ($this->pakai_bobot_kuis && $rataKuis !== null) {
            $komponen[] = ['nilai' => $rataKuis, 'bobot' => $this->bobot_kuis];
        }
        foreach ($rataKustom as $k) {
            if (!empty($k['pakai_bobot']) && $k['rata'] !== null) {
                $komponen[] = ['nilai' => $k['rata'], 'bobot' => (int) $k['bobot']];
            }
        }

        $totalBobot = array_sum(array_column($komponen, 'bobot'));
        if ($totalBobot <= 0 || empty($komponen)) {
            // Fallback: rata sederhana dari nilai yang ada
            $nilaiAda = array_filter(
                array_merge(
                    $rataTugas !== null ? [$rataTugas] : [],
                    $rataKuis !== null ? [$rataKuis] : [],
                    array_filter(array_column($rataKustom, 'rata'))
                ),
                fn($v) => $v !== null
            );
            return count($nilaiAda) > 0 ? round(array_sum($nilaiAda) / count($nilaiAda), 1) : null;
        }

        $weighted = 0;
        foreach ($komponen as $k) {
            $weighted += $k['nilai'] * ($k['bobot'] / $totalBobot);
        }

        return round($weighted, 1);
    }
}
