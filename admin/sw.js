// Service Worker for Push Notifications
self.addEventListener('push', function(event) {
    if (event.data) {
        const data = event.data.json();
        
        const options = {
            body: data.message,
            icon: '/admin/logo/logo.png',
            badge: '/admin/logo/logo.png',
            vibrate: [200, 100, 200],
            data: {
                url: data.url || '/admin/dashboard.php',
                timestamp: Date.now()
            },
            actions: [
                {
                    action: 'view',
                    title: 'View Dashboard',
                    icon: '/admin/logo/logo.png'
                },
                {
                    action: 'dismiss',
                    title: 'Dismiss'
                }
            ],
            requireInteraction: true,
            silent: false
        };
        
        event.waitUntil(
            self.registration.showNotification(data.title, options)
        );
    }
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();
    
    if (event.action === 'view' || !event.action) {
        event.waitUntil(
            clients.openWindow(event.notification.data.url)
        );
    }
});

self.addEventListener('notificationclose', function(event) {
    console.log('Notification closed:', event.notification.tag);
});