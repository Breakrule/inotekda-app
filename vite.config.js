import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    // (BARU) Tambahkan blok server ini
    server: {
        port: parseInt(process.env.VITE_PORT) || 5173,
        host: '0.0.0.0',
        allowedHosts: true,
        hmr: {
            host: 'localhost',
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
