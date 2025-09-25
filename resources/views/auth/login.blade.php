<x-guest-layout>
    <!-- (BARU) Tombol Kembali ke Portal di Header -->
    <header class="absolute top-0 left-0 p-6">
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
        <!-- (DIUBAH) Tambahkan 'relative' untuk posisi ikon X -->
        <div
            class="relative grid grid-cols-1 md:grid-cols-2 min-h-[70vh] bg-white dark:bg-slate-800 rounded-2xl shadow-2xl overflow-hidden">

            <!-- (BARU) Ikon X untuk menutup -->
            <a href="{{ route('portal.index') }}"
                class="absolute top-0 right-0 m-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </a>

            <!-- Kolom Kiri: Form Login -->
            <div class="p-8 md:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <div class="text-center mb-8">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Inotekda" class="mx-auto h-16 w-auto">
                    </div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-slate-100 text-center">Login</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 text-center">Selamat datang kembali!
                        Silakan masuk ke akun Anda.</p>

                    <x-auth-session-status class="my-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
                        @csrf

                        <!-- Email/Username -->
                        <div>
                            <x-input-label for="email" value="Email" class="sr-only" />
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <x-text-input id="email" type="email" name="email" :value="old('email')" required
                                    autofocus autocomplete="username" placeholder="Email" class="pl-10 w-full" />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- (DIUBAH) Password sekarang menggunakan komponen x-text-input agar sama -->
                        <div class="mt-4" x-data="{ show: false }">
                            <x-input-label for="password" value="Password" class="sr-only" />
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M18 8a6 6 0 01-7.743 5.743L10 14l-1 1-1 1H6v2H2v-4l4.257-4.257A6 6 0 1118 8zm-6-4a1 1 0 100 2 1 1 0 000-2z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>

                                <input id="password" name="password" required autocomplete="current-password"
                                    placeholder="Password" x-bind:type="show ? 'text' : 'password'"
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
                        </div>
                        <div>
                            <x-primary-button
                                class="w-full justify-center bg-gradient-to-r from-indigo-600 to-purple-500 hover:from-indigo-700 hover:to-purple-600">
                                Login Now
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Kolom Kanan: Branding & Gambar -->
            <div
                class="hidden md:flex items-center justify-center relative bg-gradient-to-br from-indigo-500 to-purple-600 rounded-r-2xl">
                <div class="p-8 text-white text-center max-w-sm relative z-10">
                    <div class="bg-white/20 backdrop-blur-lg rounded-xl p-8">
                        <img src="{{ asset('images/logo-lama.png') }}" alt="Logo Kotabaru" class="w-42 h-52 mx-auto mb-6">
                        <h2 class="text-3xl font-bold">Inovasi Bersatu,</h2>
                        <p class="mt-2 text-lg">Membangun Bumi Sa-ijaan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
