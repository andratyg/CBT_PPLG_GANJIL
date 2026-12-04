<?php

namespace Database\Factories;

use App\Models\SoalLatihan;
use App\Models\TahapLatihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SoalLatihan>
 */
class SoalLatihanFactory extends Factory
{
    /**
     * Soal wajib pilihan ganda dengan kunci A dan 10 XP.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tahap_latihan_id' => TahapLatihan::factory(),
            'pertanyaan' => fake()->sentence().'?',
            'pilihan_a' => 'Jawaban benar',
            'pilihan_b' => 'Pengecoh 1',
            'pilihan_c' => 'Pengecoh 2',
            'pilihan_d' => 'Pengecoh 3',
            'kunci_jawaban' => 'A',
            'pembahasan' => null,
            'xp' => 10,
            'is_pengayaan' => false,
            'urutan' => 1,
        ];
    }

    /**
     * Soal pengayaan (boleh dilewati, tidak menahan tahap berikutnya).
     */
    public function pengayaan(): static
    {
        return $this->state(fn () => ['is_pengayaan' => true]);
    }
}
