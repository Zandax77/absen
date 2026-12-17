@php
    $vapidPublicKey = config('services.webpush.public_key');
@endphp

@if(!empty($vapidPublicKey))
<div id="webpushCard" class="alert alert-light border shadow-sm mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2" role="region" aria-label="Pengaturan Notifikasi Push">
    <div class="d-flex align-items-center gap-2">
        <i id="webpushIcon" class="bi bi-bell-slash text-secondary fs-5"></i>
        <div>
            <div class="fw-semibold small mb-0" id="webpushTitle">Notifikasi Perangkat (Web Push)</div>
            <div class="text-muted" style="font-size: 0.8rem;" id="webpushStatus">Memeriksa status notifikasi browser...</div>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 flex-shrink-0">
        <button type="button" id="webpushTestBtn" class="btn btn-outline-secondary btn-sm d-none">
            <i class="bi bi-send"></i> Uji
        </button>
        <button type="button" id="webpushToggleBtn" class="btn btn-primary btn-sm" disabled>
            <i class="bi bi-bell-fill"></i> Aktifkan Notifikasi
        </button>
    </div>
</div>

<script>
(function () {
    const publicKey = @json($vapidPublicKey);
    const subscribeUrl = @json(route('push.subscribe'));
    const unsubscribeUrl = @json(route('push.unsubscribe'));
    const testUrl = @json(route('push.test'));
    const csrfToken = @json(csrf_token());

    const iconEl = document.getElementById('webpushIcon');
    const statusEl = document.getElementById('webpushStatus');
    const toggleBtn = document.getElementById('webpushToggleBtn');
    const testBtn = document.getElementById('webpushTestBtn');

    if (!toggleBtn || !statusEl) return;

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    async function postJson(url, payload) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload || {})
        });
        if (!res.ok) {
            throw new Error('HTTP ' + res.status);
        }
        return res.json();
    }

    function renderState(subscribed, message, disabled = false) {
        statusEl.textContent = message;
        toggleBtn.disabled = disabled;

        if (subscribed) {
            iconEl.className = 'bi bi-bell-fill text-success fs-5';
            toggleBtn.className = 'btn btn-outline-danger btn-sm';
            toggleBtn.innerHTML = '<i class="bi bi-bell-slash"></i> Matikan';
            testBtn.classList.remove('d-none');
        } else {
            iconEl.className = 'bi bi-bell-slash text-secondary fs-5';
            toggleBtn.className = 'btn btn-primary btn-sm';
            toggleBtn.innerHTML = '<i class="bi bi-bell-fill"></i> Aktifkan Notifikasi';
            testBtn.classList.add('d-none');
        }
    }

    async function initWebPush() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
            renderState(false, 'Browser ini tidak mendukung Web Push (di iPhone/iPad, install aplikasi ke Home Screen terlebih dahulu).', true);
            return;
        }

        if (Notification.permission === 'denied') {
            renderState(false, 'Izin notifikasi diblokir oleh browser. Aktifkan izin notifikasi di pengaturan situs.', true);
            return;
        }

        try {
            const reg = await navigator.serviceWorker.ready;
            const sub = await reg.pushManager.getSubscription();
            if (sub) {
                await postJson(subscribeUrl, sub.toJSON());
                renderState(true, 'Aktif di perangkat ini. Anda akan menerima pemberitahuan absensi secara otomatis.');
            } else {
                renderState(false, 'Belum aktif di perangkat ini. Klik Aktifkan Notifikasi untuk menerima pemberitahuan.');
            }
        } catch (err) {
            renderState(false, 'Gagal memeriksa status notifikasi: ' + err.message, false);
        }
    }

    toggleBtn.addEventListener('click', async function () {
        toggleBtn.disabled = true;
        try {
            const reg = await navigator.serviceWorker.ready;
            const existing = await reg.pushManager.getSubscription();

            if (existing) {
                await postJson(unsubscribeUrl, { endpoint: existing.endpoint });
                await existing.unsubscribe();
                renderState(false, 'Notifikasi di perangkat ini telah dimatikan.');
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                renderState(false, 'Izin notifikasi tidak diberikan.', permission === 'denied');
                return;
            }

            const sub = await reg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });

            await postJson(subscribeUrl, sub.toJSON());
            renderState(true, 'Notifikasi berhasil diaktifkan di perangkat ini.');
        } catch (err) {
            renderState(false, 'Gagal mengatur notifikasi: ' + err.message, false);
        }
    });

    if (testBtn) {
        testBtn.addEventListener('click', async function () {
            testBtn.disabled = true;
            try {
                const data = await postJson(testUrl, {});
                statusEl.textContent = data.ok
                    ? 'Notifikasi uji coba dikirim ke perangkat Anda.'
                    : 'Notifikasi uji coba gagal dikirim. Coba aktifkan ulang.';
            } catch (err) {
                statusEl.textContent = 'Gagal mengirim notifikasi uji coba: ' + err.message;
            } finally {
                testBtn.disabled = false;
            }
        });
    }

    window.addEventListener('load', initWebPush);
})();
</script>
@endif
