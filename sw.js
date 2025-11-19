// sw.js
const CACHE_NAME = 'shop-v1';

// -------------------------------------------------
// 1. Install – cache nothing (you can add assets later)
// -------------------------------------------------
self.addEventListener('install', e => {
  self.skipWaiting();
});

// -------------------------------------------------
// 2. Activate – claim clients immediately
// -------------------------------------------------
self.addEventListener('activate', e => {
  e.waitUntil(self.clients.claim());
});

// -------------------------------------------------
// 3. Push – receive a push from the server
// -------------------------------------------------
self.addEventListener('push', event => {
  const data = event.data ? event.data.json() : {};
  const title = data.title || 'New Offer!';
  const options = {
    body: data.body || 'Check out the latest deals.',
    icon: '/images/logo.png',
    badge: '/images/badge.png',
    data: data.url || '/',
    tag: 'shop-push'
  };

  event.waitUntil(self.registration.showNotification(title, options));
});

// -------------------------------------------------
// 4. Notification click – open the shop
// -------------------------------------------------
self.addEventListener('notificationclick', event => {
  event.notification.close();
  const url = event.notification.data || '/';
  event.waitUntil(
    clients.matchAll({ type: 'window', includeUncontrolled: true })
      .then(clientList => {
        // If a window is already open, focus it
        for (const client of clientList) {
          if (client.url === url && 'focus' in client) return client.focus();
        }
        // Otherwise open a new one
        if (clients.openWindow) return clients.openWindow(url);
      })
  );
});

// -------------------------------------------------
// 5. Background Sync – sync cart when back online
// -------------------------------------------------
self.addEventListener('sync', event => {
  if (event.tag === 'sync-cart') {
    event.waitUntil(syncCart());
  }
});

async function syncCart() {
  // Example: read pending requests from IndexedDB and POST them
  // (implementation depends on your cart storage)
  console.log('Syncing cart…');
}