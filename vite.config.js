import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    server: {
        host: '127.0.0.1',
        port: 5173,
        strictPort: true,
        hmr: {
            host: '127.0.0.1',
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Auth SPA entry for login/register/profile pages
                'resources/js/bootstrap-auth.js',
                // Public category featured products
                'resources/js/public/category-featured.js',
                // Reels page assets
                'resources/css/reels-desktop.css',
                'resources/css/reels-mobile.css',
                'resources/js/reels.js',
                // Experience landing page
                'resources/js/pages/Categories/Experience/ExperienceLanding.vue',
            ],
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
        tailwindcss(),
    ],
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
});
