@extends('blank')
@section('isi')
  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-3 py-sm-4">
                <img src="{{asset($school_logo ?? 'images/logo_smk6.png')}}" class="logo-img-auth" alt="{{ $school_name ?? 'Logo' }}">
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-3 pb-2 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info-subtle mb-2" style="width: 48px; height: 48px; font-size: 1.4rem;">
                      <i class="bi bi-person-workspace"></i>
                    </div>
                    <h5 class="card-title text-center pb-0 fs-5 fw-bold">Portal Wali Kelas</h5>
                    <p class="text-muted small mb-0">Masukkan <strong>Kode Pengguna</strong> dan <strong>Kata Sandi</strong> akun Anda</p>
                  </div>

                  <form class="row g-3 needs-validation" action="prosesLoginWali" method="POST">
                    @csrf
                    <div class="col-12">
                      <label for="yourUsername" class="form-label small fw-semibold"><i class="bi bi-person-badge me-1"></i>Kode Pengguna</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend"><i class="bi bi-person"></i></span>
                        <input type="text" name="kode" class="form-control" id="yourUsername" placeholder="Masukkan Kode Pengguna" required autofocus>
                        <div class="invalid-feedback">Kode Pengguna wajib diisi.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label small fw-semibold"><i class="bi bi-shield-lock me-1"></i>Kata Sandi</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="sandi" class="form-control" id="yourPassword" placeholder="Masukkan Kata Sandi" required>
                        <button type="button" class="btn btn-light border" id="toggleWaliPassword" aria-label="Lihat Kata Sandi" title="Lihat / Sembunyikan Sandi">
                          <i class="bi bi-eye" id="toggleWaliPasswordIcon"></i>
                        </button>
                        <div class="invalid-feedback">Kata Sandi wajib diisi.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
                    </div>
                    <div class="col-12 text-center">
                      <div class="small text-muted mb-1">Belum punya akun? <a href="regWaliKelas" class="fw-semibold"><i class="bi bi-person-plus me-1"></i>Daftar Akun</a></div>
                      <a href="{{ url('/') }}" class="small text-muted text-decoration-none"><i class="bi bi-house me-1"></i>Beranda</a>
                    </div>
                  </form>

                  <script>
                    document.addEventListener('DOMContentLoaded', function () {
                      const pwdInput = document.getElementById('yourPassword');
                      const toggleBtn = document.getElementById('toggleWaliPassword');
                      const toggleIcon = document.getElementById('toggleWaliPasswordIcon');
                      if (pwdInput && toggleBtn && toggleIcon) {
                        toggleBtn.addEventListener('click', function () {
                          const isHidden = pwdInput.type === 'password';
                          pwdInput.type = isHidden ? 'text' : 'password';
                          toggleIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                        });
                      }
                    });
                  </script>

                </div>
              </div>

              <div class="credits text-center">
                <div class="fw-semibold text-dark">{{ $school_name ?? 'SMKN 6 JEMBER' }}</div>
                <div class="text-muted small">{{ $app_title ?? 'Aplikasi Absensi Kelas' }}</div>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->
@endsection
