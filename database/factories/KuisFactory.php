<?php

namespace Database\Factories;

use App\Models\Kuis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kuis>
 */
class KuisFactory extends Factory
{
    /**
     * Kuis latihan yang sedang dibuka, tanpa Anti-Contek.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => 'Kuis '.fake()->words(2, true),
            'tipe' => 'kuis',
            'rombel' => null,
            'token' => 'ID-'.fake()->unique()->numerify('####'),
            'durasi_menit' => 30,
            'kkm' => 75,
            'tampilkan_nilai' => true,
            'anti_contek' => false,
            'maks_pelanggaran' => 3,
            'acak_soal' => false,
            'waktu_mulai' => null,
            'waktu_selesai' => null,
            'is_dibuka' => true,
        ];
    }

    /**
     * Ujian (sumatif) yang wajib fullscreen.
     */
    public function ujian(): static
    {
        return $this->state(fn () => ['tipe' => 'ujian']);
    }

    /**
     * Mode Anti-Contek aktif dengan batas pelanggaran tertentu.
     */
    public function antiContek(int $maksPelanggaran = 3): static
    {
        return $this->state(fn () => [
            'anti_contek' => true,
            'maks_pelanggaran' => $maksPelanggaran,
        ]);
    }
}
