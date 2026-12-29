import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/a2ui/render-surfaces.js',
            ],
            refresh: true,
        }),
    ],
});
