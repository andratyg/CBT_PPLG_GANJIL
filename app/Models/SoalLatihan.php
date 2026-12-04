<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoalLatihan extends Model
{
    use HasFactory;

    protected $table = 'soal_latihan';

    public $timestamps = false;

    protected $fillable = [
        'tahap_latihan_id',
        'pertanyaan',
        'pilihan_a',
        'pilihan_b',
        'pilihan_c',
        'pilihan_d',
        'kunci_jawaban',
        'hint',
        'pembahasan',
        'xp',
        'is_pengayaan',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'tahap_latihan_id' => 'integer',
            'xp' => 'integer',
            'is_pengayaan' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function tahapLatihan(): BelongsTo
    {
        return $this->belongsTo(TahapLatihan::class, 'tahap_latihan_id', 'id');
    }

    public function jawabanLatihan(): HasMany
    {
        return $this->hasMany(JawabanLatihan::class, 'soal_latihan_id', 'id');
    }

    /**
     * XP yang didapat kalau soal ini dijawab benar.
     * - percobaan 1 dapat XP penuh, percobaan 2 setengah, percobaan 3 dan seterusnya seperempat
     * - memakai hint membuat XP itu dibagi dua
     * - sudah melihat solusi berarti 0 XP
     * Selain melihat solusi, XP minimal 1.
     */
    public function hitungXp(int $percobaan, bool $pakaiHint, bool $lihatSolusi): int
    {
        if ($lihatSolusi) {
            return 0;
        }

        $xp = $this->xp;
        if ($percobaan == 2) {
            $xp = intdiv($xp, 2);
        } elseif ($percobaan >= 3) {
            $xp = intdiv($xp, 4);
        }

        if ($pakaiHint) {
            $xp = intdiv($xp, 2);
        }

        return max(1, $xp);
    }
}
