import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
        // Convenience for local dev:
        // visiting http://127.0.0.1:5173 will proxy to the Laravel app (typically on :8000),
        // while Vite's own HMR endpoints (/@vite, /resources, etc.) are still served by Vite.
        proxy: {
            '^/(?!@vite|resources|build|node_modules).*': {
                target: 'http://127.0.0.1:8000',
                changeOrigin: true,
            },
        },
    },
});
