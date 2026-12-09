const CACHE_NAME = 'kapau99-shell-v2';
const STATIC_ASSETS = [
    '/app-icons/kapau99-192.png',
    '/app-icons/kapau99-512.png',
    '/app-icons/kapau99-admin-192.png',
    '/app-icons/kapau99-admin-512.png',
    '/favicon.svg',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return;

    // Never cache live API, auth, or APK downloads
    if (
        url.pathname.startsWith('/api/') ||
        url.pathname.startsWith('/admin/api/') ||
        url.pathname.startsWith('/unduh/') ||
        url.pathname.startsWith('/livewire/')
    ) {
        return;
    }

    // Network-first for HTML pages so Livewire & admin data are always fresh
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match(req))
        );
        return;
    }

    // Cache-first for static icons & images
    if (url.pathname.startsWith('/app-icons/') || url.pathname.startsWith('/images/')) {
        event.respondWith(
            caches.match(req).then((cached) => {
                if (cached) return cached;
                return fetch(req).then((res) => {
                    if (res.ok) {
                        const clone = res.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
                    }
                    return res;
                });
            })
        );
    }
});

// Handle click on OS/Browser Notification (Order & Reservation alerts)
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) || '/admin/orders';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            for (const client of clientList) {
                if (client.url.includes(self.location.origin) && 'focus' in client) {
                    client.navigate(targetUrl);
                    return client.focus();
                }
            }
            if (self.clients.openWindow) {
                return self.clients.openWindow(targetUrl);
            }
        })
    );
});
