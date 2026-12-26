import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/product-edit.css',
                'resources/js/app.js',
                'resources/css/buyer_product-index.css',
                'resources/css/buyer_product-detail.css',
            ],
            refresh: true,
        }),
    ],
});
