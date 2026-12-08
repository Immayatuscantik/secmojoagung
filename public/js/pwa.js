// Mendaftarkan service worker agar aplikasi bisa dipasang ke layar utama HP.
// Service worker hanya berjalan di HTTPS (atau localhost).
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' })
            .catch((galat) => console.warn('Service worker gagal didaftarkan:', galat));
    });
}
