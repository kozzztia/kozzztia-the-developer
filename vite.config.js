import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js', 'resources/js/admin.js'],
            refresh: true,
        }),
    ],
    build: {
        // Мініфікатор склеює transform і scale в одне й ламає анімації intro та drone.
        cssMinify: false,
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**', '**/content/**', '**/dist/**'],
        },
    },
});
