<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login berdasarkan role pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Memvalidasi email dan password.
        $request->authenticate();

        // Memperbarui session setelah login.
        $request->session()->regenerate();

        $user = $request->user();

        // Admin masuk ke dashboard admin.
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        // Customer masuk ke beranda toko.
        if ($user->hasRole('customer')) {
            return redirect()->route('home');
        }

        // Logout jika akun tidak memiliki role yang diizinkan.
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Akun ini belum memiliki role yang sesuai.',
            ]);
    }

    /**
     * Mengakhiri sesi login.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}