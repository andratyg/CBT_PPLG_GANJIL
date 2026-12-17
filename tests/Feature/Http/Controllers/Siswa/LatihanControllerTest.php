<?php

namespace Tests\Feature\Http\Controllers\Siswa;

use App\Models\Bab;
use App\Models\JawabanLatihan;
use App\Models\Siswa;
use App\Models\SoalLatihan;
use App\Models\TahapLatihan;
use Tests\RefreshDatabaseUji;
use Tests\TestCase;

class LatihanControllerTest extends TestCase
{
    use RefreshDatabaseUji;

    public function test_tahap_kedua_terbuka_setelah_semua_soal_wajib_tahap_pertama_benar_tanpa_menunggu_pengayaan(): void
    {
        $tahap1 = TahapLatihan::factory()->create(['urutan' => 1]);
        $tahap2 = TahapLatihan::factory()->create(['urutan' => 2]);
        $soalWajib = SoalLatihan::factory()->for($tahap1, 'tahapLatihan')->create();
        SoalLatihan::factory()->for($tahap1, 'tahapLatihan')->pengayaan()->create();
        $soalTahap2 = SoalLatihan::factory()->for($tahap2, 'tahapLatihan')->create();
        $siswa = Siswa::factory()->create();
        $this->pilihSiswa($siswa);

        $this->get(route('siswa.latihan.tahap', $tahap2->id))
            ->assertRedirect(route('siswa.latihan.index'))
            ->assertSessionHas('error', "Tahap \"{$tahap2->judul}\" masih terkunci.");

        $this->post(route('siswa.latihan.jawab', $soalWajib->id), ['jawaban' => 'A']);

        $this->get(route('siswa.latihan.tahap', $tahap2->id))
            ->assertRedirect(route('siswa.latihan.soal', $soalTahap2->id));
        $this->get(route('siswa.latihan.soal', $soalTahap2->id))->assertOk();
    }

    public function test_jawaban_di_tahap_terkunci_ditolak_dan_tidak_tercatat(): void
    {
        TahapLatihan::factory()->hasSoalLatihan(1)->create(['urutan' => 1]);
        $soalTerkunci = SoalLatihan::factory()->for(TahapLatihan::factory()->state(['urutan' => 2]), 'tahapLatihan')->create();
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.jawab', $soalTerkunci->id), ['jawaban' => 'A'])
            ->assertRedirect(route('siswa.latihan.index'))
            ->assertSessionHas('error', 'Soal ini berada di tahap yang masih terkunci.');

        $this->assertDatabaseCount('jawaban_latihan', 0);
    }

    public function test_benar_di_percobaan_pertama_mendapat_xp_penuh(): void
    {
        $soal = SoalLatihan::factory()->create(['xp' => 20]);
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'A'])
            ->assertRedirect(route('siswa.latihan.soal', $soal->id))
            ->assertSessionHas('hasil', [true, 'Benar! Kamu mendapat +20 XP.']);

        $jawaban = JawabanLatihan::sole();
        $this->assertTrue($jawaban->is_benar);
        $this->assertSame(20, $jawaban->xp_didapat);
        $this->assertNotNull($jawaban->waktu_benar);
    }

    public function test_xp_berkurang_menjadi_setengah_lalu_seperempat_setelah_jawaban_salah(): void
    {
        $soalA = SoalLatihan::factory()->create(['xp' => 20, 'urutan' => 1]);
        $soalB = SoalLatihan::factory()->for($soalA->tahapLatihan, 'tahapLatihan')->create(['xp' => 20, 'urutan' => 2]);
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.jawab', $soalA->id), ['jawaban' => 'B'])
            ->assertSessionHas('hasil', [false, 'Belum tepat. Coba lagi, XP kalau benar berikutnya: +10.']);
        $this->post(route('siswa.latihan.jawab', $soalA->id), ['jawaban' => 'A']);

        $this->post(route('siswa.latihan.jawab', $soalB->id), ['jawaban' => 'B']);
        $this->post(route('siswa.latihan.jawab', $soalB->id), ['jawaban' => 'C']);
        $this->post(route('siswa.latihan.jawab', $soalB->id), ['jawaban' => 'A']);

        $this->assertSame(10, JawabanLatihan::where('soal_latihan_id', $soalA->id)->value('xp_didapat'));
        $this->assertSame(5, JawabanLatihan::where('soal_latihan_id', $soalB->id)->value('xp_didapat'));
    }

    public function test_membuka_hint_membagi_dua_xp_soal(): void
    {
        $soal = SoalLatihan::factory()->create(['xp' => 20, 'hint' => 'Perhatikan kata kerjanya.']);
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.hint', $soal->id))->assertRedirect(route('siswa.latihan.soal', $soal->id));
        $this->get(route('siswa.latihan.soal', $soal->id))->assertSee('Perhatikan kata kerjanya.');
        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'A']);

        $this->assertSame(10, JawabanLatihan::sole()->xp_didapat);
    }

    public function test_hint_tidak_memotong_xp_kalau_soal_tidak_punya_hint(): void
    {
        $soal = SoalLatihan::factory()->create(['xp' => 20, 'hint' => null]);
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.hint', $soal->id));
        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'A']);

        $this->assertSame(20, JawabanLatihan::sole()->xp_didapat);
    }

    public function test_melihat_solusi_memberi_nol_xp_tapi_tetap_membuka_tahap_berikutnya(): void
    {
        $soal = SoalLatihan::factory()->create(['xp' => 20, 'pembahasan' => 'Kalimat efektif tidak boros kata.']);
        $tahap2 = TahapLatihan::factory()->hasSoalLatihan(1)->create(['urutan' => 2]);
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.solusi', $soal->id));
        $this->get(route('siswa.latihan.soal', $soal->id))->assertSee('Kalimat efektif tidak boros kata.');
        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'A'])
            ->assertSessionHas('hasil', [true, 'Benar! Kamu mendapat +0 XP.']);

        $this->assertTrue(JawabanLatihan::sole()->is_benar);
        $this->get(route('siswa.latihan.tahap', $tahap2->id))->assertRedirect(route('siswa.latihan.soal', $tahap2->soalLatihan->first()->id));
    }

    public function test_halaman_praktik_menampilkan_nomor_soal_dari_seluruh_tahap_dan_tautan_materi(): void
    {
        $bab = Bab::create(['nama_bab' => 'BAB II: Teks Eksplanasi']);
        $tahap1 = TahapLatihan::factory()->create(['urutan' => 1, 'bab_id' => $bab->id]);
        SoalLatihan::factory()->for($tahap1, 'tahapLatihan')->create(['urutan' => 1]);
        $soalKedua = SoalLatihan::factory()->for($tahap1, 'tahapLatihan')->create(['urutan' => 2]);
        SoalLatihan::factory()->for(TahapLatihan::factory()->state(['urutan' => 2]), 'tahapLatihan')->create();
        $this->pilihSiswa(Siswa::factory()->create());

        $this->get(route('siswa.latihan.soal', $soalKedua->id))
            ->assertOk()
            ->assertSee('Soal 2 dari 3')
            ->assertSee('Baca materi: BAB II: Teks Eksplanasi')
            ->assertSee(route('siswa.materi').'#bab-'.$bab->id, false);
    }

    public function test_soal_yang_sudah_benar_tidak_bisa_dijawab_ulang(): void
    {
        $soal = SoalLatihan::factory()->create(['xp' => 10]);
        $this->pilihSiswa(Siswa::factory()->create());
        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'A']);

        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'B'])
            ->assertSessionHas('info', 'Soal ini sudah kamu selesaikan.');

        $jawaban = JawabanLatihan::sole();
        $this->assertTrue($jawaban->is_benar);
        $this->assertSame('A', $jawaban->jawaban);
        $this->assertSame(1, $jawaban->jumlah_percobaan);
    }

    public function test_menjawab_tanpa_memilih_nama_diarahkan_ke_daftar_tahap(): void
    {
        $soal = SoalLatihan::factory()->create();

        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'A'])
            ->assertRedirect(route('siswa.latihan.index'))
            ->assertSessionHas('error', 'Masuk dulu dengan nama dan kode aksesmu sebelum mengerjakan latihan.');

        $this->assertDatabaseCount('jawaban_latihan', 0);
    }

    public function test_jawaban_di_luar_pilihan_a_sampai_d_ditolak(): void
    {
        $soal = SoalLatihan::factory()->create();
        $this->pilihSiswa(Siswa::factory()->create());

        $this->post(route('siswa.latihan.jawab', $soal->id), ['jawaban' => 'E'])
            ->assertSessionHasErrors('jawaban');
        $this->post(route('siswa.latihan.jawab', $soal->id), [])
            ->assertSessionHasErrors(['jawaban' => 'Pilih salah satu jawaban dulu.']);

        $this->assertDatabaseCount('jawaban_latihan', 0);
    }

    public function test_peringkat_bulan_ini_hanya_menghitung_xp_bulan_berjalan_dan_xp_sama_berbagi_nomor(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 15));
        [$soalLama, $soalBaru] = SoalLatihan::factory()->count(2)->create(['xp' => 10]);
        [$ani, $budi, $citra] = Siswa::factory()->count(3)->create(['rombel' => 'PPLG XI-3']);
        $this->catatBenar($ani, $soalLama, '2026-11-20 08:00:00');
        $this->catatBenar($ani, $soalBaru, '2026-12-02 08:00:00');
        $this->catatBenar($budi, $soalBaru, '2026-12-03 08:00:00');
        $this->catatBenar($citra, $soalLama, '2026-11-25 08:00:00');
        $this->pilihSiswa($ani);

        $response = $this->get(route('siswa.latihan.peringkat'))->assertOk();

        $bulanIni = $response->viewData('peringkatBulanIni');
        $this->assertSame([$ani->id, $budi->id], $bulanIni->pluck('id')->all());
        $this->assertSame([1, 1], $bulanIni->pluck('peringkat')->all());

        // budi dan citra sama-sama 10 XP: citra selesai lebih dulu, jadi di atas
        $sepanjangMasa = $response->viewData('peringkatSepanjangMasa');
        $this->assertSame([$ani->id, $citra->id, $budi->id], $sepanjangMasa->pluck('id')->all());
        $this->assertSame([20, 10, 10], $sepanjangMasa->pluck('total_xp')->all());
        $this->assertSame([1, 2, 2], $sepanjangMasa->pluck('peringkat')->all());
    }

    public function test_peringkat_rombel_tidak_menampilkan_siswa_rombel_lain(): void
    {
        $soal = SoalLatihan::factory()->create();
        $siswa = Siswa::factory()->create(['rombel' => 'PPLG XI-3']);
        $rombelLain = Siswa::factory()->create(['rombel' => 'PPLG XI-1']);
        $this->catatBenar($siswa, $soal, now());
        $this->catatBenar($rombelLain, $soal, now());
        $this->pilihSiswa($siswa);

        $this->get(route('siswa.latihan.peringkat', ['lingkup' => 'rombel']))
            ->assertViewHas('peringkatSepanjangMasa', fn ($peringkat) => $peringkat->pluck('id')->all() === [$siswa->id]);

        $this->get(route('siswa.latihan.peringkat', ['lingkup' => 'semua']))
            ->assertViewHas('peringkatSepanjangMasa', fn ($peringkat) => $peringkat->count() === 2);
    }

    private function pilihSiswa(Siswa $siswa): void
    {
        $this->post(route('siswa.masuk'), ['siswa_id' => $siswa->id, 'kode_akses' => $siswa->nis]);
        $this->get(route('siswa.latihan.index'))->assertOk();
    }

    private function catatBenar(Siswa $siswa, SoalLatihan $soal, mixed $waktu): void
    {
        JawabanLatihan::create([
            'siswa_id' => $siswa->id,
            'soal_latihan_id' => $soal->id,
            'jawaban' => 'A',
            'is_benar' => true,
            'jumlah_percobaan' => 1,
            'xp_didapat' => $soal->xp,
            'waktu_benar' => $waktu,
        ]);
    }
}
