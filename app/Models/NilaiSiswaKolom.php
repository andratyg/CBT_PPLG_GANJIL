<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiSiswaKolom extends Model
{
    use HasFactory;

    protected $table = 'nilai_siswa_kolom';

    protected $fillable = [
        'kolom_penilaian_id',
        'siswa_id',
        'status_ceklis',
        'skor',
        'catatan',
    ];

    protected $casts = [
        'skor' => 'integer',
    ];

    public function kolom()
    {
        return $this->belongsTo(KolomPenilaian::class, 'kolom_penilaian_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
