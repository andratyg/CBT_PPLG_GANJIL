<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoalKuis extends Model
{
    use HasFactory;

    protected $table = 'soal_kuis';

    public $timestamps = false;

    protected $fillable = [
        'kuis_id',
        'jenis_soal',
        'pertanyaan',
        'pilihan_a',
        'pilihan_b',
        'pilihan_c',
        'pilihan_d',
        'kunci_jawaban',
        'bobot',
    ];

    protected function casts(): array
    {
        return [
            'kuis_id' => 'integer',
            'bobot' => 'integer',
        ];
    }

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'kuis_id', 'id');
    }

    public function jawabanKuis(): HasMany
    {
        return $this->hasMany(JawabanKuis::class, 'soal_id', 'id');
    }

    /**
     * Membagi total 100 poin ke sejumlah soal dalam bilangan bulat.
     * Sisa pembagian diberikan 1 poin ke soal-soal pertama, jadi totalnya selalu tepat 100.
     * Contoh: 3 soal = [34, 33, 33], 6 soal = [17, 17, 17, 17, 16, 16].
     *
     * @return array<int, int>
     */
    public static function bagiBobotRata(int $jumlahSoal): array
    {
        if ($jumlahSoal <= 0) {
            return [];
        }

        $bobotDasar = intdiv(100, $jumlahSoal);
        $sisa = 100 % $jumlahSoal;

        $hasil = [];
        for ($i = 0; $i < $jumlahSoal; $i++) {
            $hasil[] = $i < $sisa ? $bobotDasar + 1 : $bobotDasar;
        }

        return $hasil;
    }
}
