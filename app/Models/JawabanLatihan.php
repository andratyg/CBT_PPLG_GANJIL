<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanLatihan extends Model
{
    protected $table = 'jawaban_latihan';

    public $timestamps = false;

    protected $fillable = [
        'siswa_id',
        'soal_latihan_id',
        'jawaban',
        'is_benar',
        'jumlah_percobaan',
        'pakai_hint',
        'lihat_solusi',
        'xp_didapat',
        'waktu_benar',
    ];

    protected function casts(): array
    {
        return [
            'siswa_id' => 'integer',
            'soal_latihan_id' => 'integer',
            'is_benar' => 'boolean',
            'jumlah_percobaan' => 'integer',
            'pakai_hint' => 'boolean',
            'lihat_solusi' => 'boolean',
            'xp_didapat' => 'integer',
            'waktu_benar' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'id');
    }

    public function soalLatihan(): BelongsTo
    {
        return $this->belongsTo(SoalLatihan::class, 'soal_latihan_id', 'id');
    }

    /**
     * Peringkat siswa berdasarkan total XP latihan.
     * XP sama mendapat nomor peringkat yang sama; di antara XP yang sama, yang lebih dulu selesai ada di atas.
     *
     * @return \Illuminate\Support\Collection<int, object{id: int, nama: string, rombel: ?string, rayon: ?string, total_xp: int, jumlah_selesai: int, peringkat: int}>
     */
    public static function peringkat(?string $rombel, bool $hanyaBulanIni)
    {
        // 1. jumlahkan XP dari soal yang sudah dijawab benar, per siswa
        $query = self::query()
            ->join('siswa', 'siswa.id', '=', 'jawaban_latihan.siswa_id')
            ->where('jawaban_latihan.is_benar', true)
            ->selectRaw('siswa.id, siswa.nama, siswa.rombel, siswa.rayon, SUM(jawaban_latihan.xp_didapat) as total_xp, COUNT(jawaban_latihan.id) as jumlah_selesai, MAX(jawaban_latihan.waktu_benar) as terakhir')
            ->groupBy('siswa.id', 'siswa.nama', 'siswa.rombel', 'siswa.rayon')
            ->orderByDesc('total_xp')
            ->orderBy('terakhir');

        // 2. saring per rombel dan/atau hanya bulan ini
        if ($rombel) {
            $query->where('siswa.rombel', $rombel);
        }
        if ($hanyaBulanIni) {
            $query->whereBetween('jawaban_latihan.waktu_benar', [now()->startOfMonth(), now()->endOfMonth()]);
        }

        // 3. beri nomor peringkat
        $hasil = collect();
        $nomor = 0;
        $xpSebelumnya = null;
        foreach ($query->get() as $urutan => $baris) {
            $totalXp = (int) $baris->total_xp;
            if ($totalXp !== $xpSebelumnya) {
                $nomor = $urutan + 1;
                $xpSebelumnya = $totalXp;
            }

            $hasil->push((object) [
                'id' => (int) $baris->id,
                'nama' => $baris->nama,
                'rombel' => $baris->rombel,
                'rayon' => $baris->rayon,
                'total_xp' => $totalXp,
                'jumlah_selesai' => (int) $baris->jumlah_selesai,
                'peringkat' => $nomor,
            ]);
        }

        return $hasil;
    }
}
