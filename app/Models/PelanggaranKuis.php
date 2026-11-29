<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelanggaranKuis extends Model
{
    use HasFactory;

    protected $table = 'pelanggaran_kuis';

    public $timestamps = false;

    protected $fillable = [
        'kuis_id',
        'siswa_id',
        'jenis',
        'keterangan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'kuis_id' => 'integer',
            'siswa_id' => 'integer',
            'created_at' => 'datetime',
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
