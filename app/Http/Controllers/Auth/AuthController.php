<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran akun staf.
     */
    public function showRegisterForm(): View
    {
        $unitKerjas = UnitKerja::orderBy('nama')->get();

        return view('auth.register', compact('unitKerjas'));
    }

    /**
     * Memproses pendaftaran pengguna baru.
     * Role secara tegas disetel ke 'staf' agar pendaftaran publik tidak dapat memilih peran 'admin'.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            'unit_kerja_id' => ['nullable', 'exists:unit_kerjas,id'],
            'jabatan'       => ['nullable', 'string', 'max:255'],
        ], [
            'name.required'          => 'Nama lengkap wajib diisi.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email ini sudah terdaftar dalam sistem.',
            'password.required'      => 'Kata sandi wajib diisi.',
            'password.min'           => 'Kata sandi minimal harus terdiri dari 8 karakter.',
            'password.confirmed'     => 'Konfirmasi kata sandi tidak cocok.',
            'unit_kerja_id.exists'   => 'Unit kerja yang dipilih tidak valid.',
        ]);

        User::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'role'          => 'staf', // Hak akses admin tidak boleh didaftarkan dari form publik
            'unit_kerja_id' => $validated['unit_kerja_id'] ?? null,
            'jabatan'       => $validated['jabatan'] ?? null,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan masuk menggunakan akun baru Anda.');
    }

    /**
     * Menampilkan formulir login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna dan me-regenerate session jika berhasil.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if ($user->isAdmin()) {
                // Admin diarahkan ke dashboard pengelolaan inventaris
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali di Inventra!');
            }

            // Role Staf: sesi dipertahankan sesuai arsitektur yang benar.
            // Staf diarahkan ke halaman utama (/) sementara menunggu halaman staf (PBI-13 / PBI-21).
            // Rute /login dan /register tidak bisa dijadikan tujuan karena dilindungi middleware 'guest'.
            return redirect('/')->with('success', 'Selamat datang, ' . $user->name . '! Modul staf sedang dalam pengembangan.');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Menangani proses keluar (logout) secara aman dengan membatalkan sesi dan regenerasi CSRF token.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
