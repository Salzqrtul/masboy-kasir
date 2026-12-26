<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Loyalty, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Http};
use Illuminate\Support\Str;

/**
 * Login / daftar dengan akun Google (OAuth 2.0, tanpa paket tambahan).
 * - Email sudah terdaftar  -> langsung masuk, role dibaca dari database.
 * - Email belum terdaftar  -> dibuat sebagai customer (member) baru + saldo poin 0.
 * Akun admin dan kasir tetap dibuat oleh admin; orang asing tidak bisa jadi kasir lewat Google.
 */
class GoogleAuthController extends Controller
{
    private function redirectUri(): string
    {
        return config('services.google.redirect') ?: route('google.callback');
    }

    public function redirect(Request $request)
    {
        if (! config('services.google.client_id')) {
            return redirect()->route('login')->withErrors(['email' => 'Login Google belum diatur.']);
        }

        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id'     => config('services.google.client_id'),
            'redirect_uri'  => $this->redirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $gagal = fn (string $pesan) => redirect()->route('login')->withErrors(['email' => $pesan]);

        $state = $request->session()->pull('google_state');
        if ($request->filled('error') || ! $request->filled('code')) {
            return $gagal('Login dengan Google dibatalkan.');
        }
        if (! $state || ! hash_equals($state, (string) $request->query('state'))) {
            return $gagal('Sesi login Google tidak valid. Silakan coba lagi.');
        }

        $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code'          => $request->query('code'),
            'client_id'     => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri'  => $this->redirectUri(),
            'grant_type'    => 'authorization_code',
        ]);
        if (! $token->ok() || ! $token->json('access_token')) {
            return $gagal('Gagal menghubungi Google. Silakan coba lagi.');
        }

        $info = Http::withToken($token->json('access_token'))
            ->get('https://openidconnect.googleapis.com/v1/userinfo');
        $email = strtolower((string) $info->json('email'));
        if (! $info->ok() || $email === '' || ! $info->json('email_verified')) {
            return $gagal('Email Google Anda belum terverifikasi.');
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            $nama = Str::limit($info->json('name') ?: Str::before($email, '@'), 100, '');
            $user = DB::transaction(function () use ($email, $nama) {
                $u = User::create([
                    'name' => $nama, 'email' => $email,
                    'password' => Str::random(40), 'role' => 'customer',
                ]);
                $c = Customer::create(['user_id' => $u->id, 'nama' => $nama, 'no_member' => Customer::nomorMemberBaru()]);
                Loyalty::create(['customer_id' => $c->id, 'total_poin' => 0]);
                return $u;
            });
            $baru = true;
        }

        Auth::login($user);
        $request->session()->regenerate();

        $r = redirect()->route($user->halamanAwal());
        if (! empty($baru) && $user->customer) {
            $r->with('ok', "Selamat datang, {$user->name}! No Member Anda {$user->customer->no_member}. Sebutkan nomor ini di kasir setiap belanja untuk mengumpulkan poin.");
        }
        return $r;
    }
}
