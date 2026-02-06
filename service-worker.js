self.addEventListener('install', (event) => {
    event.waitUntil(
      caches.open('music-player-cache').then((cache) => {
        return cache.addAll([
          '/',
          '/index.php',
          '/css/styles.css',
          '/js/app.js',
          '/icons/icon-192x192.png',
          '/icons/icon-512x512.png',
          // Add other assets you want to cache
        ]);
      })
    );
  });
  
  self.addEventListener('fetch', (event) => {
    event.respondWith(
      caches.match(event.request).then((response) => {
        return response || fetch(event.request).then((response) => {
          return caches.open('music-player-cache').then((cache) => {
            cache.put(event.request, response.clone());
            return response;
          });
        });
      })
    );
  });