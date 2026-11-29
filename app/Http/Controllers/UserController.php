<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Menangani pendaftaran/registrasi akun user baru.
     */
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
        ], [
            'name.required' => 'Nama Lengkap harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        // Simpan data ke database
        $createAccount = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        return redirect()->route('login')->with('success', 'Berhasil membuat akun, silakan login');
    }

    /**
     * Menangani proses autentikasi login pengguna/guru.
     */
    public function login(Request $request)
    {
        // Validasi input form login dipindahkan ke sini (bukan di routes/web.php)
        $validatedData = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        try {
            // 1. Cek autentikasi guru dari tabel guru jika ada
            if (class_exists(Guru::class)) {
                $guru = Guru::where('email', $validatedData['email'])->first();
                if ($guru && Hash::check($validatedData['password'], $guru->password)) {
                    // Ganti ID session setelah login agar tidak rentan session fixation
                    $request->session()->regenerate();

                    session([
                        'guru_id' => $guru->id,
                        'guru_nama' => $guru->nama ?? 'Guru',
                        'role' => 'guru',
                    ]);
                    return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
                }
            }

            // 2. Cek autentikasi user umum via Auth::attempt
            if (Auth::attempt($validatedData)) {
                $request->session()->regenerate();

                session([
                    'guru_id' => Auth::id(),
                    'guru_nama' => Auth::user()->name ?? 'Guru',
                    'role' => Auth::user()->role ?? 'guru',
                ]);

                if (Auth::user()->role === 'admin' || session('role') === 'guru') {
                    return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
                }

                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            }
        } catch (QueryException $e) {
            // Database belum siap: tampilkan pesan yang jujur, jangan dianggap password salah
            report($e);

            return redirect()->route('login')
                ->with('error', 'Tidak dapat terhubung ke database. Coba lagi beberapa saat.')
                ->withErrors(['login' => 'Tidak dapat terhubung ke database. Coba lagi beberapa saat.'])
                ->withInput($request->only('email'));
        }

        // Jika autentikasi gagal
        return redirect()->route('login')
            ->with('error', 'Email atau Password salah. Coba lagi!')
            ->withErrors(['login' => 'Email atau Password salah'])
            ->withInput($request->only('email'));
    }

    /**
     * Menangani proses logout user/guru.
     */
    public function logout(Request $request)
    {
        session()->forget(['guru_id', 'guru_nama', 'role']);
        Auth::logout();
        // Memastikan semua session yang ada dibuat invalid/expired
        $request->session()->invalidate();
        // Bikin ulang token session baru
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}
