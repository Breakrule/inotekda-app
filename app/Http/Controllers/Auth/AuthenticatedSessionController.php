<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Generate simple math CAPTCHA
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        session(['captcha_a' => $a, 'captcha_b' => $b, 'captcha_answer' => $a + $b]);

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Handle 2FA challenge redirect
        if ($request->needsTwoFactorChallenge) {
            $user = User::where('email', $request->input('email'))->first();

            $request->session()->put('two_factor:user_id', $user->id);
            $request->session()->put('two_factor:remember', $request->boolean('remember'));
            $request->session()->put('two_factor:expires', now()->addMinutes(5)->timestamp);

            return redirect()->route('two-factor.challenge');
        }

        $user = $request->user();

        // Check if email is verified
        if (!$user->hasVerifiedEmail()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('verification.notice')
                ->with('status', 'Silakan verifikasi email Anda terlebih dahulu.');
        }

        // Update last login tracking
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $request->session()->regenerate();

        // Log successful login activity
        if (function_exists('activity')) {
            activity()
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ])
                ->log('User logged in successfully');
        }

        // Redirect based on role: super-admin → dashboard, user → inovasi.saya
        $redirectRoute = $user->isSuperAdmin()
            ? route('dashboard', absolute: false)
            : route('inovasi.saya', absolute: false);

        return redirect()->intended($redirectRoute);
    }

    /**
     * Display the two-factor challenge view.
     */
    public function showTwoFactorChallenge(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('two_factor:user_id')) {
            return redirect()->route('login');
        }

        // Check if challenge has expired
        $expires = $request->session()->get('two_factor:expires');
        if ($expires && now()->timestamp > $expires) {
            $request->session()->forget(['two_factor:user_id', 'two_factor:remember', 'two_factor:expires']);

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi 2FA telah habis. Silakan login kembali.']);
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verify the two-factor code and complete login.
     */
    public function verifyTwoFactor(Request $request): RedirectResponse
    {
        $request->validate([
            'two_factor_code' => ['required', 'string', 'size:6'],
        ]);

        $userId = $request->session()->get('two_factor:user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        // Check if challenge has expired
        $expires = $request->session()->get('two_factor:expires');
        if ($expires && now()->timestamp > $expires) {
            $request->session()->forget(['two_factor:user_id', 'two_factor:remember', 'two_factor:expires']);

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi 2FA telah habis. Silakan login kembali.']);
        }

        $user = User::find($userId);

        if (!$user || !$user->verifyTwoFactorCode($request->input('two_factor_code'))) {
            throw ValidationException::withMessages([
                'two_factor_code' => 'Kode 2FA tidak valid. Silakan coba lagi.',
            ]);
        }

        // 2FA verified - complete login
        $remember = $request->session()->get('two_factor:remember', false);
        $request->session()->forget(['two_factor:user_id', 'two_factor:remember', 'two_factor:expires']);

        Auth::login($user, $remember);

        // Check if email is verified
        if (!$user->hasVerifiedEmail()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('verification.notice')
                ->with('status', 'Silakan verifikasi email Anda terlebih dahulu.');
        }

        // Update last login tracking
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        $request->session()->regenerate();

        // Log successful login activity
        if (function_exists('activity')) {
            activity()
                ->withProperties([
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'two_factor' => true,
                ])
                ->log('User logged in successfully with 2FA');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Log logout activity before logging out
        if (Auth::check() && function_exists('activity')) {
            activity()->log('User logged out');
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
