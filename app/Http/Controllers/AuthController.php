<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS  = 5;        // batas gagal login
    private const DECAY_SECONDS = 15 * 60;  // terkunci 15 menit

    /* ---------------- Register ---------------- */

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User();
        $user->forceFill([
            'name'               => $data['name'],
            'email'              => $data['email'],
            // Hash bcrypt + salt otomatis (satu arah) -> untuk verifikasi login
            'password'           => Hash::make($data['password']),
            // Enkripsi AES memakai APP_KEY (bisa di-decrypt) -> untuk demonstrasi tugas
            'password_encrypted' => Crypt::encryptString($data['password']),
        ])->save();

        return redirect()->route('login')->with('status', 'Registrasi berhasil. Silakan login.');
    }

    /* ---------------- Login ---------------- */

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Rate limiting per email + IP (anti brute force)
        $throttleKey = Str::lower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($throttleKey) / 60);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$minutes} menit.",
            ]);
        }

        // Auth::attempt membandingkan input dengan hash bcrypt di kolom `password`
        if (! Auth::attempt($credentials)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            // Pesan sama untuk email salah / password salah
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate(); // cegah session fixation

        return redirect()->intended(route('dashboard'));
    }

    /* ---------------- Dashboard & Logout ---------------- */

    public function dashboard()
    {
        return view('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
