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
        $this->withSession(['ujian' => $browserSiswa, 'active_siswa_id' => $siswa->id])
            ->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), [])
            ->assertJson(['force_submit' => true, 'sisa_detik' => 0]);

        $this->get(route('siswa.kuis.kerjakan', $soal->kuis_id))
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

    public function test_bobot_otomatis_enam_soal_baru_dibagi_rata_dengan_total_tepat_100(): void
    {
        $soal = collect(range(1, 6))
            ->map(fn (int $nomor) => ['jenis_soal' => 'pilihan_ganda', 'pertanyaan' => "Soal {$nomor}", 'kunci_jawaban' => 'A'])
            ->all();

        $this->sebagaiGuru()
            ->post(route('admin.kuis.store'), ['judul' => 'Kuis Bobot', 'durasi_menit' => 30, 'mode_bobot' => 'otomatis', 'soal' => $soal])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame([17, 17, 17, 17, 16, 16], SoalKuis::orderBy('id')->pluck('bobot')->all());
    }

    public function test_simpan_ulang_kuis_dengan_bobot_otomatis_membagi_ulang_tiga_soal_menjadi_total_100(): void
    {
        $kuis = Kuis::factory()->create();
        // data lama dari versi sebelumnya: 3 soal x 33 poin = 99
        $soalLama = SoalKuis::factory()->count(3)->for($kuis)->create(['bobot' => 33]);
        $soal = $soalLama
            ->map(fn (SoalKuis $s) => ['id' => $s->id, 'jenis_soal' => 'pilihan_ganda', 'pertanyaan' => $s->pertanyaan, 'kunci_jawaban' => 'A'])
            ->all();

        $this->sebagaiGuru()
            ->putJson(route('admin.kuis.update', $kuis->id), ['judul' => $kuis->judul, 'durasi_menit' => 30, 'mode_bobot' => 'otomatis', 'soal' => $soal])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame([34, 33, 33], SoalKuis::orderBy('id')->pluck('bobot')->all());
    }

    /**
     * Siswa masuk lewat token, mengirim satu draf jawaban, lalu mengembalikan data session browsernya.
     *
     * @return array<int, array<string, mixed>>
     */
    private function mulaiUjianDenganDraf(SoalKuis $soal, Siswa $siswa, string $jawaban): array
    {
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => $siswa->nis]);
        $this->postJson(route('siswa.kuis.cekToken'), ['token' => $soal->kuis->token])->assertJson(['success' => true]);
        $this->get(route('siswa.kuis.kerjakan', $soal->kuis_id))->assertOk();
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
