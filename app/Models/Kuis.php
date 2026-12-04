<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kuis extends Model
{
    use HasFactory;

    protected $table = 'kuis';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'tipe',
        'rombel',
        'token',
        'durasi_menit',
        'kkm',
        'tampilkan_nilai',
        'anti_contek',
        'maks_pelanggaran',
        'acak_soal',
        'waktu_mulai',
        'waktu_selesai',
        'is_dibuka',
    ];

    protected function casts(): array
    {
        return [
            'durasi_menit' => 'integer',
            'kkm' => 'integer',
            'tampilkan_nilai' => 'boolean',
            'anti_contek' => 'boolean',
            'maks_pelanggaran' => 'integer',
            'acak_soal' => 'boolean',
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
            'is_dibuka' => 'boolean',
        ];
    }

    public function soalKuis(): HasMany
    {
        return $this->hasMany(SoalKuis::class, 'kuis_id', 'id');
    }

    public function jawabanKuis(): HasMany
    {
        return $this->hasMany(JawabanKuis::class, 'kuis_id', 'id');
    }

    public function pelanggaranKuis(): HasMany
    {
        return $this->hasMany(PelanggaranKuis::class, 'kuis_id', 'id');
    }

    public function sesiUjian(): HasMany
    {
        return $this->hasMany(SesiUjian::class, 'kuis_id', 'id');
    }

    /**
     * Bobot tiap soal kuis ini, dengan kunci id soal.
     * Soal yang bobotnya kosong mendapat bagian rata dari total 100 sesuai urutan soal.
     *
     * @return array<int, int>
     */
    public function bobotPerSoal(): array
    {
        $bobotRata = SoalKuis::bagiBobotRata($this->soalKuis->count());

        $hasil = [];
        foreach ($this->soalKuis->values() as $urutan => $soal) {
            $hasil[$soal->id] = !empty($soal->bobot) ? $soal->bobot : $bobotRata[$urutan];
        }

        return $hasil;
    }

    /**
     * Memeriksa apakah kuis/ujian sedang terbuka berdasarkan sakelar is_dibuka dan jadwal waktu_mulai/waktu_selesai.
     */
    public function cekStatusAkses(): array
    {
        $now = now();
        $dibuka = $this->is_dibuka !== false;

        if (!$dibuka) {
            return [
                'boleh_akses' => false,
                'status_kode' => 'ditutup',
                'label' => 'Ditutup Guru',
                'pesan' => 'Akses ujian ini sedang ditutup oleh guru pengawas. Silakan tunggu hingga dibuka kembali.',
            ];
        }

        if ($this->waktu_mulai && $now->lt($this->waktu_mulai)) {
            return [
                'boleh_akses' => false,
                'status_kode' => 'belum_mulai',
                'label' => 'Terjadwal',
                'pesan' => 'Ujian belum dibuka. Jadwal mulai: ' . $this->waktu_mulai->format('d M Y H:i') . ' WIB.',
            ];
        }

        if ($this->waktu_selesai && $now->gt($this->waktu_selesai)) {
            return [
                'boleh_akses' => false,
                'status_kode' => 'berakhir',
                'label' => 'Berakhir',
                'pesan' => 'Batas waktu akses ujian telah berakhir pada ' . $this->waktu_selesai->format('d M Y H:i') . ' WIB.',
            ];
        }

        return [
            'boleh_akses' => true,
            'status_kode' => 'dibuka',
            'label' => 'Dibuka',
            'pesan' => 'Ujian sedang dibuka.',
        ];
    }
}
