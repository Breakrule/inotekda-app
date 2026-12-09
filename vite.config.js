import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    // (BARU) Tambahkan blok server ini
    server: {
        host: '0.0.0.0', // Izinkan akses dari luar container
        hmr: {
            host: 'localhost', // Host untuk hot reload
        },
        watch: {
            usePolling: true, // Penting untuk Windows agar perubahan file terdeteksi
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
