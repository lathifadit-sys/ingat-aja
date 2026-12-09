import Alpine from 'alpinejs';

const meta = (name) => document.querySelector(`meta[name="${name}"]`)?.content ?? null;

const csrfToken = () => meta('csrf-token') ?? '';

function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const rawData = window.atob(base64);
    const outputArray = new Uint8Array(rawData.length);

    for (let i = 0; i < rawData.length; i += 1) {
        outputArray[i] = rawData.charCodeAt(i);
    }

    return outputArray;
}

async function jsonRequest(url, options = {}) {
    return fetch(url, {
        ...options,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
            ...(options.headers ?? {}),
        },
    });
}

Alpine.data('notificationBell', (initialCount = 0) => ({
    count: Number(initialCount) || 0,
    timer: null,

    init() {
        this.refresh();

        this.timer = window.setInterval(() => {
            if (!document.hidden) {
                this.refresh();
            }
        }, 60000);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.refresh();
            }
        });
    },

    async refresh() {
        const url = meta('unread-count-url');

        if (!url) {
            return;
        }

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });

            if (response.ok) {
                const data = await response.json();
                this.count = Number(data.count) || 0;
            }
        } catch (error) {
            console.debug('Gagal memperbarui jumlah notifikasi.', error);
        }
    },
}));

Alpine.data('pushBanner', () => ({
    visible: false,
    loading: false,
    message: 'Dapatkan pengingat tugas dan pengumuman langsung di HP.',

    async init() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
            return;
        }

        if (window.localStorage.getItem('ingataja-push-dismissed') === '1') {
            return;
        }

        try {
            const registration = await navigator.serviceWorker.getRegistration();
            const subscription = registration ? await registration.pushManager.getSubscription() : null;

            if (!subscription) {
                this.visible = true;
            }
        } catch (error) {
            console.debug('Status notifikasi tidak dapat diperiksa.', error);
        }
    },

    dismiss() {
        this.visible = false;
        window.localStorage.setItem('ingataja-push-dismissed', '1');
    },

    async enable() {
        this.loading = true;

        try {
            const subscribeUrl = meta('push-subscribe-url');
            const testUrl = meta('push-test-url');
            const vapidKey = meta('vapid-public-key');

            if (!subscribeUrl || !vapidKey) {
                this.message = 'Notifikasi belum siap. Hubungi admin sekolah.';
                return;
            }

            if (Notification.permission === 'denied') {
                this.message = 'Notifikasi diblokir browser. Ubah izin notifikasi di pengaturan situs.';
                return;
            }

            if (Notification.permission !== 'granted') {
                const permission = await Notification.requestPermission();

                if (permission !== 'granted') {
                    this.message = 'Izin notifikasi belum diberikan.';
                    return;
                }
            }

            await navigator.serviceWorker.register('/sw.js');
            const registration = await navigator.serviceWorker.ready;
            let subscription = await registration.pushManager.getSubscription();

            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(vapidKey),
                });
            }

            const payload = subscription.toJSON();
            const contentEncoding = (window.PushManager.supportedContentEncodings ?? []).includes('aes128gcm')
                ? 'aes128gcm'
                : 'aesgcm';

            const response = await jsonRequest(subscribeUrl, {
                method: 'POST',
                body: JSON.stringify({
                    endpoint: payload.endpoint,
                    keys: payload.keys,
                    contentEncoding,
                }),
            });

            if (!response.ok) {
                throw new Error('Langganan notifikasi gagal disimpan.');
            }

            window.localStorage.removeItem('ingataja-push-dismissed');
            this.visible = false;

            if (testUrl) {
                jsonRequest(testUrl, { method: 'POST' }).catch(() => {});
            }
        } catch (error) {
            console.error('Gagal mengaktifkan notifikasi.', error);
            this.message = 'Gagal mengaktifkan notifikasi. Coba lagi, ya.';
        } finally {
            this.loading = false;
        }
    },
}));

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch((error) => {
            console.debug('Service worker gagal didaftarkan.', error);
        });
    });
}
