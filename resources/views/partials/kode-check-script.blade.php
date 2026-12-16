<script>
    document.addEventListener('DOMContentLoaded', function () {
        const kodeInput = document.getElementById('yourUsername');
        const kodeStatus = document.getElementById('kodeAvailabilityFeedback');
        const submitBtn = document.querySelector('form button[type="submit"]');
        if (!kodeInput || !kodeStatus) return;

        const accountType = kodeInput.dataset.accountType || 'petugas';
        let debounceTimer = null;
        let isCodeTaken = false;

        async function checkKodeAvailability() {
            const kode = kodeInput.value.trim();
            if (!kode) {
                isCodeTaken = false;
                kodeInput.classList.remove('is-invalid', 'is-valid');
                kodeStatus.textContent = '';
                kodeStatus.className = 'small mt-1';
                if (submitBtn) submitBtn.disabled = false;
                return;
            }

            try {
                const url = "{{ url('cek-kode-akun') }}?type=" + encodeURIComponent(accountType) + "&kode=" + encodeURIComponent(kode);
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();

                if (data.available === false) {
                    isCodeTaken = true;
                    kodeInput.classList.remove('is-valid');
                    kodeInput.classList.add('is-invalid');
                    kodeStatus.textContent = data.message || 'Kode sudah digunakan. Silakan ganti kode lain.';
                    kodeStatus.className = 'small mt-1 text-danger fw-semibold';
                    if (submitBtn) submitBtn.disabled = true;
                } else {
                    isCodeTaken = false;
                    kodeInput.classList.remove('is-invalid');
                    kodeInput.classList.add('is-valid');
                    kodeStatus.textContent = data.message || 'Kode tersedia.';
                    kodeStatus.className = 'small mt-1 text-success';
                    if (submitBtn) submitBtn.disabled = false;
                }
            } catch (e) {
                // Fallback to server-side validation if network fails
            }
        }

        kodeInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(checkKodeAvailability, 350);
        });

        const form = kodeInput.closest('form');
        if (form) {
            form.addEventListener('submit', function (e) {
                if (isCodeTaken) {
                    e.preventDefault();
                    kodeInput.focus();
                }
            });
        }
    });
</script>
