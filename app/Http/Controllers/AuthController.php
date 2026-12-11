<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** F1 — Tampilkan halaman masuk. */
    public function tampilMasuk(): View
    {
        return view('auth.masuk');
    }

    /** F1 — Proses masuk. */
    public function masuk(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi tidak valid.',
        ]);

        if (! Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi salah. Coba lagi ya.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('beranda'));
    }

    /** F1 — Tampilkan halaman daftar. */
    public function tampilDaftar(): View
    {
        return view('auth.daftar');
    }

    /** F1 — Proses pendaftaran akun baru. */
    public function daftar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama tidak valid.',
            'name.min' => 'Nama minimal 3 huruf.',
            'name.max' => 'Nama maksimal 50 huruf.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email terlalu panjang.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok atau belum diisi.',
        ]);

        $user = User::create($data);

        // Siapkan baris progres permainan untuk pengguna baru.
        GameService::pastikanProgres($user);

        Auth::login($user);

        return redirect()->route('karakter.buat')
            ->with('sukses', 'Akun berhasil dibuat. Sekarang buat karaktermu!');
    }

    /** Keluar dari aplikasi. */
    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk');
    }
}
