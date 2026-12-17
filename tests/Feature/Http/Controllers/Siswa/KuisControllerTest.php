<?php

namespace Tests\Feature\Http\Controllers\Siswa;

use App\Models\JawabanKuis;
use App\Models\Kuis;
use App\Models\SesiUjian;
use App\Models\Siswa;
use App\Models\SoalKuis;
use Illuminate\Testing\TestResponse;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

class KuisControllerTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_halaman_ujian_menolak_browser_yang_belum_memasukkan_token(): void
    {
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->masukSebagai($siswa);

        $this->get(route('siswa.kuis.kerjakan', $soal->kuis_id))
            ->assertRedirect(route('siswa.kuis.index'))
            ->assertSessionHas('error', 'Masukkan token ujian terlebih dahulu sebelum memilih identitas.');

        $this->assertDatabaseCount('sesi_ujian', 0);
    }

    public function test_membuka_ujian_memulai_sesi_dengan_durasi_penuh_dari_jam_server(): void
    {
        $this->freezeSecond();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();

        $this->bukaUjian($soal->kuis, $siswa)
            ->assertOk()
            ->assertViewHas('sisaDetik', 30 * 60);

        $sesi = SesiUjian::sole();
        $this->assertTrue($sesi->mulai_pada->equalTo(now()));
        $this->assertNotNull($sesi->kunci_perangkat);
    }

    public function test_pelanggaran_dari_browser_lain_ditolak_409_dan_tidak_tercatat(): void
    {
        $soal = SoalKuis::factory()->create();
        $korban = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $korban);

        // pindah ke browser lain yang belum pernah membuka ujian (session kosong)
        $this->flushSession();
        $this->postJson(route('siswa.kuis.pelanggaran', $soal->kuis_id), [
            'siswa_id' => $korban->id,
            'jenis' => 'pindah_tab',
        ])->assertStatus(409)->assertJson(['sesi_tidak_valid' => true]);

        $this->assertDatabaseCount('pelanggaran_kuis', 0);
    }

    public function test_pelanggaran_atas_nama_siswa_lain_ditolak_409_dan_tidak_tercatat(): void
    {
        $soal = SoalKuis::factory()->create();
        [$penyerang, $korban] = Siswa::factory()->count(2)->create();
        $this->bukaUjian($soal->kuis, $penyerang);

        $this->postJson(route('siswa.kuis.pelanggaran', $soal->kuis_id), [
            'siswa_id' => $korban->id,
            'jenis' => 'pindah_tab',
        ])->assertStatus(409);

        $this->assertDatabaseCount('pelanggaran_kuis', 0);
    }

    public function test_perangkat_kedua_ditolak_selama_perangkat_pertama_masih_aktif(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);

        // pindah ke perangkat lain (session kosong)
        $this->flushSession();
        $this->bukaUjian($soal->kuis, $siswa)
            ->assertRedirect(route('siswa.kuis.index'))
            ->assertSessionHas('error');
    }

    public function test_perangkat_kedua_boleh_mengambil_alih_setelah_perangkat_pertama_diam_60_detik(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);
        $browserLama = session('ujian');

        // perangkat lama tidak mengirim heartbeat lebih dari 60 detik
        $this->travel(61)->seconds();
        // perangkat baru membuka ujian yang sama (session kosong)
        $this->flushSession();
        $this->bukaUjian($soal->kuis, $siswa)->assertOk();

        // kembali ke browser siswa (session browser lama dipasang lagi)
        $this->flushSession();
        $this->withSession(['ujian' => $browserLama])
            ->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), [])
            ->assertStatus(409);
    }

    public function test_heartbeat_menyimpan_draf_dan_mengirim_sisa_waktu_dari_server(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);

        $this->travel(10)->minutes();
        $this->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), [
            'sisa_detik' => 99999,
            'jawaban' => [$soal->id => 'B'],
        ])->assertOk()->assertJson(['sisa_detik' => 20 * 60, 'draf_tersimpan' => true]);

        $this->assertSame([$soal->id => 'B'], SesiUjian::sole()->jawaban_draf);
    }

    public function test_heartbeat_tidak_menyimpan_jawaban_setelah_waktu_habis(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);
        $this->kirimDraf($soal, 'B');

        $this->travel(31)->minutes();
        $this->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), ['jawaban' => [$soal->id => 'A']])
            ->assertOk()
            ->assertJson(['sisa_detik' => 0, 'draf_tersimpan' => false]);

        $this->assertSame([$soal->id => 'B'], SesiUjian::sole()->jawaban_draf);
    }

    public function test_submit_sebelum_waktu_habis_menilai_jawaban_yang_dikirim(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);

        $this->travel(5)->minutes();
        $this->kumpulkan($soal, 'A')->assertJson(['skor' => 100, 'terlambat' => false]);

        $this->assertSame('selesai', SesiUjian::sole()->status);
    }

    public function test_submit_dalam_toleransi_60_detik_masih_menilai_jawaban_yang_dikirim(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);
        $this->kirimDraf($soal, 'B');

        // durasi 30 menit + tepat 60 detik toleransi
        $this->travel(30 * 60 + 60)->seconds();
        $this->kumpulkan($soal, 'A')->assertJson(['skor' => 100, 'terlambat' => false]);
    }

    public function test_submit_lewat_toleransi_menilai_draf_terakhir(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);
        $this->kirimDraf($soal, 'B');

        // durasi 30 menit + lewat dari 60 detik toleransi
        $this->travel(30 * 60 + 61)->seconds();
        $this->kumpulkan($soal, 'A')->assertJson(['skor' => 0, 'terlambat' => true]);

        $this->assertSame('B', JawabanKuis::sole()->jawaban);
    }

    public function test_membuka_ulang_setelah_waktu_habis_mengumpulkan_draf(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);
        $this->kirimDraf($soal, 'A');

        $this->travel(31)->minutes();
        $this->bukaUjian($soal->kuis, $siswa)
            ->assertRedirect(route('siswa.nilai.index', ['siswa_id' => $siswa->id]));

        $this->assertSame('A', JawabanKuis::sole()->jawaban);
        $this->assertSame('selesai', SesiUjian::sole()->status);
    }

    public function test_batas_pelanggaran_tercapai_membuat_sisa_waktu_nol(): void
    {
        $this->freezeTime();
        $kuis = Kuis::factory()->antiContek(maksPelanggaran: 2)->create();
        $soal = SoalKuis::factory()->for($kuis)->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($kuis, $siswa);

        $this->travel(1)->minutes();
        $this->postJson(route('siswa.kuis.pelanggaran', $kuis->id), ['jenis' => 'pindah_tab'])
            ->assertJson(['harus_submit' => false]);
        $this->postJson(route('siswa.kuis.pelanggaran', $kuis->id), ['jenis' => 'pindah_tab'])
            ->assertJson(['harus_submit' => true, 'sisa_detik' => 0]);

        $this->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), [])
            ->assertJson(['sisa_detik' => 0]);
    }

    public function test_ujian_tanpa_anti_contek_tetap_tidak_bisa_diulang(): void
    {
        $kuis = Kuis::factory()->ujian()->create();
        $soal = SoalKuis::factory()->for($kuis)->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($kuis, $siswa);
        $this->kumpulkan($soal, 'B');

        $this->bukaUjian($kuis, $siswa)
            ->assertRedirect(route('siswa.nilai.index', ['siswa_id' => $siswa->id]));
        $this->kumpulkan($soal, 'A')
            ->assertJson(['message' => 'Jawaban ujian kamu sudah tersimpan sebelumnya.']);

        $this->assertSame('B', JawabanKuis::sole()->jawaban);
    }

    public function test_kuis_latihan_boleh_diulang_dengan_waktu_baru_dan_jawaban_lama(): void
    {
        $this->freezeTime();
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($soal->kuis, $siswa);
        $this->kumpulkan($soal, 'B');

        $this->travel(2)->hours();
        $this->bukaUjian($soal->kuis, $siswa)
            ->assertOk()
            ->assertViewHas('sisaDetik', 30 * 60)
            ->assertViewHas('riwayatJawaban', [$soal->id => 'B']);

        $this->assertSame('sedang_mengerjakan', SesiUjian::sole()->status);
    }

    public function test_menjawab_benar_semua_enam_soal_tanpa_bobot_mendapat_nilai_100(): void
    {
        $kuis = Kuis::factory()->create();
        $soalList = SoalKuis::factory()->count(6)->for($kuis)->create();
        $siswa = Siswa::factory()->create();
        $this->bukaUjian($kuis, $siswa)->assertOk();

        $this->postJson(route('siswa.kuis.submit', $kuis->id), ['jawaban' => $soalList->pluck('kunci_jawaban', 'id')->all()])
            ->assertOk()
            ->assertJson(['skor' => 100, 'benar' => 6]);

        $this->assertSame(100, (int) JawabanKuis::sum('skor'));
    }

    /**
     * Alur normal browser siswa: masukkan token, pilih nama, buka halaman ujian.
     */
    private function bukaUjian(Kuis $kuis, Siswa $siswa): TestResponse
    {
        $this->masukSebagai($siswa);
        $this->postJson(route('siswa.kuis.cekToken'), ['token' => $kuis->token])
            ->assertJson(['success' => true]);

        return $this->get(route('siswa.kuis.kerjakan', $kuis->id));
    }

    private function masukSebagai(Siswa $siswa): void
    {
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => $siswa->nis]);
    }

    private function kirimDraf(SoalKuis $soal, string $jawaban): void
    {
        $this->postJson(route('siswa.kuis.heartbeat', $soal->kuis_id), ['jawaban' => [$soal->id => $jawaban]])
            ->assertJson(['draf_tersimpan' => true]);
    }

    private function kumpulkan(SoalKuis $soal, string $jawaban): TestResponse
    {
        return $this->postJson(route('siswa.kuis.submit', $soal->kuis_id), ['jawaban' => [$soal->id => $jawaban]])
            ->assertOk();
    }
}
