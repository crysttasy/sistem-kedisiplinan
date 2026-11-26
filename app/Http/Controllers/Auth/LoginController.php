<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\CatatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $username = $credentials['username'];

        $credentials['status'] = 'aktif';

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $request->user()->update([
                'last_login_at' => now(),
            ]);

            CatatAktivitas::catat('Login', 'Login berhasil.', $request->user()->id);

            return redirect()->intended('/dashboard');
        }

        CatatAktivitas::catat('Login gagal', 'Username dicoba: ' . Str::limit($username, 100, ''), null);

        return back()->withErrors([
            'username' => 'Username atau password salah, atau akun tidak aktif.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Dicatat sebelum sesi dihapus, supaya nama pengguna masih diketahui.
        if ($request->user()) {
            CatatAktivitas::catat('Logout', 'Logout.', $request->user()->id);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}