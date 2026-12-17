<?php

namespace Tests\Feature\Http\Controllers\Siswa;

use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\SoalKuis;
use App\Models\Tugas;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

/**
 * Identitas siswa hanya boleh berasal dari "masuk dengan kode akses",
 * bukan dari ?siswa_id= di alamat atau siswa_id kiriman form.
 */
class IdentitasSiswaTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_siswa_id_di_alamat_tidak_lagi_memasukkan_siswa(): void
    {
        $siswa = Siswa::factory()->create();

        foreach (['siswa.nilai.index', 'siswa.tugas', 'siswa.latihan.index', 'guest.siswa.ringkasan'] as $namaRoute) {
            $this->get(route($namaRoute, ['siswa_id' => $siswa->id]));
            $this->assertNull(session('active_siswa_id'), "Route {$namaRoute} masih memasukkan siswa dari ?siswa_id=");
        }
    }

    public function test_nilai_saya_tanpa_masuk_tidak_menampilkan_nilai_siswa_mana_pun(): void
    {
        Siswa::factory()->create();

        $this->get(route('siswa.nilai.index'))
            ->assertOk()
            ->assertViewHas('activeSiswa', fn ($activeSiswa) => $activeSiswa === null);
    }

    public function test_ringkasan_beranda_hanya_milik_siswa_yang_masuk(): void
    {
        [$saya, $teman] = Siswa::factory()->count(2)->create();

        $this->getJson(route('guest.siswa.ringkasan', ['siswa_id' => $teman->id]))->assertStatus(401);

        $this->masukSebagai($saya);
        $this->getJson(route('guest.siswa.ringkasan', ['siswa_id' => $teman->id]))
            ->assertOk()
            ->assertJsonPath('siswa.id', $saya->id)
            ->assertJsonMissingPath('siswa.kode_akses');
    }

    public function test_kumpulkan_tugas_tercatat_atas_nama_siswa_yang_masuk_bukan_siswa_id_kiriman(): void
    {
        Storage::fake('public');
        $tugas = Tugas::create(['judul' => 'Teks Eksplanasi', 'deadline' => now()->addDay()]);
        [$saya, $teman] = Siswa::factory()->count(2)->create();
        $this->masukSebagai($saya);

        $this->postJson(route('siswa.tugas.kumpul'), [
            'tugas_id' => $tugas->id,
            'siswa_id' => $teman->id,
            'berkas' => UploadedFile::fake()->create('jawaban.pdf', 20),
        ])->assertOk();

        $this->assertSame($saya->id, PengumpulanTugas::sole()->siswa_id);
    }

    public function test_kumpulkan_tugas_tanpa_masuk_ditolak(): void
    {
        Storage::fake('public');
        $tugas = Tugas::create(['judul' => 'Teks Eksplanasi', 'deadline' => now()->addDay()]);
        $siswa = Siswa::factory()->create();

        $this->postJson(route('siswa.tugas.kumpul'), [
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswa->id,
            'berkas' => UploadedFile::fake()->create('jawaban.pdf', 20),
        ])->assertStatus(401);

        $this->assertDatabaseCount('pengumpulan_tugas', 0);
    }

    public function test_status_tugas_hanya_untuk_siswa_yang_masuk(): void
    {
        $tugas = Tugas::create(['judul' => 'Teks Eksplanasi', 'deadline' => now()->addDay()]);
        [$saya, $teman] = Siswa::factory()->count(2)->create();
        PengumpulanTugas::create(['tugas_id' => $tugas->id, 'siswa_id' => $teman->id, 'status' => 'Sudah', 'path_file' => 'x.pdf']);

        $this->masukSebagai($saya);
        $this->getJson(route('siswa.tugas.status', ['siswa_id' => $teman->id]))
            ->assertOk()
            ->assertExactJson(['submissions' => []]);
    }

    public function test_ujian_tidak_bisa_dibuka_sebelum_siswa_masuk_walau_token_benar(): void
    {
        $soal = SoalKuis::factory()->create();
        $siswa = Siswa::factory()->create();
        $this->postJson(route('siswa.kuis.cekToken'), ['token' => $soal->kuis->token])->assertJson(['success' => true]);

        $this->get(route('siswa.kuis.kerjakan', ['id' => $soal->kuis_id, 'siswa_id' => $siswa->id]))
            ->assertRedirect(route('siswa.kuis.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('sesi_ujian', 0);
    }

    public function test_ujian_dikerjakan_atas_nama_siswa_yang_masuk_bukan_siswa_id_di_alamat(): void
    {
        $soal = SoalKuis::factory()->create();
        [$saya, $teman] = Siswa::factory()->count(2)->create();
        $this->masukSebagai($saya);

        $this->postJson(route('siswa.kuis.cekToken'), ['token' => $soal->kuis->token])
            ->assertJsonPath('siswa_aktif.id', $saya->id)
            ->assertJsonMissingPath('siswa.0.nis');

        $this->get(route('siswa.kuis.kerjakan', ['id' => $soal->kuis_id, 'siswa_id' => $teman->id]))->assertOk();

        $this->assertDatabaseHas('sesi_ujian', ['kuis_id' => $soal->kuis_id, 'siswa_id' => $saya->id]);
        $this->assertDatabaseMissing('sesi_ujian', ['siswa_id' => $teman->id]);
    }

    public function test_halaman_siswa_tampil_sebelum_dan_sesudah_masuk_tanpa_menampilkan_nis_siswa_lain(): void
    {
        [$saya, $teman] = Siswa::factory()->count(2)->create();
        $halaman = ['home', 'siswa.materi', 'siswa.latihan.index', 'siswa.tugas', 'siswa.kuis.index', 'siswa.nilai.index'];

        foreach ($halaman as $namaRoute) {
            $this->get(route($namaRoute))->assertOk()->assertDontSee($teman->nis);
        }

        $this->masukSebagai($saya);
        foreach ($halaman as $namaRoute) {
            $this->get(route($namaRoute))
                ->assertOk()
                ->assertSee($saya->nama)
                ->assertSee(route('siswa.keluar'))
                ->assertDontSee($teman->nis);
        }
        $this->get(route('siswa.kode-akses'))->assertOk()->assertSee('Kode aksesmu masih');
    }

    private function masukSebagai(Siswa $siswa): void
    {
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => $siswa->nis]);
        $this->assertSame($siswa->id, session('active_siswa_id'));
    }
}
