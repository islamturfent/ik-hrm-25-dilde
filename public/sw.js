/**
 * HR Management & PDKS — Progressive Web App Service Worker
 */
const CACHE_NAME = 'ik-hrm-pwa-v3';
const OFFLINE_URL = '/ik/public/offline.html';

const PRECACHE_ASSETS = [
  '/ik/public/offline.html',
  '/ik/public/manifest.json',
  '/ik/public/css/inter.css',
  '/ik/public/css/custom.css',
  '/ik/public/js/tailwind.min.js',
  '/ik/public/js/alpine.min.js',
  '/ik/public/js/chart.min.js',
  '/ik/public/js/app.js',
  '/ik/public/icons/icon-192.png',
  '/ik/public/icons/icon-512.png',
  '/ik/public/icons/icon-maskable-192.png',
  '/ik/public/icons/icon-maskable-512.png',
  '/ik/public/icons/apple-touch-icon.png'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(PRECACHE_ASSETS);
    }).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys.map((key) => {
          if (key !== CACHE_NAME) {
            return caches.delete(key);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;

  // Only handle GET requests
  if (req.method !== 'GET') {
    return;
  }

  // HTML Navigation requests: Network-first, fallback to offline.html
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).catch(() => {
        return caches.match(OFFLINE_URL);
      })
    );
    return;
  }

  // Static assets (CSS, JS, Fonts, Images): Cache-first with network fallback
  if (req.destination === 'style' || req.destination === 'script' || req.destination === 'image' || req.destination === 'font') {
    event.respondWith(
      caches.match(req).then((cached) => {
        if (cached) {
          // Revalidate in background
          fetch(req).then((networkRes) => {
            if (networkRes && networkRes.status === 200) {
              caches.open(CACHE_NAME).then((cache) => cache.put(req, networkRes));
            }
          }).catch(() => {});
          return cached;
        }
        return fetch(req).then((networkRes) => {
          if (networkRes && networkRes.status === 200) {
            const copy = networkRes.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
          }
          return networkRes;
        }).catch(() => {
          if (req.destination === 'image') {
            return caches.match('/ik/public/icons/icon-192.png');
          }
        });
      })
    );
    return;
  }

  // Default: Network with cache fallback
  event.respondWith(
    fetch(req).catch(() => caches.match(req))
  );
});
