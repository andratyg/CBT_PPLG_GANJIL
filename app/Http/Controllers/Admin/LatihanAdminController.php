<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bab;
use App\Models\JawabanLatihan;
use App\Models\Rombel;
use App\Models\SoalLatihan;
use App\Models\TahapLatihan;
use Illuminate\Http\Request;

class LatihanAdminController extends Controller
{
    /**
     * Kelola tahap & soal latihan, serta lihat peringkat XP siswa
     */
    public function index(Request $request)
    {
        // 1. daftar tahap sesuai urutan, beserta jumlah soalnya
        $daftarTahap = TahapLatihan::with('bab')->withCount('soalLatihan')->orderBy('urutan')->orderBy('id')->get();

        // 2. tahap yang sedang dibuka guru (default: tahap pertama)
        $selectedTahap = $daftarTahap->firstWhere('id', (int) $request->query('tahap_id')) ?? $daftarTahap->first();
        $daftarSoal = collect();
        if ($selectedTahap) {
            $daftarSoal = SoalLatihan::where('tahap_latihan_id', $selectedTahap->id)
                ->withCount(['jawabanLatihan as jumlah_benar' => function ($query) {
                    $query->where('is_benar', true);
                }])
                ->orderBy('urutan')
                ->orderBy('id')
                ->get();
        }

        // 3. peringkat sepanjang masa, bisa disaring per rombel
        $rombelDipilih = $request->query('rombel');

        return view('admin.latihan.index', [
            'daftarTahap' => $daftarTahap,
            'selectedTahap' => $selectedTahap,
            'daftarSoal' => $daftarSoal,
            'daftarBab' => Bab::orderBy('id')->get(['id', 'nama_bab']),
            'daftarRombel' => Rombel::orderBy('nama')->pluck('nama'),
            'rombelDipilih' => $rombelDipilih,
            'peringkat' => JawabanLatihan::peringkat($rombelDipilih ?: null, false),
        ]);
    }

    public function storeTahap(Request $request)
    {
        $validated = $request->validate($this->aturanTahap(), $this->pesanTahap());

        $tahap = TahapLatihan::create($validated);

        return redirect()->route('admin.latihan', ['tahap_id' => $tahap->id])
            ->with('success', "Tahap '{$tahap->judul}' berhasil ditambahkan.");
    }

    public function updateTahap(Request $request, int $id)
    {
        $tahap = TahapLatihan::findOrFail($id);
        $validated = $request->validate($this->aturanTahap(), $this->pesanTahap());

        $tahap->update($validated);

        return redirect()->route('admin.latihan', ['tahap_id' => $tahap->id])
            ->with('success', "Tahap '{$tahap->judul}' berhasil diperbarui.");
    }

    public function destroyTahap(int $id)
    {
        // soal dan jawaban siswa di tahap ini ikut terhapus (cascade di database)
        $tahap = TahapLatihan::findOrFail($id);
        $judul = $tahap->judul;
        $tahap->delete();

        return redirect()->route('admin.latihan')->with('success', "Tahap '{$judul}' beserta soalnya berhasil dihapus.");
    }

    public function storeSoal(Request $request)
    {
        $validated = $request->validate(
            ['tahap_latihan_id' => 'required|exists:tahap_latihan,id'] + $this->aturanSoal(),
            $this->pesanSoal()
        );
        $validated['is_pengayaan'] = $request->boolean('is_pengayaan');

        SoalLatihan::create($validated);

        return redirect()->route('admin.latihan', ['tahap_id' => $validated['tahap_latihan_id']])
            ->with('success', 'Soal latihan berhasil ditambahkan.');
    }

    public function updateSoal(Request $request, int $id)
    {
        $soal = SoalLatihan::findOrFail($id);
        $validated = $request->validate($this->aturanSoal(), $this->pesanSoal());
        $validated['is_pengayaan'] = $request->boolean('is_pengayaan');

        $soal->update($validated);

        return redirect()->route('admin.latihan', ['tahap_id' => $soal->tahap_latihan_id])
            ->with('success', 'Soal latihan berhasil diperbarui.');
    }

    public function destroySoal(int $id)
    {
        $soal = SoalLatihan::findOrFail($id);
        $tahapId = $soal->tahap_latihan_id;
        $soal->delete();

        return redirect()->route('admin.latihan', ['tahap_id' => $tahapId])
            ->with('success', 'Soal latihan berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function aturanTahap(): array
    {
        return [
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'bab_id' => 'nullable|exists:bab,id',
            'urutan' => 'required|integer|min:1',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pesanTahap(): array
    {
        return [
            'judul.required' => 'Judul tahap wajib diisi.',
            'urutan.required' => 'Urutan tahap wajib diisi.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function aturanSoal(): array
    {
        return [
            'pertanyaan' => 'required|string',
            'pilihan_a' => 'required|string|max:255',
            'pilihan_b' => 'required|string|max:255',
            'pilihan_c' => 'required|string|max:255',
            'pilihan_d' => 'required|string|max:255',
            'kunci_jawaban' => 'required|in:A,B,C,D',
            'hint' => 'nullable|string',
            'pembahasan' => 'nullable|string',
            'xp' => 'required|integer|min:1|max:100',
            'urutan' => 'required|integer|min:1',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pesanSoal(): array
    {
        return [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'pilihan_a.required' => 'Pilihan A wajib diisi.',
            'pilihan_b.required' => 'Pilihan B wajib diisi.',
            'pilihan_c.required' => 'Pilihan C wajib diisi.',
            'pilihan_d.required' => 'Pilihan D wajib diisi.',
            'kunci_jawaban.required' => 'Kunci jawaban wajib dipilih.',
            'xp.required' => 'XP soal wajib diisi.',
        ];
    }
}
