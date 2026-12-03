import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import { resolve } from 'node:path'

export default defineConfig({
  plugins: [vue()],
  base: './',
  build: {
    target: 'es2020',
    cssCodeSplit: false,
    chunkSizeWarningLimit: 600,
    rollupOptions: { input: { main: resolve(import.meta.dirname, 'index.html'), kawasaki: resolve(import.meta.dirname, 'projects/kawasaki-z800/index.html') } },
  },
})
