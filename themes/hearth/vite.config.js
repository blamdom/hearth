import tailwindcss from '@tailwindcss/vite'
import laravel from 'laravel-vite-plugin'
import { defineConfig } from 'vite'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'themes/hearth/css/app.css',
                'themes/hearth/js/app.js',
                'themes/hearth/js/easymde-entry.js',
            ],
            refresh: true,
            buildDirectory: 'hearth/',
        }),
        tailwindcss(),
    ],
})