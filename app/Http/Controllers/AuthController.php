<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses submit form login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // 1. Jika role adalah admin, langsung ke dashboard admin
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            // 2. Jika siswa belum onboarding, arahkan ke onboarding dulu
            if (!$user->hasCompletedOnboarding()) {
                return redirect()->route('onboarding');
            }

            // 3. Jika siswa sudah onboarding, lanjut ke beranda siswa
            return redirect()->intended(route('beranda'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman register
    public function showRegisterForm()
    {
        $rayonList = self::getRayonPsList();
        return view('auth.register', compact('rayonList'));
    }

    public static function getRayonPsList(): array
    {
        return [
            'Ciawi 1'   => 'pa jm',
            'Ciawi 2'   => 'bu eni',
            'Ciawi 3'   => 'pa rudi',
            'Ciawi 4'   => 'pa asep',
            'Cisarua 1' => 'pa irawan',
            'Cisarua 2' => 'bu erni',
            'Cibedug 1' => 'bu linda',
            'Cicurug 1' => 'pa dede',
            'Sukasari 1'=> 'bu diah',
            'Tajur 1'   => 'pa andri',
            'Wikrama 1' => 'bu maya',
        ];
    }

    // Memproses submit form register (nama, nis, rayon, email, password min 8)
    public function register(Request $request)
    {
        $rayonList = self::getRayonPsList();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'nis'      => ['required', 'string', 'max:20'],
            'rayon'    => ['required', 'string', 'in:' . implode(',', array_keys($rayonList))],
            'email'    => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'nis.required'      => 'NIS siswa wajib diisi.',
            'rayon.required'    => 'Pilihan Rayon wajib dipilih.',
            'rayon.in'          => 'Rayon yang dipilih tidak valid.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal harus 8 karakter.',
        ]);

        $pembimbingSiswa = $rayonList[$validated['rayon']] ?? 'pa jm';

        $user = User::create([
            'name'             => $validated['name'],
            'nis'              => $validated['nis'],
            'rayon'            => $validated['rayon'],
            'pembimbing_siswa' => $pembimbingSiswa,
            'sekolah'          => 'SMK Wikrama Bogor',
            'email'            => $validated['email'],
            'password'         => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        // Setelah daftar, langsung ke Langkah 3: Onboarding (Pilih Kelas & Rombel)
        return redirect()->route('onboarding');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
