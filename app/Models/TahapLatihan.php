<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahapLatihan extends Model
{
    use HasFactory;

    protected $table = 'tahap_latihan';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'deskripsi',
        'bab_id',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'bab_id' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function bab(): BelongsTo
    {
        return $this->belongsTo(Bab::class, 'bab_id', 'id');
    }

    public function soalLatihan(): HasMany
    {
        return $this->hasMany(SoalLatihan::class, 'tahap_latihan_id', 'id')->orderBy('urutan')->orderBy('id');
    }
}
