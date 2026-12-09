<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    /**
     * Display the 2FA setup/status page.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        abort_unless($user->isSuperAdmin(), 403);

        return view('profile.two-factor', [
            'user' => $user,
        ]);
    }

    /**
     * Generate a new 2FA secret and show QR code for setup.
     */
    public function enable(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isSuperAdmin(), 403);

        if ($user->two_factor_enabled) {
            return Redirect::route('two-factor.setup')
                ->with('error', '2FA sudah aktif pada akun Anda.');
        }

        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        // Store secret temporarily (not yet enabled)
        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => false,
        ]);

        return Redirect::route('two-factor.setup')
            ->with('status', 'two-factor-secret-generated');
    }

    /**
     * Confirm and activate 2FA by verifying the first TOTP code.
     */
    public function confirmEnable(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isSuperAdmin(), 403);

        $request->validate([
            'two_factor_code' => ['required', 'string', 'size:6'],
        ]);

        if (empty($user->two_factor_secret)) {
            return Redirect::route('two-factor.setup')
                ->with('error', 'Silakan generate secret key terlebih dahulu.');
        }

        if ($user->two_factor_enabled) {
            return Redirect::route('two-factor.setup')
                ->with('error', '2FA sudah aktif pada akun Anda.');
        }

        // Verify the code
        if (!$user->verifyTwoFactorCode($request->input('two_factor_code'))) {
            return Redirect::route('two-factor.setup')
                ->withErrors(['two_factor_code' => 'Kode 2FA tidak valid. Silakan coba lagi.'])
                ->with('status', 'two-factor-secret-generated');
        }

        // Activate 2FA
        $user->update([
            'two_factor_enabled' => true,
        ]);

        // Log activity
        if (function_exists('activity')) {
            activity()
                ->performedOn($user)
                ->log('Two-factor authentication enabled');
        }

        return Redirect::route('two-factor.setup')
            ->with('success', '2FA berhasil diaktifkan! Akun Anda sekarang lebih aman.');
    }

    /**
     * Disable 2FA on the user's account.
     */
    public function disable(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isSuperAdmin(), 403);

        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ]);

        // Log activity
        if (function_exists('activity')) {
            activity()
                ->performedOn($user)
                ->log('Two-factor authentication disabled');
        }

        return Redirect::route('two-factor.setup')
            ->with('success', '2FA berhasil dinonaktifkan.');
    }
}
