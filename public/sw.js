// Zeigt ohne Internet eine eigene Seite statt der Fehlermeldung des Browsers.
// Echte Seiten werden bewusst nie gespeichert: Termine bleiben aktuell und
// Daten aus dem Adminbereich landen nicht am Gerät.
// Nach Änderungen an der Offline-Seite die Nummer erhöhen.
const CACHE = 'offline-1';
const OFFLINE_PAGE = '/offline.html';
const FILES = [OFFLINE_PAGE, '/images/emblem.webp'];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(CACHE)
            .then((cache) =>
                cache.addAll(
                    FILES.map((url) => new Request(url, { cache: 'reload' })),
                ),
            )
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== CACHE)
                        .map((key) => caches.delete(key)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match(OFFLINE_PAGE)),
        );
    } else if (new URL(request.url).pathname === '/images/emblem.webp') {
        event.respondWith(
            fetch(request).catch(
                async () => (await caches.match(request)) ?? Response.error(),
            ),
        );
    }
});
