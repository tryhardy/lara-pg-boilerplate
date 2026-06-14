import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    build: {
        emptyOutDir: false,
    },
    server: {
        host: '0.0.0.0',
        hmr: {
            host: 'localhost',
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/breadcrumbs.css',
                'resources/css/toast.css',
                'resources/css/modal.css',
                'resources/css/login-form.css',
                'resources/css/register-form.css',
                'resources/css/error-page.css',
                'resources/css/maintenance.css',
                'resources/js/app.js',
                'resources/js/header-menu.js',
                'resources/js/form-validation.js',
                'resources/js/toast.js',
                'resources/js/password-toggle.js',
                'resources/js/modal.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
