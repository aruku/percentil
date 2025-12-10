/// <reference types="vitest" />
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// https://vitejs.dev/config/
export default defineConfig({
    plugins: [vue()],
    root: './assets',
    server: {
        proxy: {
            '/api': {
                target: 'http://127.0.0.1:8000',
                changeOrigin: true,
                secure: false,
            }
        }
    },
    build: {
        outDir: '../public/build',
        emptyOutDir: true,
        assetsDir: '',
        rollupOptions: {
            input: {
                app: './js/main.ts'
            }
        }
    },
    test: {
        environment: 'jsdom',
        root: './assets'
    }
})
