<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Indicates whether the user needs 2FA challenge.
     */
    public bool $needsTwoFactorChallenge = false;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'website' => ['nullable', 'prohibited'], // Honeypot - must be empty
            'captcha' => ['required', 'numeric', function (string $attribute, mixed $value, \Closure $fail) {
                $answer = session('captcha_answer');
                if ($answer === null || (int) $value !== $answer) {
                    $fail('Jawaban captcha salah. Silakan coba lagi.');
                }
            }],
            'two_factor_code' => ['nullable', 'string', 'size:6'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        // Check if user requires 2FA
        $user = Auth::user();

        if ($user->hasTwoFactorEnabled()) {
            $twoFactorCode = $this->input('two_factor_code');

            if ($twoFactorCode && $user->verifyTwoFactorCode($twoFactorCode)) {
                // Valid 2FA code provided on login form - proceed normally
                return;
            }

            if ($twoFactorCode) {
                // Invalid code provided
                Auth::guard('web')->logout();
                RateLimiter::hit($this->throttleKey());

                throw ValidationException::withMessages([
                    'two_factor_code' => 'Kode 2FA tidak valid. Silakan coba lagi.',
                ]);
            }

            // No code provided - flag for 2FA challenge redirect
            Auth::guard('web')->logout();
            $this->needsTwoFactorChallenge = true;
        }
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
