/// <reference types="vitest" />
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import path from 'node:path'

// https://vitejs.dev/config/
export default defineConfig({
    plugins: [vue()],
    resolve: {
        alias: {
            // Alias for easier imports if needed, though strict pathing is safer
        }
    },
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
        // Output directory is standard dist/ for SSR default logic
    },
    test: {
        environment: 'jsdom',
        root: './assets' // Keep tests looking at assets for now
    }
})
