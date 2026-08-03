<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    {{-- Blocking script: prevent dark mode FOUC (flash of unstyled content) --}}
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>

<body class="font-sans antialiased">
    @livewireScriptConfig
    <div class="min-h-screen bg-background text-text-primary">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-surface shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
        <footer class="w-full text-center p-4">
            <p class="text-sm text-text-secondary">
                Copyright © {{ date('Y') }} - INOTEKDA by -
                <a href="https://bapperida.kotabarukab.go.id/" target="_blank"
                    class="font-medium text-primary hover:underline">BAPPERIDA KABUPATEN KOTABARU</a> -
                <a href="https://www.linkedin.com/in/rezky-maulana/" target="_blank"
                    class="font-medium text-primary hover:underline">REZKY MAULANA</a>
            </p>
        </footer>
    </div>
    @stack('scripts')
    <script>
        window.addEventListener('show-feedback', event => {
            Swal.fire({
                title: event.detail.type === 'success' ? 'Berhasil!' : 'Terjadi Kesalahan',
                text: event.detail.message,
                icon: event.detail.type,
                confirmButtonColor: '#4f46e5',
            });
        });

        document.addEventListener('livewire:init', () => {
            if (typeof Livewire !== 'undefined' && Livewire.hook) {
                Livewire.hook('request', ({ fail }) => {
                    fail(({ status, preventDefault }) => {
                        if (status === 429) {
                            preventDefault();
                            let seconds = 60;
                            let timerInterval;
                            
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    title: 'Terlalu Banyak Permintaan (429)',
                                    html: `
                                        <div class="p-4 bg-amber-50 dark:bg-amber-950/40 rounded-2xl border border-amber-200 dark:border-amber-800/60 mt-2 text-left">
                                            <div class="flex items-center gap-3 mb-2">
                                                <span class="text-2xl">⏱️</span>
                                                <p class="text-xs text-amber-800 dark:text-amber-200 font-medium">Mohon tunggu hitung mundur berikut sebelum mencoba kembali:</p>
                                            </div>
                                            <div class="text-center py-2">
                                                <span id="swal-countdown-429" class="text-4xl font-black text-amber-700 dark:text-amber-300">60</span>
                                                <span class="text-sm font-bold text-amber-600 dark:text-amber-400">detik</span>
                                            </div>
                                        </div>
                                    `,
                                    icon: 'warning',
                                    showConfirmButton: false,
                                    timer: 60000,
                                    timerProgressBar: true,
                                    didOpen: () => {
                                        const content = Swal.getHtmlContainer();
                                        const countdownEl = content.querySelector('#swal-countdown-429');
                                        timerInterval = setInterval(() => {
                                            seconds--;
                                            if (countdownEl) countdownEl.textContent = Math.max(0, seconds);
                                            if (seconds <= 0) clearInterval(timerInterval);
                                        }, 1000);
                                    },
                                    willClose: () => {
                                        clearInterval(timerInterval);
                                    }
                                });
                            }
                        }
                    });
                });
            }
        });
    </script>
</body>

</html>
