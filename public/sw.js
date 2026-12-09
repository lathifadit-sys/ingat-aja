const DEFAULT_ICON = '/icons/icon-192.png';
const DEFAULT_BADGE = '/icons/badge-72.png';
const DEFAULT_URL = '/klien/notifikasi';

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('push', (event) => {
    let payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch (error) {
        payload = {
            title: 'IngatAja',
            body: event.data ? event.data.text() : 'Ada pengingat baru untukmu.',
        };
    }

    const title = payload.title || 'IngatAja';
    const options = {
        body: payload.body || 'Ada pengingat baru untukmu.',
        icon: payload.icon || DEFAULT_ICON,
        badge: payload.badge || DEFAULT_BADGE,
        data: payload.data || { url: DEFAULT_URL },
        tag: payload.tag || 'ingataja',
        renotify: Boolean(payload.renotify),
        actions: payload.actions || [],
        vibrate: payload.vibrate && payload.vibrate.length ? payload.vibrate : [120, 60, 120],
        lang: 'id',
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const targetUrl = new URL(
        event.notification.data && event.notification.data.url ? event.notification.data.url : DEFAULT_URL,
        self.location.origin,
    ).href;

    event.waitUntil(
        self.clients
            .matchAll({ type: 'window', includeUncontrolled: true })
            .then((clientList) => {
                for (const client of clientList) {
                    if (client.url.startsWith(self.location.origin)) {
                        client.focus();

                        if ('navigate' in client) {
                            return client.navigate(targetUrl);
                        }

                        return client;
                    }
                }

                return self.clients.openWindow(targetUrl);
            }),
    );
});
