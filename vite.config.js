import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/admin/app.css',
                'resources/css/shop/app.css',
                'resources/css/shared/base.css',
                'resources/js/admin/app.js',
                'resources/js/shop/app.js',
                'resources/js/shared/utils.js',
            ],
            refresh: true,
        }),
    ],
});
