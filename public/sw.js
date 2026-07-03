const CACHE_NAME = 'hcaleta-offline-v1';
const OFFLINE_URL = '/Nueva_Pagina_HCaleta_2026/public/offline.html';

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return cache.addAll([
                OFFLINE_URL,
                '/Nueva_Pagina_HCaleta_2026/public/assets/css/style.css',
                '/Nueva_Pagina_HCaleta_2026/public/assets/js/main.js'
            ]);
        })
    );
});

self.addEventListener('fetch', event => {
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => {
                return caches.match(OFFLINE_URL);
            })
        );
    }
});
