import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/sass/malvar.scss',
        'resources/js/malvar.js',   // keep .js
      ],
      refresh: true,
    }),
    react(),
  ],
});
