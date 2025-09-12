import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js',
                 'resources/css/drop.css',
                'resources/css/sb-admin-2.min.css',
            'resources/css/sb-admin-2.css'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
