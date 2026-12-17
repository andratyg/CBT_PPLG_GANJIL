<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\Siswa;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

class MasterDataControllerTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_guru_mereset_kode_akses_siswa_kembali_ke_nis(): void
    {
        $siswa = Siswa::factory()->create(['nis' => '12345678']);
        $siswa->kode_akses = 'kodeku2026';
        $siswa->save();

        $this->withSession(['guru_id' => 1])
            ->post(route('admin.master.siswa.reset-kode-akses', $siswa->id))
            ->assertRedirect(route('admin.administrasi', ['tab' => 'siswa', 'rombel' => $siswa->rombel]))
            ->assertSessionHas('success');

        $siswa->refresh();
        $this->assertTrue($siswa->kodeAksesMasihNis());
        $this->assertTrue($siswa->cocokKodeAkses('12345678'));
        $this->assertFalse($siswa->cocokKodeAkses('kodeku2026'));
    }

    public function test_reset_kode_akses_hanya_untuk_guru_yang_login(): void
    {
        $siswa = Siswa::factory()->create();
        $siswa->kode_akses = 'kodeku2026';
        $siswa->save();

        $this->post(route('admin.master.siswa.reset-kode-akses', $siswa->id))->assertRedirect(route('login'));

        $this->assertFalse($siswa->fresh()->kodeAksesMasihNis());
    }

    public function test_tabel_data_siswa_menampilkan_status_kode_tanpa_membocorkan_hash(): void
    {
        $masihNis = Siswa::factory()->create(['nama' => 'Ani']);
        $sudahDiganti = Siswa::factory()->create(['nama' => 'Budi']);
        $sudahDiganti->kode_akses = 'kodeku2026';
        $sudahDiganti->save();

        $respon = $this->withSession(['guru_id' => 1])
            ->getJson(route('admin.administrasi.siswa.data', ['draw' => 1, 'start' => 0, 'length' => 10]))
            ->assertOk();

        $baris = collect($respon->json('data'))->keyBy('id');
        $this->assertStringContainsString('Masih NIS', $baris[$masihNis->id]['status_kode']);
        $this->assertStringContainsString('Sudah diganti', $baris[$sudahDiganti->id]['status_kode']);
        $this->assertStringNotContainsString('$2y$', $respon->getContent());
    }
}
