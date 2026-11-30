import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import '../css/app.css';
import SearchableSelect from '@/Components/Common/SearchableSelect.vue';

const appName = (window as any).appName || import.meta.env.VITE_APP_NAME || 'Invexa';

import { wTrans } from './Core/i18n';

import { ZiggyVue } from 'ziggy-js';
import SearchableSelect from '@/Components/Common/SearchableSelect.vue';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob<DefineComponent>('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        app.component('SearchableSelect', SearchableSelect);

        app.config.globalProperties.__ = wTrans;
        app.config.globalProperties.trans = wTrans;

        app.use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
