import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import sassGlobImports from 'vite-plugin-sass-glob-import';
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.scss', 'resources/css/utility.scss', 'resources/js/app.js', 'resources/css/chatbotApp.scss', 'resources/js/chatbotApp.js' ],
            refresh: true,
        }),
        vue(),
        sassGlobImports()
    ],
});