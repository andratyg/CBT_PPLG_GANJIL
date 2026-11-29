<?php

namespace Database\Factories;

use App\Models\Kuis;
use App\Models\SoalKuis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SoalKuis>
 */
class SoalKuisFactory extends Factory
{
    /**
     * Soal pilihan ganda dengan kunci A.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kuis_id' => Kuis::factory(),
            'jenis_soal' => 'pilihan_ganda',
            'pertanyaan' => fake()->sentence().'?',
            'pilihan_a' => 'Jawaban benar',
            'pilihan_b' => 'Pengecoh 1',
            'pilihan_c' => 'Pengecoh 2',
            'pilihan_d' => 'Pengecoh 3',
            'kunci_jawaban' => 'A',
            'bobot' => null,
        ];
    }

    /**
     * Soal esai (dinilai manual oleh guru).
     */
    public function esai(): static
    {
        return $this->state(fn () => [
            'jenis_soal' => 'esai',
            'pilihan_a' => null,
            'pilihan_b' => null,
            'pilihan_c' => null,
            'pilihan_d' => null,
            'kunci_jawaban' => null,
        ]);
    }
}
