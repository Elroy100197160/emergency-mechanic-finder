
// ================================================
// MechanicFinder - Offline Emergency Mechanic Directory
// Service Worker
// ================================================

const CACHE_NAME = 'mechanicfinder-offline-v1';

const FILES_TO_CACHE = [
    '/offline-directory',
    '/js/offline-directory.js',
    '/images/mechanicfinder-logo.png'
];

// Install the Service Worker and cache essential files.
self.addEventListener('install', event => {
    event.waitUntil(
        (async () => {
            const cache = await caches.open(CACHE_NAME);

            await Promise.allSettled(
                FILES_TO_CACHE.map(async file => {
                    const response = await fetch(file);

                    if (response.ok) {
                        await cache.put(file, response);
                    }
                })
            );

            await self.skipWaiting();
        })()
    );
});

// Activate the Service Worker.
self.addEventListener('activate', event => {
    event.waitUntil(
        (async () => {
            const cacheNames = await caches.keys();

            await Promise.all(
                cacheNames
                    .filter(name =>
                        name.startsWith('mechanicfinder-offline-') &&
                        name !== CACHE_NAME
                    )
                    .map(name => caches.delete(name))
            );

            await self.clients.claim();
        })()
    );
});

// Handle webpage and file requests.
self.addEventListener('fetch', event => {
    const request = event.request;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    // Cache the directory webpage for offline reopening.
    if (
        request.mode === 'navigate' &&
        url.pathname === '/offline-directory'
    ) {
        event.respondWith(
            (async () => {
                try {
                    const response = await fetch(request);

                    if (response.ok) {
                        const cache = await caches.open(CACHE_NAME);
                        await cache.put('/offline-directory', response.clone());
                    }

                    return response;
                } catch (error) {
                    const cachedPage = await caches.match(
                        '/offline-directory'
                    );

                    if (cachedPage) {
                        return cachedPage;
                    }

                    return new Response(
                        'Offline directory page is not available yet. Please connect to the internet first.',
                        {
                            status: 503,
                            headers: {
                                'Content-Type': 'text/plain; charset=utf-8'
                            }
                        }
                    );
                }
            })()
        );

        return;
    }

    // Use cached essential files when available.
    if (
        url.pathname === '/js/offline-directory.js' ||
        url.pathname === '/images/mechanicfinder-logo.png'
    ) {
        event.respondWith(
            (async () => {
                const cachedFile = await caches.match(request);

                if (cachedFile) {
                    return cachedFile;
                }

                return fetch(request);
            })()
        );
    }
});
