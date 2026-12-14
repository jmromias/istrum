/**
 * iStrum Service Worker
 * Handles offline caching and progressive web app functionality.
 */

const CACHE_VERSION = 'istrum-v4';

const SHELL_ASSETS = [
  './',
  './index.php',
  './admin.php',
  './style.css',
  './manifest.json',
  './icons/icon.svg'
];

const CDN_HOSTS = [
  'fonts.googleapis.com',
  'fonts.gstatic.com',
  'cdnjs.cloudflare.com',
  'unpkg.com'
];

self.addEventListener('install', (event) => {
  console.log('[iStrum SW] Installing v4…');
  event.waitUntil(
    caches.open(CACHE_VERSION).then(async (cache) => {
      for (const url of SHELL_ASSETS) {
        try {
          await cache.add(url);
        } catch (_) {}
      }
    })
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  console.log('[iStrum SW] Activating v4 & purging stale caches…');
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_VERSION).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const { request } = event;
  if (request.method !== 'GET') return;

  const url = new URL(request.url);

  // Bypass caching for dynamic API calls so real-time database data is always fresh
  if (url.pathname.includes('api.php')) {
    event.respondWith(
      fetch(request).catch(() => new Response(JSON.stringify({ success: false, message: 'Offline mode: Network unavailable.' }), {
        headers: { 'Content-Type': 'application/json' }
      }))
    );
    return;
  }

  // Network-first for HTML / navigation requests so code updates are never trapped in stale cache
  if (request.mode === 'navigate' || (request.headers.get('accept') && request.headers.get('accept').includes('text/html'))) {
    event.respondWith(
      fetch(request)
        .then((res) => {
          if (res && res.status === 200) {
            const clone = res.clone();
            caches.open(CACHE_VERSION).then((c) => c.put(request, clone));
          }
          return res;
        })
        .catch(() => caches.match(request).then((cached) => cached || caches.match('./index.php')))
    );
    return;
  }

  const isCDN = CDN_HOSTS.some((h) => url.hostname.includes(h));

  if (isCDN) {
    event.respondWith(
      fetch(request).then((res) => {
        const clone = res.clone();
        caches.open(CACHE_VERSION).then((c) => c.put(request, clone));
        return res;
      }).catch(() => caches.match(request))
    );
  } else {
    // Stale-while-revalidate for local assets (style.css, icons, etc.)
    event.respondWith(
      caches.match(request).then((cached) => {
        const networkFetch = fetch(request).then((res) => {
          if (res && res.status === 200) {
            const clone = res.clone();
            caches.open(CACHE_VERSION).then((c) => c.put(request, clone));
          }
          return res;
        }).catch(() => null);

        return cached || networkFetch;
      })
    );
  }
});
