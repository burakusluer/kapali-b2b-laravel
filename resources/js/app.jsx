import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
        resolve: async (name) => {
            const pages = import.meta.glob('./Pages/**/*.{jsx,tsx}');
            // Önce .tsx uzantısını, yoksa .jsx uzantısını çözmeyi dener
            const page = pages[`./Pages/${name}.tsx`] || pages[`./Pages/${name}.jsx`];

            if (!page) {
                throw new Error(`Page not found: ./Pages/${name}.tsx or .jsx`);
            }

            return typeof page === 'function' ? await page() : page;
        },
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(<App {...props} />);
    },
    progress: {
        color: '#4B5563',
    },
});
