<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KolomPenilaian extends Model
{
    use HasFactory;

    protected $table = 'kolom_penilaian';

    protected $fillable = [
        'judul',
        'kategori',
        'rombel',
        'kkm',
        'tipe_tampilan',
        'urutan',
    ];

    protected $casts = [
        'kkm' => 'integer',
        'urutan' => 'integer',
    ];

    public function nilaiSiswa()
    {
        return $this->hasMany(NilaiSiswaKolom::class, 'kolom_penilaian_id');
    }
}
