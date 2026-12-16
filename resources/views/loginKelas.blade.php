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
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary mb-2" style="width: 48px; height: 48px; font-size: 1.4rem;">
                      <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <h5 class="card-title text-center pb-0 fs-5 fw-bold">Absensi Kelas</h5>
                  </div>

                  <form class="row g-3 needs-validation" action="prosesLoginKelas" method="POST">
                    @csrf
                    <div class="col-12">
                      <label for="yourUsername" class="form-label small fw-semibold"><i class="bi bi-person-badge me-1"></i>Kode Pengguna</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend"><i class="bi bi-person"></i></span>
                        <input type="text" name="kode" class="form-control" id="yourUsername" placeholder="Kode pengguna" required>
                        <div class="invalid-feedback">Wajib diisi.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label small fw-semibold"><i class="bi bi-shield-lock me-1"></i>Kata Sandi</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="sandi" class="form-control" id="yourPassword" placeholder="••••••••" required>
                        <div class="invalid-feedback">Wajib diisi.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
                    </div>
                    <div class="col-12 text-center">
                      <a href="regPetugasKelas" class="small fw-semibold"><i class="bi bi-person-plus me-1"></i>Daftar Akun</a>
                    </div>
                  </form>

                </div>
              </div>

              <div class="credits text-center">
                <div class="fw-semibold text-dark">{{ $school_name ?? 'SMKN 6 JEMBER' }}</div>
                <div class="text-muted small">{{ $app_title ?? 'Aplikasi Absensi Kelas' }}</div>
                <div class="mt-2">
                  <a href="{{ url('admin/login') }}" class="text-secondary small text-decoration-none">
                    <i class="bi bi-shield-lock me-1"></i>Portal Admin
                  </a>
                </div>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->
@endsection
