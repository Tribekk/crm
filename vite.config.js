import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue2'
import path from 'path';



export default defineConfig({
    envDir: "./env",
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './resources/assets'),
      '@app': path.resolve(__dirname, './resources/assets/js/app'),
      '@auth': path.resolve(__dirname, './resources/assets/js/auth'),
    },
  },
    plugins: [
        laravel({
            input: [
                'resources/assets/scss/app.scss',
                'resources/assets/js/auth/app.js',
                'resources/assets/js/app/app.js',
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
    ],
})
