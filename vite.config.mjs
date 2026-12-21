import { defineConfig } from 'vite';
import { resolve, dirname } from 'path';
import { fileURLToPath } from 'url';

const __dirname = dirname(fileURLToPath(import.meta.url));

const entries = {
    'black-board-widget': './Widgets/BlackBoardWidget.ts',
};

export default defineConfig({
    root: '.',
    publicDir: false,

    resolve: {
        alias: {
            typescript: resolve(__dirname, 'typescript'),
        },
    },

    build: {
        outDir: 'public/assets',
        emptyOutDir: false,
        manifest: 'manifest.json',
        sourcemap: false,

        rollupOptions: {
            input: Object.fromEntries(
                Object.entries(entries).map(([name, file]) => [
                    name,
                    resolve(__dirname, 'typescript', file),
                ])
            ),

            output: {
                entryFileNames: 'widgets/black-board/js/[name].[hash].js',
                chunkFileNames: 'widgets/black-board/js/chunks/[name].[hash].js',
                assetFileNames: 'widgets/black-board/css/[name].[hash][extname]',
            },
        },
    },
});