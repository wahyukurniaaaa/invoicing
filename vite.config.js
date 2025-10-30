import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    // ===================================
    // TAMBAHKAN BLOK INI DARI SINI
    // ===================================
    server: {
        host: '0.0.0.0', // Ini bilang "dengarkan semua koneksi"
        port: 5173,      // Port Vite
        hmr: {
            host: 'localhost' // Ini untuk Hot Reload-nya
        }
    }
    // ===================================
    // SAMPAI SINI
    // ===================================
});
