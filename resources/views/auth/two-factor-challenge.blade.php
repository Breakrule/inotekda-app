<x-guest-layout>
    <header class="absolute top-0 left-0 p-6 z-10">
        <a href="{{ route('login') }}"
            class="inline-flex items-center text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            Kembali ke Login
        </a>
    </header>

    <div class="w-full max-w-6xl mx-auto p-4 sm:p-6 lg:p-8">
        <div
            class="relative grid grid-cols-1 md:grid-cols-2 min-h-[70vh] bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden">

            <div class="p-8 md:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 rounded-full bg-indigo-100 dark:bg-indigo-900/50 p-3 flex items-center justify-center mx-auto">
                            <svg class="w-10 h-10 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>

                    <h2 class="text-3xl font-bold text-slate-900 dark:text-slate-100 text-center">Verifikasi 2FA</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 text-center">
                        Masukkan kode 6 digit dari aplikasi Google Authenticator Anda untuk melanjutkan.
                    </p>

                    <form method="POST" action="{{ route('two-factor.verify') }}" class="mt-8 space-y-6" x-data="{ loading: false }" x-on:submit="loading = true">
                        @csrf

                        <div>
                            <x-input-label for="two_factor_code" value="Kode 2FA" class="sr-only" />
                            <x-text-input id="two_factor_code" type="text" name="two_factor_code"
                                required autofocus autocomplete="one-time-code" inputmode="numeric"
                                maxlength="6" pattern="[0-9]{6}"
                                placeholder="000000"
                                class="block w-full text-center text-2xl tracking-[0.5em] font-mono" />
                            <x-input-error :messages="$errors->get('two_factor_code')" class="mt-2" />
                        </div>

                        <x-primary-button class="w-full justify-center" x-bind:class="{ 'opacity-50 cursor-not-allowed': loading }" x-bind:disabled="loading">
                            <span x-show="!loading">Verifikasi</span>
                            <span x-show="loading" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memverifikasi...
                            </span>
                        </x-primary-button>
                    </form>

                    <div class="mt-6 text-center">
                        <a href="{{ route('login') }}"
                            class="text-sm text-slate-500 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                            Batalkan dan kembali ke halaman login
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="hidden md:flex items-center justify-center relative bg-gradient-to-br from-indigo-500 to-purple-600 rounded-r-2xl">
                <div class="p-8 text-white text-center max-w-sm relative z-10">
                    <div class="bg-white/10 backdrop-blur-lg rounded-xl p-8">
                        <x-optimized-image src="images/logo-lama.png" alt="Logo Inotekda" class="h-40 w-auto mx-auto mb-6" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
