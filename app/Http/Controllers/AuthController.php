<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->boolean('langsung')) {
            $request->session()->forget('url.intended');
            return redirect()->route('login');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $ip = $request->ip();
        $attemptKey = "login-attempts:{$ip}";
        $lockKey = "login-lock:{$ip}";

        $maxAttempts = 3;
        // lama lockout
        $lockSeconds = 120;
        // counter kegagalan
        $attemptWindow = 1800;

        // masih dalam masa lockout?
        if ($lockedUntil = Cache::get($lockKey)) {
            return $this->lockoutResponse($request, $lockedUntil);
        }

        if (Auth::attempt($credentials)) {
            Cache::forget($attemptKey);
            $request->session()->regenerate();

            $tujuan = $request->session()->pull('url.intended');
            $halamanMahasiswa = [
                route('pengajuan-surat.create'),
                route('pengajuan-surat.riwayat'),
            ];

            $redirect = $request->user()->role === 'mahasiswa'
                && in_array($tujuan, $halamanMahasiswa, true)
                ? $tujuan : route('dashboard');

            if ($request->ajax()) {
                return response()->json(['redirect' => $redirect]);
            }

            return redirect()->to($redirect);
        }

        // gagal: catat percobaan
        Cache::add($attemptKey, 0, $attemptWindow);
        $attempts = Cache::increment($attemptKey);

        if ($attempts >= $maxAttempts) {
            $lockedUntil = now()->addSeconds($lockSeconds)->timestamp;
            Cache::put($lockKey, $lockedUntil, $lockSeconds);
            Cache::forget($attemptKey);
            return $this->lockoutResponse($request, $lockedUntil);
        }

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 422);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    private function lockoutResponse(Request $request, int $lockedUntil)
    {
        $seconds = max(1, $lockedUntil - now()->timestamp);

        if ($request->ajax()) {
            return response()->json([
                'lockout_seconds' => $seconds,
            ], 429);
        }

        return back()->with('lockout_seconds', $seconds)->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda');
    }
}