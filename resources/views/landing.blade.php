@extends('blank')
@section('isi')

<style>
    .landing-nav {
        background: rgba(255, 255, 255, 0.68);
        backdrop-filter: blur(22px) saturate(185%);
        -webkit-backdrop-filter: blur(22px) saturate(185%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.85);
        position: sticky;
        top: 0;
        z-index: 1020;
    }
    .portal-card {
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        text-decoration: none;
        color: inherit;
    }
    .portal-card:hover {
        transform: translateY(-4px);
    }
    .portal-icon-box {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 14px;
    }
</style>

<!-- Sticky Glass Navbar -->
<nav class="landing-nav py-2 py-sm-3">
    <div class="container d-flex justify-content-between align-items-center gap-2">
        <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
            <img src="{{ asset($school_logo ?? 'images/logo_smk6.png') }}" alt="Logo" style="width: 38px; height: 38px; object-fit: contain; border-radius: 10px;">
            <div class="lh-1">
                <div class="fw-bold small fs-6">{{ $school_name ?? 'SMKN 6 JEMBER' }}</div>
                <small class="text-muted" style="font-size: 0.72rem;">Presensi Digital</small>
            </div>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('petunjuk') }}" class="btn btn-light btn-sm" title="Petunjuk Penggunaan">
                <i class="bi bi-book-half text-info"></i>
                <span class="d-none d-sm-inline">Petunjuk</span>
            </a>
            <a href="{{ url('rekapAbsen') }}" class="btn btn-light btn-sm" title="Rekap Realtime">
                <i class="bi bi-graph-up-arrow text-primary"></i>
                <span class="d-none d-sm-inline">Rekap</span>
            </a>
            <a href="{{ url('admin/login') }}" class="btn btn-primary btn-sm" title="Login Admin">
                <i class="bi bi-shield-lock-fill"></i>
                <span class="d-none d-sm-inline">Admin</span>
            </a>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <!-- Hero Glass Card -->
    <section class="card border-0 p-4 p-md-5 mb-4 text-center">
        <div class="mx-auto" style="max-width: 640px;">
            <div class="d-inline-flex flex-wrap justify-content-center gap-2 mb-3">
                <span class="badge bg-primary-subtle"><i class="bi bi-phone-fill"></i> PWA Ready</span>
                <span class="badge bg-info-subtle"><i class="bi bi-lightning-charge-fill"></i> Realtime</span>
                <span class="badge bg-success-subtle"><i class="bi bi-people-fill"></i> Multi-Peran</span>
            </div>

            <h1 class="fw-bold fs-2 fs-md-1 mb-2 text-dark">
                {{ $app_title ?? 'Aplikasi Pencatat Kehadiran Siswa' }}
            </h1>
            <p class="text-muted small mb-4">
                Catat, ubah, dan pantau kehadiran siswa secara cepat dari ponsel maupun komputer.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ url('loginKelas') }}" class="btn btn-primary px-4 py-2">
                    <i class="bi bi-clipboard2-check-fill"></i> Petugas Kelas
                </a>
                <a href="{{ url('wali') }}" class="btn btn-light px-4 py-2">
                    <i class="bi bi-person-workspace text-info"></i> Wali Kelas
                </a>
                <a href="{{ url('bk') }}" class="btn btn-light px-4 py-2">
                    <i class="bi bi-heart-pulse-fill text-danger"></i> Guru BK
                </a>
                <a href="{{ url('petunjuk') }}" class="btn btn-light px-4 py-2">
                    <i class="bi bi-book-half text-primary"></i> Petunjuk
                </a>
            </div>
        </div>
    </section>

    <!-- Portal Akses Peran -->
    <section class="mb-4">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <a href="{{ url('loginKelas') }}" class="card portal-card h-100 p-3 p-sm-4 text-center">
                    <div class="portal-icon-box bg-primary-subtle mx-auto">
                        <i class="bi bi-clipboard2-check-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Petugas Kelas</h6>
                    <small class="text-muted">Input absen harian kelas</small>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <a href="{{ url('wali') }}" class="card portal-card h-100 p-3 p-sm-4 text-center">
                    <div class="portal-icon-box bg-info-subtle mx-auto">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Wali Kelas</h6>
                    <small class="text-muted">Kelola &amp; rekap kelas binaan</small>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <a href="{{ url('bk') }}" class="card portal-card h-100 p-3 p-sm-4 text-center">
                    <div class="portal-icon-box bg-danger-subtle mx-auto">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Guru BK</h6>
                    <small class="text-muted">Catat &amp; monitoring lintas kelas</small>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <a href="{{ url('admin/login') }}" class="card portal-card h-100 p-3 p-sm-4 text-center">
                    <div class="portal-icon-box bg-warning-subtle mx-auto">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Admin</h6>
                    <small class="text-muted">Kelola akun, siswa &amp; sistem</small>
                </a>
            </div>
        </div>
    </section>

    <!-- Rekap & Riwayat -->
    <section>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <a href="{{ url('rekapAbsen') }}" target="_blank" class="card portal-card p-3 p-sm-4 d-flex flex-row align-items-center gap-3">
                    <div class="portal-icon-box bg-primary-subtle mb-0 flex-shrink-0">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Dashboard Rekap Realtime</h6>
                        <small class="text-muted">Grafik ketidakhadiran &amp; statistik seluruh kelas</small>
                    </div>
                    <i class="bi bi-chevron-right ms-auto text-muted"></i>
                </a>
            </div>

            <div class="col-12 col-md-6">
                <a href="{{ url('rekapAbsen/histori') }}" target="_blank" class="card portal-card p-3 p-sm-4 d-flex flex-row align-items-center gap-3">
                    <div class="portal-icon-box bg-success-subtle mb-0 flex-shrink-0">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Histori &amp; Cetak Laporan</h6>
                        <small class="text-muted">Filter periode &amp; cetak rekap absensi siswa</small>
                    </div>
                    <i class="bi bi-chevron-right ms-auto text-muted"></i>
                </a>
            </div>
        </div>
    </section>
</main>

<footer class="container pb-4 text-center text-muted small">
    <i class="bi bi-mortarboard-fill me-1"></i> {{ $school_name ?? 'SMKN 6 JEMBER' }} &bull; {{ date('Y') }}
</footer>

@endsection
