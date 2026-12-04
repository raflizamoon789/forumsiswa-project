<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\User;
use App\Support\UserRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRoute());
        }
        return view('auth.login');
    }

    // Proses login siswa / moderator / admin dengan multi-identifier & rate limiter
    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($data['login']);
        $key   = Str::transliterate(Str::lower($login) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        // Deteksi jenis identifier: email -> nis -> username
        $field = match (true) {
            filter_var($login, FILTER_VALIDATE_EMAIL) !== false => 'email',
            User::where('nis', $login)->exists()               => 'nis',
            default                                            => 'username',
        };

        if (! Auth::attempt([$field => $login, 'password' => $data['password']])) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'login' => 'NIS/username/email atau password salah.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route($request->user()->homeRoute()));
    }

    // Menampilkan halaman registrasi siswa
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRoute());
        }

        $communities = Community::orderBy('name')->get(['id', 'name', 'icon']);
        return view('auth.register', compact('communities'));
    }

    // Proses pendaftaran akun siswa baru dalam database transaction
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => UserRules::name(),
            'nis'           => UserRules::nis(),
            'username'      => UserRules::username(),
            'email'         => UserRules::email(),
            'password'      => array_merge(UserRules::password(true), ['confirmed']),
            'communities'   => ['sometimes', 'array', 'max:5'],
            'communities.*' => ['integer', 'exists:communities,id'],
        ]);

        // users + community_user: keduanya berhasil atau keduanya dibatalkan
        DB::transaction(function () use ($data) {
            $user = (new User)->forceFill([
                'name'     => $data['name'],
                'nis'      => $data['nis'],
                'username' => strtolower($data['username']),
                'email'    => strtolower($data['email']),
                'password' => Hash::make($data['password']),
                'role'     => 'siswa',      // role selalu siswa, tidak pernah dari request
            ]);
            $user->save();

            $ids = array_unique($data['communities'] ?? []);
            if ($ids) {
                $user->communities()->attach(
                    collect($ids)->mapWithKeys(fn ($id) => [$id => ['created_at' => now()]])->all()
                );
            }
        });

        return redirect()->route('login')
            ->with('success', 'Akun berhasil didaftarkan, silakan login.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
