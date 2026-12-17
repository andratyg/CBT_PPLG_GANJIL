<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AksesController extends Controller
{
    /**
     * Siswa masuk dengan memilih nama lalu mengetik kode akses (awalnya NIS)
     */
    public function masuk(Request $request)
    {
        // 1. validasi input
        $request->validate([
            'siswa_id' => 'required|integer|exists:siswa,id',
            'kode_akses' => 'required|string|max:50',
        ], [
            'siswa_id.required' => 'Pilih namamu terlebih dahulu.',
            'siswa_id.exists' => 'Nama siswa tidak ditemukan.',
            'kode_akses.required' => 'Kode akses wajib diisi.',
        ]);

        // 2. batasi percobaan: maksimal 5 kali salah per menit untuk siswa ini dari perangkat ini
        $kunciBatas = 'masuk-siswa:' . $request->siswa_id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunciBatas, 5)) {
            $pesan = 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunciBatas) . ' detik.';

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $pesan], 429);
            }

            return back()->withErrors(['kode_akses' => $pesan])->withInput($request->only('siswa_id'));
        }

        // 3. cek kode akses
        $siswa = Siswa::findOrFail($request->siswa_id);
        if (!$siswa->cocokKodeAkses((string) $request->kode_akses)) {
            RateLimiter::hit($kunciBatas, 60);

            throw ValidationException::withMessages(['kode_akses' => 'Kode akses salah.']);
        }

        // 4. berhasil: ganti id session (mencegah session fixation) lalu simpan siswa yang masuk
        RateLimiter::clear($kunciBatas);
        $request->session()->regenerate();
        session(['active_siswa_id' => $siswa->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'siswa' => ['id' => $siswa->id, 'nama' => $siswa->nama, 'rombel' => $siswa->rombel],
                'csrf_token' => csrf_token(),
            ]);
        }

        // 5. kembali ke halaman asal
        return redirect($this->alamatKembali($request->input('kembali')))
            ->with('pesan_akses', "Halo {$siswa->nama}, kamu sudah masuk.");
    }

    /**
     * Siswa keluar supaya siswa lain bisa masuk di komputer yang sama
     */
    public function keluar(Request $request)
    {
        $request->session()->forget('active_siswa_id');

        return redirect()->route('home')->with('pesan_akses', 'Kamu sudah keluar. Siswa lain bisa masuk dengan namanya sendiri.');
    }

    /**
     * Halaman ganti kode akses milik siswa yang sedang masuk
     */
    public function formGantiKode()
    {
        $siswa = Siswa::yangMasuk();
        if (!$siswa) {
            return redirect()->route('home')->with('error', 'Masuk dulu dengan nama dan kode aksesmu.');
        }

        return view('siswa.kode-akses', ['activeSiswa' => $siswa]);
    }

    /**
     * Menyimpan kode akses baru buatan siswa
     */
    public function gantiKode(Request $request)
    {
        // 1. hanya siswa yang sudah masuk
        $siswa = Siswa::yangMasuk();
        if (!$siswa) {
            return redirect()->route('home')->with('error', 'Masuk dulu dengan nama dan kode aksesmu.');
        }

        // 2. validasi input
        $request->validate([
            'kode_lama' => 'required|string',
            'kode_baru' => 'required|string|min:6|max:50|confirmed|different:kode_lama|not_in:' . $siswa->nis,
        ], [
            'kode_lama.required' => 'Kode akses lama wajib diisi.',
            'kode_baru.required' => 'Kode akses baru wajib diisi.',
            'kode_baru.min' => 'Kode akses baru minimal 6 karakter.',
            'kode_baru.max' => 'Kode akses baru maksimal 50 karakter.',
            'kode_baru.confirmed' => 'Ulangi kode akses baru dengan sama persis.',
            'kode_baru.different' => 'Kode akses baru harus berbeda dari kode lama.',
            'kode_baru.not_in' => 'Kode akses baru tidak boleh sama dengan NIS.',
        ]);

        // 3. kode lama harus benar
        if (!$siswa->cocokKodeAkses((string) $request->kode_lama)) {
            throw ValidationException::withMessages(['kode_lama' => 'Kode akses lama salah.']);
        }

        // 4. simpan kode baru (otomatis di-hash oleh cast 'hashed' di model Siswa)
        $siswa->kode_akses = $request->kode_baru;
        $siswa->save();

        return redirect()->route('siswa.kode-akses')
            ->with('success', 'Kode akses berhasil diganti. Pakai kode baru ini saat masuk berikutnya.');
    }

    /**
     * Alamat tujuan setelah masuk. Hanya alamat di aplikasi ini, misalnya "/tugas", bukan "//situs-lain.com"
     */
    private function alamatKembali(?string $kembali): string
    {
        if ($kembali && str_starts_with($kembali, '/') && !str_starts_with($kembali, '//') && !str_contains($kembali, '\\')) {
            return $kembali;
        }

        return route('home');
    }
}
