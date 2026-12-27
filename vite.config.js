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
                'resources/css/product-create.css',
                'resources/css/product-show.css',
                'resources/css/purchase.css',
                'resources/css/account-edit.css',
            ],
            refresh: true,
        }),
    ],
});
