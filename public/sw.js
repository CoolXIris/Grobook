self.addEventListener('push', (event) => {
    let payload = {};
    try {
        payload = event.data?.json() ?? {};
    } catch {
        payload = { body: event.data?.text() ?? '' };
    }

    event.waitUntil(self.registration.showNotification(payload.title ?? 'Grobook', {
        body: payload.body ?? 'Ada pembaruan pada proses naskah publikasi.',
        icon: '/img/logo_grobook.png',
        badge: '/img/logo_grobook.png',
        data: { url: payload.url ?? '/dashboard' },
        tag: payload.url ?? 'grobook-publication',
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const target = new URL(event.notification.data?.url ?? '/dashboard', self.location.origin).href;

    event.waitUntil((async () => {
        const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        for (const client of windows) {
            if (client.url === target && 'focus' in client) return client.focus();
        }
        return self.clients.openWindow(target);
    })());
});
