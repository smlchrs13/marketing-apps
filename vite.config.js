import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue(),
    ],
    // Tambahkan baris ini jika Anda menggunakan Valet / Herd / HTTPS lokal
    server: {
        host: '127.0.0.1',
        https: false, // Ubah ke true jika butuh HTTPS ketat, tapi coba false dulu
        cors: true,
    }
});