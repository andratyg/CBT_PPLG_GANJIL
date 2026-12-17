<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    public $timestamps = false;

    protected $fillable = [
        'nis',
        'nama',
        'rombel',
        'rayon',
    ];

    // kode akses tidak pernah ikut terkirim ke browser / JSON
    protected $hidden = [
        'kode_akses',
    ];

    protected function casts(): array
    {
        return [
            'kode_akses' => 'hashed',
        ];
    }

    /**
     * Cek kode akses yang diketik siswa. Selama belum diganti, kode aksesnya adalah NIS.
     */
    public function cocokKodeAkses(string $kode): bool
    {
        $kode = trim($kode);

        // 1. kode akses kosong tidak pernah cocok
        if ($kode === '') {
            return false;
        }

        // 2. belum diganti: bandingkan dengan NIS (siswa tanpa NIS tidak bisa masuk)
        if ($this->kodeAksesMasihNis()) {
            $nis = trim((string) $this->nis);

            return $nis !== '' && hash_equals($nis, $kode);
        }

        // 3. sudah diganti: bandingkan dengan hash
        return Hash::check($kode, $this->kode_akses);
    }

    public function kodeAksesMasihNis(): bool
    {
        return empty($this->kode_akses);
    }

    /**
     * Siswa yang sudah masuk dengan kode akses di browser ini (null kalau belum masuk)
     */
    public static function yangMasuk(): ?self
    {
        $siswaId = session('active_siswa_id');

        return $siswaId ? self::find($siswaId) : null;
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'siswa_id', 'id');
    }

    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id', 'id');
    }

    public function jawabanKuis(): HasMany
    {
        return $this->hasMany(JawabanKuis::class, 'siswa_id', 'id');
    }

    public function keaktifan(): HasMany
    {
        return $this->hasMany(Keaktifan::class, 'siswa_id', 'id');
    }
}
