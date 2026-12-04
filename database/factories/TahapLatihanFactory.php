<?php

namespace Database\Factories;

use App\Models\TahapLatihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TahapLatihan>
 */
class TahapLatihanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => 'Tahap '.fake()->words(2, true),
            'deskripsi' => fake()->sentence(),
            'urutan' => 1,
        ];
    }
}
