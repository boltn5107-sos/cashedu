import './bootstrap';

// Service Worker — PWA
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

// PWA install prompt
let deferredPrompt = null;

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;

    // Show install banner after 3 s if not yet installed
    setTimeout(() => {
        const banner = document.getElementById('pwa-install-banner');
        if (banner && deferredPrompt) banner.classList.remove('hidden');
    }, 3000);
});

window.installPWA = function () {
    if (!deferredPrompt) return;
    deferredPrompt.prompt();
    deferredPrompt.userChoice.then(() => {
        deferredPrompt = null;
        const banner = document.getElementById('pwa-install-banner');
        if (banner) banner.classList.add('hidden');
    });
};

window.dismissInstall = function () {
    deferredPrompt = null;
    const banner = document.getElementById('pwa-install-banner');
    if (banner) banner.classList.add('hidden');
    // Don't show again for 7 days
    localStorage.setItem('pwa-dismissed', Date.now() + 7 * 86400000);
};

window.addEventListener('appinstalled', () => {
    deferredPrompt = null;
    const banner = document.getElementById('pwa-install-banner');
    if (banner) banner.classList.add('hidden');
});
