import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const layouts = ['staff', 'classic', 'rail', 'floating', 'brand', 'dual', 'topbar', 'tabs', 'mega', 'pill'];

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/landing.css',
                'resources/css/portal-preview.css',
                'resources/css/showcase.css',
                'resources/css/auth.css',
                'resources/css/nav/base.css',
                'resources/css/manage/base.css',
                'resources/css/manage/people.css',
                'resources/css/staff/modules.css',
                'resources/css/staff/themes.css',
                'resources/css/staff/custom-fields.css',
                'resources/css/tenant/clients.css',
                'resources/css/tenant/products.css',
                'resources/css/tenant/tickets.css',
                'resources/css/tenant/orders.css',
                'resources/css/tenant/messages.css',
                'resources/css/tenant/invoices.css',
                'resources/css/tenant/auth-layouts.css',
                ...layouts.map((layout) => `resources/css/layouts/${layout}.css`),
                'resources/js/app.js',
                'resources/js/auth.js',
                'resources/js/landing.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
