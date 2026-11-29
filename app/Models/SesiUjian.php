<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesiUjian extends Model
{
    use HasFactory;

    protected $table = 'sesi_ujian';

    protected $fillable = [
        'kuis_id',
        'siswa_id',
        'status',
        'mulai_pada',
        'last_heartbeat_at',
        'sisa_detik',
        'fokus_aktif',
        'force_submit',
        'force_submit_alasan',
        'ip_address',
        'kunci_perangkat', // kode acak penanda browser yang sedang memegang sesi ujian
        'jawaban_draf',    // jawaban sementara dari heartbeat, dipakai jika waktu habis
        'dihentikan_pada', // waktu ujian dihentikan (batas pelanggaran / paksa kumpul guru)
    ];

    protected function casts(): array
    {
        return [
            'kuis_id' => 'integer',
            'siswa_id' => 'integer',
            'mulai_pada' => 'datetime',
            'last_heartbeat_at' => 'datetime',
            'sisa_detik' => 'integer',
            'fokus_aktif' => 'boolean',
            'force_submit' => 'boolean',
            'jawaban_draf' => 'array',
            'dihentikan_pada' => 'datetime',
        ];
    }

    public function kuis(): BelongsTo
    {
        return $this->belongsTo(Kuis::class, 'kuis_id', 'id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'id');
    }
}
