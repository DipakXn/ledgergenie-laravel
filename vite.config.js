import { existsSync, readdirSync } from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

function pageCssEntries() {
    const dir = 'resources/css/pages';

    if (!existsSync(dir)) {
        return [];
    }

    return readdirSync(dir)
        .filter((file) => file.endsWith('.css'))
        .map((file) => `${dir}/${file}`);
}

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/frontend-admin-toolbar.css',
                'resources/css/filament/admin/theme.css',
                ...pageCssEntries(),
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        target: 'esnext',
        minify: 'esbuild',
        cssCodeSplit: true,
        cssMinify: true,
        sourcemap: false,
        chunkSizeWarningLimit: 1000,
        esbuild: {
            drop: ['console', 'debugger'],
            legalComments: 'none',
        },
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules')) {
                        if (id.includes('alpinejs')) {
                            return 'alpine';
                        }
                        if (id.includes('intl-tel-input')) {
                            return 'intl-tel-input';
                        }
                        return 'vendor';
                    }
                },
            },
        },
    },
});
