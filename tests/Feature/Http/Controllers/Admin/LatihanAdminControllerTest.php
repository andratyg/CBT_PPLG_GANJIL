<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\JawabanLatihan;
use App\Models\Siswa;
use App\Models\SoalLatihan;
use App\Models\TahapLatihan;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

class LatihanAdminControllerTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_halaman_latihan_admin_mengarahkan_ke_login_tanpa_sesi_guru(): void
    {
        $this->get(route('admin.latihan'))->assertRedirect(route('login'));
    }

    public function test_halaman_latihan_menampilkan_soal_tahap_terpilih_dan_peringkat_rombel(): void
    {
        $soal = SoalLatihan::factory()->create(['pertanyaan' => 'Apa itu majas personifikasi?']);
        $soalTahapLain = SoalLatihan::factory()->create(['pertanyaan' => 'Apa itu teks prosedur?']);
        $siswa = Siswa::factory()->create(['nama' => 'Ani Lestari', 'rombel' => 'PPLG XI-3']);
        $rombelLain = Siswa::factory()->create(['nama' => 'Budi Santoso', 'rombel' => 'PPLG XI-1']);
        foreach ([$siswa, $rombelLain] as $pemilik) {
            JawabanLatihan::create(['siswa_id' => $pemilik->id, 'soal_latihan_id' => $soal->id, 'is_benar' => true, 'xp_didapat' => 10, 'waktu_benar' => now()]);
        }

        $this->sebagaiGuru()
            ->get(route('admin.latihan', ['tahap_id' => $soal->tahap_latihan_id, 'rombel' => 'PPLG XI-3']))
            ->assertOk()
            ->assertSee('Apa itu majas personifikasi?')
            ->assertDontSee('Apa itu teks prosedur?')
            ->assertSee('Ani Lestari')
            ->assertDontSee('Budi Santoso');
    }

    public function test_guru_menambah_soal_pengayaan_ke_tahap(): void
    {
        $tahap = TahapLatihan::factory()->create();

        $this->sebagaiGuru()
            ->post(route('admin.latihan.soal.store'), [
                'tahap_latihan_id' => $tahap->id,
                'pertanyaan' => 'Manakah kalimat efektif?',
                'pilihan_a' => 'Satu',
                'pilihan_b' => 'Dua',
                'pilihan_c' => 'Tiga',
                'pilihan_d' => 'Empat',
                'kunci_jawaban' => 'C',
                'hint' => 'Cari yang tidak boros kata.',
                'xp' => 20,
                'urutan' => 1,
                'is_pengayaan' => '1',
            ])
            ->assertRedirect(route('admin.latihan', ['tahap_id' => $tahap->id]))
            ->assertSessionHasNoErrors();

        $soal = SoalLatihan::sole();
        $this->assertSame($tahap->id, $soal->tahap_latihan_id);
        $this->assertSame('C', $soal->kunci_jawaban);
        $this->assertSame('Cari yang tidak boros kata.', $soal->hint);
        $this->assertSame(20, $soal->xp);
        $this->assertTrue($soal->is_pengayaan);
    }

    public function test_soal_tanpa_isian_wajib_ditolak(): void
    {
        $tahap = TahapLatihan::factory()->create();

        $this->sebagaiGuru()
            ->post(route('admin.latihan.soal.store'), ['tahap_latihan_id' => $tahap->id, 'kunci_jawaban' => 'E'])
            ->assertSessionHasErrors([
                'pertanyaan' => 'Pertanyaan wajib diisi.',
                'pilihan_a' => 'Pilihan A wajib diisi.',
                'kunci_jawaban',
                'xp' => 'XP soal wajib diisi.',
            ]);

        $this->assertDatabaseCount('soal_latihan', 0);
    }

    public function test_menghapus_tahap_ikut_menghapus_soal_dan_jawaban_siswanya(): void
    {
        $soal = SoalLatihan::factory()->create();
        JawabanLatihan::create([
            'siswa_id' => Siswa::factory()->create()->id,
            'soal_latihan_id' => $soal->id,
            'is_benar' => true,
            'xp_didapat' => 10,
        ]);

        $this->sebagaiGuru()
            ->delete(route('admin.latihan.tahap.destroy', $soal->tahap_latihan_id))
            ->assertRedirect(route('admin.latihan'));

        $this->assertDatabaseCount('tahap_latihan', 0);
        $this->assertDatabaseCount('soal_latihan', 0);
        $this->assertDatabaseCount('jawaban_latihan', 0);
    }

    private function sebagaiGuru(): static
    {
        return $this->withSession(['guru_id' => 1]);
    }
}
