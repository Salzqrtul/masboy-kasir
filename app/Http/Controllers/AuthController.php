<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
            'role'     => 'required|in:admin,kasir,customer',
        ]);

        $key = 'login:' . Str::lower($cred['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $menit = (int) ceil(RateLimiter::availableIn($key) / 60);
            throw ValidationException::withMessages(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$menit} menit."]);
        }

        if (Auth::attempt(['email' => $cred['email'], 'password' => $cred['password'], 'role' => $cred['role']])) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            return redirect()->route(Auth::user()->role === 'customer' ? 'customer.poin' : 'beranda');
        }

        RateLimiter::hit($key, 300);
        throw ValidationException::withMessages(['email' => 'Email, password, atau role tidak sesuai.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
