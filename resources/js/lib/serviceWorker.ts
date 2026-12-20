/** Macht die Seite installierbar. Browser erlauben das nur über HTTPS oder localhost. */
export function registerServiceWorker(): void {
    if (typeof window === 'undefined' || !('serviceWorker' in navigator)) {
        return;
    }

    window.addEventListener('load', () => {
        navigator.serviceWorker
            .register('/sw.js')
            .catch((error: unknown) => console.warn(error));
    });
}
