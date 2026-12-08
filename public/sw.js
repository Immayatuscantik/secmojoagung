// Service worker SEC Mojoagung.
// Tujuan: membuat aplikasi bisa dipasang (installable) dan memuat aset statis lebih cepat.
// Halaman dan data (absensi, honor, jadwal) TIDAK di-cache, selalu diambil dari server,
// supaya data yang tampil selalu terbaru dan sesi login tidak terganggu.

const NAMA_CACHE = 'sec-mojoagung-v1';
const ASET_AWAL = [
    '/css/app.css',
    '/images/logo.png',
    '/images/pwa/icon-192.png',
    '/images/pwa/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(NAMA_CACHE)
            .then((cache) => cache.addAll(ASET_AWAL))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((daftar) => Promise.all(
                daftar.filter((nama) => nama !== NAMA_CACHE).map((nama) => caches.delete(nama))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const permintaan = event.request;
    const url = new URL(permintaan.url);

    // Hanya GET dari domain sendiri. Halaman PHP dan form tidak disentuh.
    if (permintaan.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // CSS: selalu coba jaringan dulu supaya perubahan tampilan langsung terlihat.
    // Jika offline, pakai salinan cache.
    if (url.pathname.startsWith('/css/')) {
        event.respondWith(
            fetch(permintaan)
                .then((respon) => {
                    if (respon.ok) {
                        const salinan = respon.clone();
                        caches.open(NAMA_CACHE).then((cache) => cache.put(permintaan, salinan));
                    }
                    return respon;
                })
                .catch(() => caches.match(permintaan))
        );
        return;
    }

    // Gambar: ambil dari cache dulu, kalau belum ada baru ambil dari jaringan.
    if (url.pathname.startsWith('/images/')) {
        event.respondWith(
            caches.match(permintaan).then((hit) => hit || fetch(permintaan).then((respon) => {
                if (respon.ok) {
                    const salinan = respon.clone();
                    caches.open(NAMA_CACHE).then((cache) => cache.put(permintaan, salinan));
                }
                return respon;
            }))
        );
    }
});
