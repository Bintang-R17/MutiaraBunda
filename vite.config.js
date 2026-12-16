import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // Admin (AdminLTE) memakai public/css & public/js langsung; Vite hanya untuk landing page.
            input: [
                'resources/css/landing.css',
                'resources/js/landing.js',
            ],
            refresh: true,
        }),
    ],
});
