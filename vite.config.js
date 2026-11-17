import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath } from 'node:url';

const scssRoot = fileURLToPath(new URL('./resources/admin/styles/scss', import.meta.url));
const nodeModules = fileURLToPath(new URL('./node_modules', import.meta.url));

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Entry point halaman /admin
                'resources/admin/scripts/main.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                // Agar @import "abstracts/variables", "bootstrap/scss/..." dst. bisa ditemukan
                loadPaths: [scssRoot, nodeModules],
                // Bootstrap 5 masih memakai @import & fungsi lama
                quietDeps: true,
                silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'mixed-decls', 'if-function'],
            },
        },
    },
});
