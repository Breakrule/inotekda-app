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
    </script>
</body>

</html>
