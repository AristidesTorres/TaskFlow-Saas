import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const devServerUrl = process.env.VITE_DEV_SERVER_URL ?? `http://localhost:${process.env.VITE_DEV_PORT ?? 5173}`;
const devServer = new URL(devServerUrl);

export default defineConfig({
    server: {
        host: '0.0.0.0',
        port: Number(process.env.VITE_DEV_PORT ?? devServer.port ?? 5173),
        origin: devServer.origin,
        cors: {
            origin: [process.env.APP_URL ?? 'http://localhost:8080', devServer.origin],
        },
        hmr: {
            host: devServer.hostname,
            port: devServer.port ? Number(devServer.port) : undefined,
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
