const CACHE_NAME = 'sawa-rent-car-v33';

const STATIC_ASSETS = [
  '/',
  '/index.php',
  '/site.webmanifest',
  '/icon-192.png',
  '/icon-512.png',
  '/assets/css/fontawesome.min.css',
  '/assets/css/bootstrap-home.rtl.min.css',
  '/assets/css/animations.min.css',
  '/assets/css/website-modern-home.min.css',
  '/assets/css/sawa-theme.css',
  '/assets/css/responsive-home.min.css',
  '/assets/css/sawa-pro-home.min.css',
  '/assets/js/site.js',
  '/assets/js/mobile.js',
  '/assets/js/lite-bootstrap.js',
  '/assets/js/analytics.js',
  '/assets/js/booking-wizard.js'
];

self.addEventListener('install', event => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache =>
      Promise.all(STATIC_ASSETS.map(url => cache.add(url).catch(() => null)))
    )
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys()
      .then(names => Promise.all(names.filter(name => name !== CACHE_NAME).map(name => caches.delete(name))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  const request = event.request;
  if (request.method !== 'GET') return;

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;

  // Navigations: network first, offline falls back to the cached homepage.
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request)
        .then(response => {
          if (response && response.status === 200) {
            const clone = response.clone();
            caches.open(CACHE_NAME).then(cache => cache.put(request, clone));
          }
          return response;
        })
        .catch(() => caches.match(request).then(cached => cached || caches.match('/')))
    );
    return;
  }

  // Static assets: cache first, then refresh in the background.
  if (/\.(css|js|png|jpg|jpeg|gif|svg|webp|ico|woff2?|ttf|eot)$/i.test(url.pathname)) {
    event.respondWith(
      caches.match(request).then(cached => {
        const network = fetch(request)
          .then(response => {
            if (response && response.status === 200) {
              const clone = response.clone();
              caches.open(CACHE_NAME).then(cache => cache.put(request, clone));
            }
            return response;
          })
          .catch(() => cached);
        return cached || network;
      })
    );
    return;
  }

  // Everything else: network first with cache fallback.
  event.respondWith(
    fetch(request)
      .then(response => {
        if (response && response.status === 200) {
          const clone = response.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(request, clone));
        }
        return response;
      })
      .catch(() => caches.match(request))
  );
});
