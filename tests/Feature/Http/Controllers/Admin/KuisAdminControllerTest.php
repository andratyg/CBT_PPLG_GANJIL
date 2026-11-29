<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\JawabanKuis;
use App\Models\Kuis;
use App\Models\SesiUjian;
use App\Models\Siswa;
use App\Models\SoalKuis;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

class KuisAdminControllerTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_paksa_kumpul_menghentikan_waktu_dan_mengumpulkan_draf_siswa(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $browserSiswa = $this->mulaiUjianDenganDraf($soal, $siswa, 'A');

        $this->sebagaiGuru()
            ->postJson(route('admin.kuis.force-submit', $soal->kuis_id), ['siswa_id' => $siswa->id])
            ->assertOk();

        // kembali ke browser siswa (session browser lama dipasang lagi)
        $this->flushSession();
        $this->withSession(['ujian' => $browserSiswa])
            ->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), [])
            ->assertJson(['force_submit' => true, 'sisa_detik' => 0]);

        $this->get(route('siswa.kuis.kerjakan', ['id' => $soal->kuis_id, 'siswa_id' => $siswa->id]))
            ->assertRedirect(route('siswa.nilai.index', ['siswa_id' => $siswa->id]));

        $this->assertSame('A', JawabanKuis::sole()->jawaban);
        $this->assertSame('dipaksa_kumpul', SesiUjian::sole()->status);
    }

    public function test_reset_pelanggaran_mengembalikan_sisa_waktu_siswa(): void
    {
        $this->freezeTime();
        $kuis = Kuis::factory()->antiContek(maksPelanggaran: 1)->create();
        $soal = SoalKuis::factory()->for($kuis)->create();
        $siswa = Siswa::factory()->create();
        $browserSiswa = $this->mulaiUjianDenganDraf($soal, $siswa, 'A');
        $this->postJson(route('siswa.kuis.pelanggaran', $kuis->id), ['jenis' => 'pindah_tab'])
            ->assertJson(['harus_submit' => true]);

        $this->sebagaiGuru()
            ->postJson(route('admin.kuis.reset-pelanggaran', $kuis->id), ['siswa_id' => $siswa->id])
            ->assertOk();

        // kembali ke browser siswa (session browser lama dipasang lagi)
        $this->flushSession();
        $this->withSession(['ujian' => $browserSiswa])
            ->postJson(route('siswa.kuis.heartbeat', $kuis->id), [])
            ->assertJson(['sisa_detik' => 30 * 60]);
    }

    /**
     * Siswa masuk lewat token, mengirim satu draf jawaban, lalu mengembalikan data session browsernya.
     *
     * @return array<int, array<string, mixed>>
     */
    private function mulaiUjianDenganDraf(SoalKuis $soal, Siswa $siswa, string $jawaban): array
    {
        $this->postJson(route('siswa.kuis.cekToken'), ['token' => $soal->kuis->token])->assertJson(['success' => true]);
        $this->get(route('siswa.kuis.kerjakan', ['id' => $soal->kuis_id, 'siswa_id' => $siswa->id]))->assertOk();
        $this->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), ['jawaban' => [$soal->id => $jawaban]])
            ->assertJson(['draf_tersimpan' => true]);

        return session('ujian');
    }

    private function sebagaiGuru(): static
    {
        $this->flushSession();

        return $this->withSession(['guru_id' => 1]);
    }
}
