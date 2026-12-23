import { createInertiaApp } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';
import { registerServiceWorker } from '@/lib/serviceWorker';

const appName = import.meta.env.VITE_APP_NAME || 'Patres Infernum';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    // Titel, Beschreibung und schema.org kommen vom Server (Prop "head", App\Services\Seo)
    serverHead: true,
    layout: (name) => {
        switch (true) {
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            case name.startsWith('admin/') || name === 'Dashboard':
                return AppLayout;
            default:
                return PublicLayout;
        }
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#f0561d',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();

registerServiceWorker();
