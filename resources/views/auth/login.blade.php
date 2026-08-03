<x-guest-layout>
    <header class="absolute top-0 left-0 p-6 z-10">
        <a href="{{ route('portal.index') }}"
            class="inline-flex items-center text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            Kembali ke Portal
        </a>
    </header>

    <div class="w-full max-w-6xl mx-auto p-4 sm:p-6 lg:p-8">
        <div
            class="relative grid grid-cols-1 md:grid-cols-2 min-h-[70vh] bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden">

            <div class="p-8 md:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full" x-data="{ showResetModal: false }">
                    <div class="text-center mb-8">
                        <x-optimized-image src="images/logo.png" alt="Logo Inotekda" class="mx-auto h-32 w-auto" />
                    </div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-slate-100 text-center">Login</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 text-center">Selamat datang kembali!
                        Silakan masuk ke akun Anda.</p>

                    <x-auth-session-status class="my-4" :status="session('status')" />

                    @php
                        $emailError = $errors->first('email');
                        $throttleSeconds = 0;
                        if ($emailError && (str_contains($emailError, 'detik') || str_contains($emailError, 'seconds') || str_contains(strtolower($emailError), 'terlalu banyak') || str_contains(strtolower($emailError), 'too many'))) {
                            preg_match('/(\d+)/', $emailError, $matches);
                            $throttleSeconds = isset($matches[1]) ? (int)$matches[1] : 60;
                        }
                    @endphp

                    @if ($throttleSeconds > 0)
                        <div x-data="{ 
                                seconds: {{ $throttleSeconds }},
                                totalSeconds: {{ $throttleSeconds }},
                                timer: null,
                                startTimer() {
                                    this.timer = setInterval(() => {
                                        if (this.seconds > 0) {
                                            this.seconds--;
                                        } else {
                                            clearInterval(this.timer);
                                        }
                                    }, 1000);
                                }
                            }" 
                            x-init="startTimer()"
                            class="my-4 p-5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 rounded-2xl">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-amber-200/80 dark:bg-amber-800/60 flex items-center justify-center text-amber-700 dark:text-amber-300 font-bold text-xs mt-0.5 flex-shrink-0">
                                    ⏱️
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-amber-900 dark:text-amber-200">Batasan Permintaan Terdeteksi (429)</h4>
                                    <p class="text-xs text-amber-700 dark:text-amber-300 mt-1 leading-relaxed">
                                        Terlalu banyak percobaan login. Silakan tunggu hitung mundur untuk mencoba lagi:
                                    </p>
                                    <div class="mt-2.5 flex items-baseline gap-1.5">
                                        <span class="text-3xl font-black text-amber-800 dark:text-amber-200 tabular-nums" x-text="seconds"></span>
                                        <span class="text-xs font-bold text-amber-700 dark:text-amber-300">detik</span>
                                    </div>
                                    <div class="w-full bg-amber-200/60 dark:bg-amber-900/60 rounded-full h-1.5 mt-2.5 overflow-hidden">
                                        <div class="bg-amber-500 dark:bg-amber-400 h-1.5 rounded-full transition-all duration-1000 ease-linear"
                                             :style="'width: ' + ((seconds / totalSeconds) * 100) + '%'"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6" x-data="{ loading: false }" x-on:submit="loading = true">
                        @csrf

                        {{-- Honeypot field for bot protection --}}
                        <div style="position: absolute; left: -9999px;" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off" />
                        </div>

                        <div>
                            <x-input-label for="email" value="Email" class="sr-only" />
                            <div class="relative">
                                <x-auth.input-icon type="email" />
                                <x-text-input id="email" type="email" name="email" :value="old('email')" required
                                    autofocus autocomplete="username" placeholder="Email" class="pl-10 w-full" />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mt-4" x-data="{ show: false, strength: 0, calculateStrength(password) {
                            let score = 0;
                            if (password.length >= 8) score++;
                            if (password.length >= 12) score++;
                            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
                            if (/\d/.test(password)) score++;
                            if (/[^a-zA-Z0-9]/.test(password)) score++;
                            return Math.min(score, 4);
                        } }">
                            <x-input-label for="password" value="Password" class="sr-only" />
                            <div class="relative">
                                <x-auth.input-icon type="password" />
                                <input id="password" name="password" required autocomplete="current-password"
                                    placeholder="Password" x-bind:type="show ? 'text' : 'password'"
                                    x-on:input="strength = calculateStrength($event.target.value)"
                                    class="pl-10 pr-10 block w-full border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-300 focus:border-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <button type="button" @click="show = !show"
                                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064 7 9.542 7 .847 0 1.673.124 2.458.355M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2 2l20 20" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />

                            {{-- Password Strength Meter --}}
                            <div x-show="strength > 0" x-cloak class="mt-2">
                                <div class="flex gap-1 mb-1">
                                    <template x-for="i in 4">
                                        <div class="h-1 flex-1 rounded transition-colors duration-200"
                                            :class="{
                                                'bg-red-500': strength === 1 && i <= 1,
                                                'bg-orange-500': strength === 2 && i <= 2,
                                                'bg-yellow-500': strength === 3 && i <= 3,
                                                'bg-green-500': strength === 4 && i <= 4,
                                                'bg-gray-300 dark:bg-slate-600': i > strength
                                            }">
                                        </div>
                                    </template>
                                </div>
                                <p class="text-xs"
                                    :class="{
                                        'text-red-500': strength === 1,
                                        'text-orange-500': strength === 2,
                                        'text-yellow-500': strength === 3,
                                        'text-green-500': strength === 4
                                    }"
                                    x-text="['', 'Lemah', 'Cukup', 'Baik', 'Kuat'][strength]">
                                </p>
                            </div>
                        </div>

                        {{-- Math CAPTCHA --}}
                        <div class="mt-4">
                            <x-input-label for="captcha" value="Captcha" class="sr-only" />
                            <div class="relative">
                                <x-auth.input-icon type="text" />
                                <x-text-input id="captcha" type="text" name="captcha" required
                                    autocomplete="off" placeholder="{{ session('captcha_a') }} + {{ session('captcha_b') }} = ?" class="pl-10 w-full" />
                            </div>
                            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
                        </div>

                        {{-- 2FA Code (Optional - for Super Admin) --}}
                        <div class="mt-4" x-data="{ show2fa: {{ $errors->has('two_factor_code') ? 'true' : 'false' }} }">
                            <button type="button" @click="show2fa = !show2fa"
                                class="flex items-center text-sm text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span x-show="!show2fa">Kode 2FA (Super Admin)</span>
                                <span x-show="show2fa" x-cloak>Sembunyikan Kode 2FA</span>
                                <svg class="w-4 h-4 ml-1 transition-transform" :class="{ 'rotate-180': show2fa }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="show2fa" x-cloak x-collapse class="mt-3">
                                <div class="relative">
                                    <x-auth.input-icon type="text" />
                                    <x-text-input id="two_factor_code" type="text" name="two_factor_code"
                                        autocomplete="one-time-code" inputmode="numeric" maxlength="6"
                                        placeholder="Kode 6 digit dari Google Authenticator" class="pl-10 w-full" />
                                </div>
                                <x-input-error :messages="$errors->get('two_factor_code')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox"
                                    class="rounded dark:bg-slate-900 border-gray-300 dark:border-slate-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-slate-800"
                                    name="remember">
                                <span
                                    class="ms-2 text-sm text-slate-600 dark:text-slate-400">{{ __('Remember me') }}</span>
                            </label>

                            @if (Route::has('password.request'))
                                <button type="button" @click.prevent="showResetModal = true"
                                    class="underline text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-slate-800">
                                    {{ __('Forgot your password?') }}
                                </button>
                            @endif
                        </div>
                            <div class="flex flex-col space-y-4">
                                {{-- SSO Login Button - Currently Disabled (Not in use)
                                <a href="{{ config('sso.master_url') . '/login' }}"
                                   class="w-full flex items-center justify-center py-3 px-4 rounded-xl shadow-lg shadow-blue-500/30 text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform transition-all hover:scale-[1.02] active:scale-95">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                                    Login dengan Portal Kotabaru
                                </a>

                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-300 dark:border-slate-600"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-2 bg-white dark:bg-slate-800 text-gray-500">Atau login manual</span>
                                    </div>
                                </div>
                                --}}

                                <x-primary-button class="w-full justify-center" x-bind:class="{ 'opacity-50 cursor-not-allowed': loading }" x-bind:disabled="loading">
                                    <span x-show="!loading">Login</span>
                                    <span x-show="loading" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memproses...
                                    </span>
                                </x-primary-button>
                            </div>
                    </form>

                    <div x-show="showResetModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div @click="showResetModal = false" class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>
                        <div @click.outside="showResetModal = false"
                            class="relative bg-white dark:bg-slate-800 rounded-lg shadow-xl p-6 w-full max-w-sm text-center">
                            <div
                                class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-800/50 p-2 flex items-center justify-center mx-auto">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-gray-100">Reset Password</h3>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Untuk me-reset password Anda, silakan hubungi Super Admin BAPPERIDA.
                            </p>
                            <div class="mt-6">
                                <button @click="showResetModal = false" type="button"
                                    class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                                    Saya Mengerti
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="hidden md:flex items-center justify-center relative bg-gradient-to-br from-indigo-500 to-purple-600 rounded-r-2xl">
                <div class="p-8 text-white text-center max-w-sm relative z-10">
                    <div class="bg-white/10 backdrop-blur-lg rounded-xl p-8">
                        <x-optimized-image src="images/logo-lama.png" alt="Logo Inotekda" class="h-40 w-auto mx-auto mb-6" />
                        {{-- <h2 class="text-3xl font-bold">Inovasi Bersatu,</h2> --}}
                        {{-- <p class="mt-2 text-lg">Membangun Bumi Sa-ijaan</p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
