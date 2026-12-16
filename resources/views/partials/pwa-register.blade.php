<div id="pwaInstallBanner" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080; display: none;">
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-lg"
         style="background: rgba(255,255,255,0.78); backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%); border: 1px solid rgba(255,255,255,0.9);">
        <img src="{{ asset('images/logo_smk6.png') }}" alt="App Icon" style="width: 28px; height: 28px; border-radius: 8px; object-fit: cover;">
        <span class="small fw-semibold text-dark">Install Aplikasi</span>
        <button type="button" id="pwaInstallBtn" class="btn btn-primary btn-sm rounded-pill px-3 py-1">Pasang</button>
        <button type="button" id="pwaDismissBtn" class="btn-close btn-close-sm ms-1" aria-label="Tutup" style="font-size: 0.65rem;"></button>
    </div>
</div>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(function () {});
        });
    }

    (function () {
        let deferredPrompt = null;
        const banner = document.getElementById('pwaInstallBanner');
        const installBtn = document.getElementById('pwaInstallBtn');
        const dismissBtn = document.getElementById('pwaDismissBtn');

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            if (banner) banner.style.display = 'block';
        });

        if (installBtn) {
            installBtn.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                if (banner) banner.style.display = 'none';
            });
        }

        if (dismissBtn) {
            dismissBtn.addEventListener('click', function () {
                if (banner) banner.style.display = 'none';
            });
        }

        window.addEventListener('appinstalled', function () {
            if (banner) banner.style.display = 'none';
            deferredPrompt = null;
        });
    })();
</script>
