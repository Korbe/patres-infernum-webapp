import { readonly, ref } from 'vue';

type Choice = 'accepted' | 'declined';

const STORAGE_KEY = 'analytics-consent';

const choice = ref<Choice | null>(null);
const bannerOpen = ref(false);
let loaded = false;

type GtagWindow = Window & {
    dataLayer?: unknown[];
    [key: `ga-disable-${string}`]: boolean | undefined;
};

function loadAnalytics(id: string): void {
    if (loaded) {
        return;
    }

    loaded = true;
    const w = window as unknown as GtagWindow;
    w[`ga-disable-${id}`] = false;
    const dataLayer = (w.dataLayer ??= []);

    // gtag.js erwartet das echte arguments-Objekt, kein Array.
    function gtag(..._args: unknown[]): void {
        // eslint-disable-next-line prefer-rest-params
        dataLayer.push(arguments);
    }

    gtag('js', new Date());
    gtag('config', id);

    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(id)}`;
    document.head.appendChild(script);
}

function removeAnalyticsCookies(): void {
    const host = window.location.hostname;
    const parts = host.split('.');
    const domains = parts.map((_, i) => parts.slice(i).join('.'));

    for (const cookie of document.cookie.split('; ')) {
        const name = cookie.split('=')[0];

        if (!name.startsWith('_ga')) {
            continue;
        }

        document.cookie = `${name}=;path=/;max-age=0`;

        for (const domain of domains) {
            document.cookie = `${name}=;path=/;domain=${domain};max-age=0`;
        }
    }
}

export function useConsent(analyticsId: string | null) {
    function init(): void {
        const stored = localStorage.getItem(STORAGE_KEY);
        choice.value =
            stored === 'accepted' || stored === 'declined' ? stored : null;
        // Ohne Analytics gibt es nichts zuzustimmen, dann kommt auch kein Hinweis.
        bannerOpen.value = Boolean(analyticsId) && choice.value === null;

        if (choice.value === 'accepted' && analyticsId) {
            loadAnalytics(analyticsId);
        }
    }

    function accept(): void {
        choice.value = 'accepted';
        localStorage.setItem(STORAGE_KEY, 'accepted');
        bannerOpen.value = false;

        if (analyticsId) {
            loadAnalytics(analyticsId);
        }
    }

    function decline(): void {
        choice.value = 'declined';
        localStorage.setItem(STORAGE_KEY, 'declined');
        bannerOpen.value = false;

        if (loaded && analyticsId) {
            // Zustimmung zurückgezogen: abschalten, Cookies löschen, Skript per Neuladen loswerden.
            (window as unknown as GtagWindow)[`ga-disable-${analyticsId}`] =
                true;
            removeAnalyticsCookies();
            window.location.reload();
        }
    }

    function reopen(): void {
        bannerOpen.value = true;
    }

    return {
        choice: readonly(choice),
        bannerOpen: readonly(bannerOpen),
        init,
        accept,
        decline,
        reopen,
    };
}
