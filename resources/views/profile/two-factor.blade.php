<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Keamanan 2FA') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Success/Error Messages --}}
            @if (session('success'))
                <div class="max-w-2xl mx-auto">
                    <div class="p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="max-w-2xl mx-auto">
                    <div class="p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="max-w-2xl mx-auto">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <header>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Autentikasi Dua Faktor (2FA)
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Tingkatkan keamanan akun Anda dengan mengaktifkan autentikasi dua faktor menggunakan Google Authenticator.
                        </p>
                    </header>

                    <div class="mt-6">
                        @if ($user->two_factor_enabled)
                            {{-- 2FA is Enabled --}}
                            <div class="flex items-center p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                                <svg class="w-8 h-8 text-green-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <div>
                                    <p class="font-medium text-green-800 dark:text-green-200">2FA Aktif</p>
                                    <p class="text-sm text-green-600 dark:text-green-400">Akun Anda dilindungi dengan autentikasi dua faktor.</p>
                                </div>
                            </div>

                            {{-- Disable 2FA Form --}}
                            <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-6">
                                <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">Nonaktifkan 2FA</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    Masukkan password Anda untuk menonaktifkan autentikasi dua faktor.
                                </p>

                                <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-4" x-data="{ showDisable: false }">
                                    @csrf

                                    <div x-show="!showDisable">
                                        <x-danger-button type="button" @click="showDisable = true">
                                            Nonaktifkan 2FA
                                        </x-danger-button>
                                    </div>

                                    <div x-show="showDisable" x-cloak class="space-y-4">
                                        <div>
                                            <x-input-label for="password_disable" value="Password" />
                                            <x-text-input id="password_disable" type="password" name="password"
                                                required autocomplete="current-password" class="mt-1 block w-full" />
                                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <x-danger-button>
                                                Konfirmasi Nonaktifkan
                                            </x-danger-button>
                                            <x-secondary-button type="button" @click="showDisable = false">
                                                Batal
                                            </x-secondary-button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        @elseif (session('status') === 'two-factor-secret-generated' && $user->two_factor_secret)
                            {{-- 2FA Setup in Progress - Show QR Code --}}
                            <div class="space-y-6">
                                <div class="p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                                    <p class="text-sm text-blue-700 dark:text-blue-300">
                                        <strong>Langkah 1:</strong> Buka aplikasi Google Authenticator di ponsel Anda, lalu scan QR code di bawah ini.
                                    </p>
                                </div>

                                <div class="flex justify-center">
                                    <div class="p-4 bg-white rounded-lg border border-gray-200 dark:border-gray-700">
                                        {!! $user->getTwoFactorQrCodeSvg() !!}
                                    </div>
                                </div>

                                <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Atau masukkan kunci ini secara manual:</p>
                                    <code class="text-sm font-mono font-bold text-gray-800 dark:text-gray-200 break-all">{{ $user->two_factor_secret }}</code>
                                </div>

                                <div class="p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                                    <p class="text-sm text-blue-700 dark:text-blue-300">
                                        <strong>Langkah 2:</strong> Masukkan kode 6 digit yang muncul di aplikasi untuk mengkonfirmasi.
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('two-factor.confirm') }}" class="space-y-4">
                                    @csrf
                                    <div>
                                        <x-input-label for="two_factor_code" value="Kode Verifikasi" />
                                        <x-text-input id="two_factor_code" type="text" name="two_factor_code"
                                            required autofocus autocomplete="one-time-code" inputmode="numeric"
                                            maxlength="6" placeholder="000000"
                                            class="mt-1 block w-full text-center text-xl tracking-[0.3em] font-mono" />
                                        <x-input-error :messages="$errors->get('two_factor_code')" class="mt-2" />
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <x-primary-button>
                                            Aktifkan 2FA
                                        </x-primary-button>
                                        <a href="{{ route('two-factor.setup') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200">
                                            Batal
                                        </a>
                                    </div>
                                </form>
                            </div>

                        @else
                            {{-- 2FA is Disabled --}}
                            <div class="flex items-center p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                                <svg class="w-8 h-8 text-yellow-500 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                                <div>
                                    <p class="font-medium text-yellow-800 dark:text-yellow-200">2FA Tidak Aktif</p>
                                    <p class="text-sm text-yellow-600 dark:text-yellow-400">Akun Anda belum dilindungi dengan autentikasi dua faktor.</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-6">
                                @csrf
                                <x-primary-button>
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    Aktifkan 2FA
                                </x-primary-button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Back to Profile --}}
            <div class="max-w-2xl mx-auto">
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Profil
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
