<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $response = Http::timeout(config('services.supabase.timeout'))
                ->withHeaders(['apikey' => config('services.supabase.key')])
                ->acceptJson()
                ->post(rtrim((string) config('services.supabase.url'), '/') . '/auth/v1/token?grant_type=password', [
                    'email'    => $data['email'],
                    'password' => $data['password'],
                ]);
        } catch (ConnectionException $e) {
            report($e);

            return back()->withInput($request->only('email'))
                ->with('error', 'Layanan login sedang tidak dapat dihubungi. Silakan coba beberapa saat lagi.');
        }

        if ($response->failed()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $authUserId = $response->json('user.id');
        $profil = DB::table('users')->where('auth_user_id', $authUserId)->first();

        if (! $profil) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Profil pengguna tidak ditemukan.']);
        }

        if ($profil->role !== 'admin' || ! $profil->status_aktif) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini tidak memiliki akses admin.']);
        }

        $request->session()->regenerate();
        $request->session()->put('admin', [
            'id_user'  => $profil->id_user,
            'nama'     => $profil->nama,
            'email'    => $profil->email,
            'username' => $profil->username,
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }
}