<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $googleConfigured = filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));

        return view('auth.login', compact('googleConfigured'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
            ->onlyInput('email');
    }

    public function showRegister(): View
    {
        $googleConfigured = filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));

        return view('auth.register', compact('googleConfigured'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'staff',
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di Nada Merdu Studio.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        $redirectUri = config('services.google.redirect');

        if (! filled($clientId) || ! filled($clientSecret)) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Google OAuth belum dikonfigurasi. Isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env terlebih dahulu.',
            ]);
        }

        $redirectHost = parse_url($redirectUri, PHP_URL_HOST);
        $redirectScheme = parse_url($redirectUri, PHP_URL_SCHEME) ?: $request->getScheme();
        $redirectPort = parse_url($redirectUri, PHP_URL_PORT);

        if ($redirectHost && $request->getHost() !== $redirectHost) {
            $canonicalOrigin = $redirectScheme.'://'.$redirectHost.($redirectPort ? ':'.$redirectPort : '');

            return redirect()->away($canonicalOrigin.'/auth/google');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->save();

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('google_oauth_state');

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Login Google dibatalkan atau gagal diotorisasi.',
            ]);
        }

        if (! $expectedState || $expectedState !== $request->string('state')->toString()) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Sesi OAuth tidak valid. Silakan ulangi login dengan Google.',
            ]);
        }

        $code = $request->string('code')->toString();
        if ($code === '') {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Kode otorisasi Google tidak ditemukan.',
            ]);
        }

        $httpClient = (app()->isLocal() && ! ini_get('curl.cainfo') && ! ini_get('openssl.cafile'))
            ? Http::withoutVerifying()
            : Http::asForm();

        try {
            $tokenResponse = $httpClient->asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
                'code' => $code,
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Gagal terhubung ke server Google OAuth: '.$e->getMessage(),
            ]);
        }

        if (! $tokenResponse->successful()) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Gagal menukar token dengan Google. Periksa kembali kredensial OAuth dan Redirect URI.',
            ]);
        }

        $accessToken = $tokenResponse->json('access_token');

        try {
            $profileClient = (app()->isLocal() && ! ini_get('curl.cainfo') && ! ini_get('openssl.cafile'))
                ? Http::withoutVerifying()
                : Http::withToken($accessToken);
            $profileResponse = $profileClient->withToken($accessToken)->get('https://openidconnect.googleapis.com/v1/userinfo');
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Gagal mengambil profil akun dari Google: '.$e->getMessage(),
            ]);
        }

        if (! $profileResponse->successful()) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Gagal mengambil profil akun dari Google.',
            ]);
        }

        $profile = $profileResponse->json();
        $googleId = (string) ($profile['sub'] ?? '');
        $email = (string) ($profile['email'] ?? '');
        $name = (string) ($profile['name'] ?? 'Pengguna Google');
        $avatar = isset($profile['picture']) ? (string) $profile['picture'] : null;

        if ($email === '' || $googleId === '') {
            return redirect()->route('login')->withErrors([
                'oauth' => 'Akun Google tidak menyertakan alamat email yang valid.',
            ]);
        }

        $user = User::where('oauth_provider', 'google')
            ->where('oauth_id', $googleId)
            ->first()
            ?? User::where('email', $email)->first();

        if ($user) {
            $user->update([
                'oauth_provider' => 'google',
                'oauth_id' => $googleId,
                'avatar' => $avatar ?? $user->avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'role' => 'staff',
                'password' => null,
                'oauth_provider' => 'google',
                'oauth_id' => $googleId,
                'avatar' => $avatar,
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Berhasil masuk menggunakan akun Google.');
    }
}
