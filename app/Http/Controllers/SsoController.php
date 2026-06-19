<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SsoController extends Controller
{
    /**
     * Handle SSO callback from Master Web.
     * Verifies the JWT token, finds or creates the local user, and logs them in.
     * Role is synced from Master Web on every login.
     */
    public function callback(Request $request)
    {
        $token = $request->input('token');

        if (!$token) {
            return redirect()->route('login')->withErrors(['sso' => 'Token SSO tidak ditemukan.']);
        }

        try {
            $payload = JWT::decode($token, new Key(config('sso.secret'), 'HS256'));
        } catch (\Firebase\JWT\ExpiredException $e) {
            return redirect()->route('login')->withErrors(['sso' => 'Token SSO sudah kadaluarsa. Silakan coba lagi dari Portal.']);
        } catch (\Exception $e) {
            Log::warning('SSO token verification failed', ['error' => $e->getMessage()]);
            return redirect()->route('login')->withErrors(['sso' => 'Token SSO tidak valid.']);
        }

        // Verify this token is intended for this app
        if (($payload->app ?? '') !== config('sso.app_slug')) {
            return redirect()->route('login')->withErrors(['sso' => 'Token tidak ditujukan untuk aplikasi ini.']);
        }

        // Prevent Token Replay by checking JTI against cache blocklist
        $jti = $payload->jti ?? null;
        if (!$jti) {
            return redirect()->route('login')->withErrors(['sso' => 'Token tidak memiliki JTI yang valid.']);
        }

        if (\Illuminate\Support\Facades\Cache::has('sso_jti_' . $jti)) {
            Log::warning('SSO token replay attack detected', ['jti' => $jti]);
            return redirect()->route('login')->withErrors(['sso' => 'Token ini sudah digunakan. Silakan login kembali melalui Portal.']);
        }

        // Cache the JTI to block future uses of this exact token
        \Illuminate\Support\Facades\Cache::put('sso_jti_' . $jti, true, now()->addSeconds(config('sso.token_ttl', 60)));

        // Map Master Web role to local role
        $localRole = ($payload->role ?? 'user') === 'super-admin' ? 'super-admin' : 'user';

        // Find or create local user by email
        $user = User::where('email', $payload->email)->first();

        if ($user) {
            // Sync role, name, and OPD from Master Web on every login
            $user->update([
                'name' => $payload->name,
                'role' => $localRole,
                'nama_opd' => $payload->opd_name ?? null,
            ]);
        } else {
            $user = User::create([
                'name' => $payload->name,
                'email' => $payload->email,
                'password' => bcrypt(bin2hex(random_bytes(16))),
                'role' => $localRole,
                'nama_opd' => $payload->opd_name ?? null,
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);

        // Redirect based on role: super-admin → dashboard, user → inovasi.saya
        $redirectRoute = $user->isSuperAdmin() ? route('dashboard') : route('inovasi.saya');

        return redirect()->intended($redirectRoute);
    }

    /**
     * SSO logout — log out locally and redirect back to Master Web.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $next = $request->input('next');
        
        // Prevent open redirect leaks - only allow internal or portal URLs
        if ($next && (str_contains($next, config('sso.master_url')) || str_contains($next, $request->getHost()))) {
            return redirect($next);
        }

        return redirect(rtrim(config('sso.master_url'), '/') . '/dashboard');
    }
}
