import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';//laravel and vite integration
import vue from '@vitejs/plugin-vue';//single file component support

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',//vue application entry point
            ],
            refresh: true,
        }),
        vue(),
    ],
});

