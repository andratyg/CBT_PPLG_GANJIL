<?php

namespace Tests\Feature\Http\Controllers\Siswa;

use App\Models\Siswa;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

class AksesControllerTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_kode_akses_awal_adalah_nis_dan_menyimpan_siswa_di_session(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);

        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => ' 12345678 ', 'kembali' => '/tugas'])
            ->assertRedirect('/tugas');

        $this->assertSame($siswa->id, session('active_siswa_id'));
    }

    public function test_kode_akses_salah_ditolak_dan_siswa_tidak_masuk(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);

        $this->from('/tugas')
            ->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '87654321'])
            ->assertRedirect('/tugas')
            ->assertSessionHasErrors(['kode_akses' => 'Kode akses salah.']);

        $this->assertNull(session('active_siswa_id'));
    }

    public function test_masuk_lewat_ajax_mengembalikan_json(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);

        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678'])
            ->assertOk()
            ->assertJson(['success' => true, 'siswa' => ['id' => $siswa->id, 'nama' => $siswa->nama]])
            ->assertJsonMissingPath('siswa.nis');

        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => 'salah123'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('kode_akses');
    }

    public function test_setelah_lima_kali_salah_percobaan_berikutnya_ditolak_walau_kodenya_benar(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => 'salah123'])->assertStatus(422);
        }

        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678'])
            ->assertStatus(429)
            ->assertJsonPath('message', fn (string $pesan) => str_starts_with($pesan, 'Terlalu banyak percobaan.'));

        $this->assertNull(session('active_siswa_id'));
    }

    public function test_setelah_kode_diganti_nis_tidak_berlaku_lagi(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);
        $siswa->kode_akses = 'rahasia99';
        $siswa->save();

        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678'])->assertStatus(422);
        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => 'rahasia99'])->assertOk();

        $this->assertNotSame('rahasia99', $siswa->fresh()->getRawOriginal('kode_akses'));
    }

    public function test_siswa_tanpa_nis_tidak_bisa_masuk_dengan_kode_apa_pun(): void
    {
        $siswa = Siswa::factory()->create(['nis' => null]);

        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => ' '])->assertStatus(422);
        $this->postJson(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => 'null'])->assertStatus(422);
    }

    public function test_alamat_kembali_di_luar_aplikasi_diabaikan(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);

        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678', 'kembali' => '//situs-lain.test/curi'])
            ->assertRedirect(route('home'));
    }

    public function test_keluar_menghapus_siswa_dari_session(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678']);

        $this->post(route('siswa.keluar'))->assertRedirect(route('home'));

        $this->assertNull(session('active_siswa_id'));
    }

    public function test_jalur_lama_set_active_siswa_tanpa_kode_sudah_tidak_ada(): void
    {
        $siswa = Siswa::factory()->create();

        $this->postJson('/session/set-active-siswa', ['siswa_id' => $siswa->id])->assertNotFound();

        $this->assertNull(session('active_siswa_id'));
    }

    public function test_siswa_bisa_mengganti_kode_aksesnya_sendiri(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678']);

        $this->put(route('siswa.kode-akses.update'), [
            'kode_lama' => '12345678',
            'kode_baru' => 'kodeku2026',
            'kode_baru_confirmation' => 'kodeku2026',
        ])->assertRedirect(route('siswa.kode-akses'))->assertSessionHas('success');

        $siswa->refresh();
        $this->assertFalse($siswa->kodeAksesMasihNis());
        $this->assertTrue($siswa->cocokKodeAkses('kodeku2026'));
        $this->assertFalse($siswa->cocokKodeAkses('12345678'));
    }

    public function test_ganti_kode_ditolak_bila_kode_lama_salah_atau_kode_baru_terlalu_pendek(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => '12345678']);

        $this->put(route('siswa.kode-akses.update'), [
            'kode_lama' => '00000000',
            'kode_baru' => 'kodeku2026',
            'kode_baru_confirmation' => 'kodeku2026',
        ])->assertSessionHasErrors(['kode_lama' => 'Kode akses lama salah.']);

        $this->put(route('siswa.kode-akses.update'), [
            'kode_lama' => '12345678',
            'kode_baru' => 'abc',
            'kode_baru_confirmation' => 'abc',
        ])->assertSessionHasErrors('kode_baru');

        $this->assertTrue($siswa->fresh()->kodeAksesMasihNis());
    }

    public function test_halaman_ganti_kode_meminta_siswa_masuk_dulu(): void
    {
        $this->get(route('siswa.kode-akses'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');
    }
}
