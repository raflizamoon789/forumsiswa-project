<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('posts.index');
        }
        return view('auth.login');
    }

    // Proses login siswa / moderator / admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Username atau NIS wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        // Cari pengguna berdasarkan NIS, username, atau email
        $user = User::where('nis', $loginInput)
            ->orWhere('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            return redirect()->intended(route('posts.index'))
                ->with('success', 'Selamat datang kembali, ' . ($user->name ?? $user->username) . '!');
        }

        return back()
            ->withInput($request->only('login', 'remember'))
            ->withErrors([
                'login' => 'Username atau password salah, silakan coba lagi.',
            ]);
    }

    // Menampilkan halaman registrasi siswa
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('posts.index');
        }
        return view('auth.register');
    }

    // Proses pendaftaran akun siswa baru
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'nis' => 'required|string|max:20|unique:users,nis',
            'email' => 'required|string|email|max:255|unique:users,email',
            'username' => 'required|string|max:20|alpha_dash|unique:users,username',
            'password' => ['required', Password::min(8)],
            'password_confirmation' => 'required|same:password',
        ], [
            'nis.unique' => 'NIS ini sudah terdaftar, silakan login',
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain atau login',
            'username.unique' => 'Username ini sudah digunakan, silakan pilih username lain',
            'username.alpha_dash' => 'Username hanya boleh terdiri dari huruf, angka, strip, dan garis bawah',
            'password.min' => 'Password minimal 8 karakter',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok dengan password yang dimasukkan',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'nis' => $validated['nis'],
            'email' => strtolower($validated['email']),
            'username' => strtolower($validated['username']),
            'password' => Hash::make($validated['password']),
            'role' => 'siswa', // Default registrasi siswa
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('communities.index')
            ->with('success', 'Akun berhasil dibuat! Selamat datang di ForumSiswa.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');
    }
}
