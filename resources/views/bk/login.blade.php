@extends('blank')
@section('isi')
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-3 py-sm-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-3 py-sm-4">
                <img src="{{ $school_logo ? asset($school_logo) : asset('images/logo_smk6.png') }}" class="logo-img-auth" alt="{{ $school_name ?? 'Logo Sekolah' }}">
              </div>

              <div class="card mb-3 shadow-sm border-0 w-100">
                <div class="card-body p-3 p-sm-4">
                  <div class="pt-2 pb-2 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-2" style="width: 48px; height: 48px; font-size: 1.4rem;">
                      <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <h5 class="card-title text-center pb-0 fs-5 fw-bold">Portal Guru BK</h5>
                  </div>

                  @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm small mb-3" role="alert">
                      <i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}
                    </div>
                  @endif

                  <form class="row g-3 needs-validation" action="{{ url('prosesLoginBk') }}" method="POST">
                    @csrf
                    <div class="col-12">
                      <label for="bkKode" class="form-label fw-semibold small"><i class="bi bi-person-badge me-1"></i>Kode Guru BK</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="kode" class="form-control" id="bkKode" placeholder="kode_bk" required autofocus>
                        <div class="invalid-feedback">Wajib diisi.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="bkSandi" class="form-label fw-semibold small"><i class="bi bi-shield-lock me-1"></i>Kata Sandi</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="sandi" class="form-control" id="bkSandi" placeholder="••••••••" required>
                        <div class="invalid-feedback">Wajib diisi.</div>
                      </div>
                    </div>

                    <div class="col-12 pt-1">
                      <button class="btn btn-primary w-100 py-2 fw-semibold shadow-sm" type="submit"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
                    </div>
                    <div class="col-12 text-center">
                      <div class="d-flex justify-content-center gap-3 small text-muted">
                        <a href="{{ url('loginKelas') }}">Petugas Kelas</a>
                        <span>&bull;</span>
                        <a href="{{ url('wali') }}">Wali Kelas</a>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <div class="credits text-center text-muted small">
                {{ $school_name ?? 'SMKN 6 JEMBER' }} &bull; Bimbingan Konseling
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
@endsection
