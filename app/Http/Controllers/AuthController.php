<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Loyalty, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Pendaftaran member mandiri oleh customer.
     * - Customer baru: dibuatkan No Member otomatis + saldo poin 0.
     * - Sudah pernah didaftarkan kasir (punya No Member, belum punya akun):
     *   isi No Member + No Telepon yang sama, akun akan dihubungkan dan poin lama tetap.
     * Setelah daftar, customer langsung masuk (login otomatis).
     */
    public function register(Request $request)
    {
        $d = $request->validate([
            'nama'       => 'required|string|max:100',
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'email'      => 'required|email|max:100|unique:users,email',
            'password'   => 'required|string|min:6|confirmed',
            'no_member'  => 'nullable|string|max:20',
        ], [
            'no_telepon.regex'   => 'No telepon hanya boleh berisi angka (8–20 digit).',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan masuk.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $customer = null;
        if (! empty($d['no_member'])) {
            $customer = Customer::where('no_member', strtoupper(trim($d['no_member'])))->first();
            if (! $customer || $customer->user_id || self::angka($customer->no_telepon) !== self::angka($d['no_telepon'])) {
                throw ValidationException::withMessages([
                    'no_member' => 'No Member dan No Telepon tidak cocok, atau member ini sudah punya akun. Kosongkan No Member untuk daftar sebagai member baru, atau tanyakan ke kasir.',
                ]);
            }
        }

        $user = DB::transaction(function () use ($d, $customer) {
            $user = User::create([
                'name' => $d['nama'], 'email' => $d['email'],
                'password' => $d['password'], 'role' => 'customer',
            ]);

            if ($customer) {
                $customer->update(['user_id' => $user->id]);
                Loyalty::firstOrCreate(['customer_id' => $customer->id], ['total_poin' => 0]);
            } else {
                $customer = Customer::create([
                    'user_id' => $user->id, 'nama' => $d['nama'],
                    'no_telepon' => trim($d['no_telepon']), 'no_member' => Customer::nomorMemberBaru(),
                ]);
                Loyalty::create(['customer_id' => $customer->id, 'total_poin' => 0]);
            }
            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $no = $user->customer->no_member;
        return redirect()->route('customer.poin')
            ->with('ok', "Selamat datang, {$user->name}! No Member Anda {$no}. Sebutkan nomor ini di kasir setiap belanja untuk mengumpulkan poin.");
    }

    /** Samakan format no telepon: ambil angka saja, +62/62 di depan diganti 0. */
    private static function angka(?string $tel): string
    {
        $n = preg_replace('/\D/', '', (string) $tel);
        return preg_replace('/^62/', '0', $n);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
