@php
    $modalId = $modalId ?? 'modalGantiPassword';
    $roleLabel = $roleLabel ?? 'Pengguna';
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ $action }}" method="POST">
                @csrf
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="{{ $modalId }}Label">
                        <i class="bi bi-shield-lock-fill text-primary me-2"></i>Ganti Kata Sandi {{ $roleLabel }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @if(session('password_error'))
                        <div class="alert alert-danger py-2 small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('password_error') }}
                        </div>
                    @endif

                    @if(session('open_password_modal') && $errors->any())
                        <div class="alert alert-danger py-2 small mb-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="{{ $modalId }}_current" class="form-label fw-semibold small">Kata Sandi Saat Ini</label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="{{ $modalId }}_current" class="form-control" required placeholder="Masukkan kata sandi saat ini">
                            <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="{{ $modalId }}_current" title="Lihat/Sembunyikan">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="{{ $modalId }}_new" class="form-label fw-semibold small">Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="{{ $modalId }}_new" class="form-control" minlength="6" required placeholder="Minimal 6 karakter">
                            <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="{{ $modalId }}_new" title="Lihat/Sembunyikan">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="{{ $modalId }}_confirm" class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-group">
                            <input type="password" name="new_password_confirmation" id="{{ $modalId }}_confirm" class="form-control" minlength="6" required placeholder="Ulangi kata sandi baru">
                            <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="{{ $modalId }}_confirm" title="Lihat/Sembunyikan">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light flex-nowrap gap-2">
                    <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary flex-fill fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('{{ $modalId }}');
    if (!modalEl) return;

    modalEl.querySelectorAll('.toggle-pwd-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.getAttribute('data-target'));
            const icon = btn.querySelector('i');
            if (!input || !icon) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    @if(session('open_password_modal'))
        const instance = new bootstrap.Modal(modalEl);
        instance.show();
    @endif
});
</script>
