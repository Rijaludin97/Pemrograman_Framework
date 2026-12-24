<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login + validasi peran (Member / Admin).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();
        $selectedRole = $request->input('login_role'); // 'member' atau 'admin'
        $userRole = $user->role ?? 'member';

        if ($selectedRole === 'member' && $userRole === 'admin') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun admin tidak bisa masuk melalui mode Member. Silakan pilih mode Admin.',
            ]);
        }

        if ($selectedRole === 'admin' && $userRole !== 'admin') {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan petugas admin. Silakan pilih mode Member.',
            ]);
        }

        $request->session()->regenerate();

        return $userRole === 'admin'
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('member.catalog'));
    }

    /**
     * Keluar / logout sesi.
     */
    public function destroy(\Illuminate\Http\Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}