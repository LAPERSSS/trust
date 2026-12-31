<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function formMasuk(Request $request)
    {
        if (!Pengguna::where('peran', 'admin')->exists()) {
            return redirect()->route('daftar');
        }
        if ($request->filled('pelatihan')) {
            session(['url.intended' => route('jadwal', ['id' => $request->integer('pelatihan')])]);
        }

        return view('auth.masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['username' => 'required|string|max:50', 'sandi' => 'required|string']);
        $kunciAkun = 'masuk|' . mb_strtolower($data['username']) . '|' . $request->ip();
        $kunciIp = 'masuk-ip|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunciAkun, 5) || RateLimiter::tooManyAttempts($kunciIp, 30)) {
            return back()->withErrors(['username' => 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.'])->onlyInput('username');
        }

        if (!Auth::attempt(['username' => $data['username'], 'password' => $data['sandi']])) {
            RateLimiter::hit($kunciAkun, 900);
            RateLimiter::hit($kunciIp, 900);

            return back()->withErrors(['username' => 'Username atau kata sandi salah.'])->onlyInput('username');
        }

        RateLimiter::clear($kunciAkun);
        $request->session()->regenerate();

        return redirect()->intended($request->user()->peran === 'admin' ? route('pelatihan.index') : route('jadwal'));
    }

    public function formDaftar(Request $request)
    {
        $adminPertama = $this->cekAdminPertama($request);

        return view('auth.daftar', compact('adminPertama'));
    }

    public function daftar(Request $request)
    {
        $adminPertama = $this->cekAdminPertama($request);
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'regex:/^[A-Za-z0-9._-]{3,50}$/D', 'unique:pengguna,username'],
            'sandi' => 'required|string|min:10|max:72|same:ulang',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'sandi' => Hash::make($data['sandi']),
            'peran' => $adminPertama ? 'admin' : 'user',
        ]);
        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->intended($adminPertama ? route('pelatihan.index') : route('jadwal'));
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('jadwal');
    }

    // Admin pertama hanya boleh dibuat dari komputer server
    private function cekAdminPertama(Request $request): bool
    {
        $adminPertama = !Pengguna::where('peran', 'admin')->exists();
        abort_if($adminPertama && !in_array($request->ip(), ['127.0.0.1', '::1'], true), 503);

        return $adminPertama;
    }
}
