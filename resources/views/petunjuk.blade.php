@extends('blank')
@section('isi')

<style>
    .guide-nav {
        background: rgba(255, 255, 255, 0.68);
        backdrop-filter: blur(22px) saturate(185%);
        -webkit-backdrop-filter: blur(22px) saturate(185%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.85);
        position: sticky;
        top: 0;
        z-index: 1020;
    }
    .step-badge {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
</style>

<nav class="guide-nav py-2 py-sm-3">
    <div class="container d-flex justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle" style="width: 38px; height: 38px; font-size: 1.15rem;">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="lh-1">
                <div class="fw-bold small fs-6">Petunjuk Penggunaan</div>
                <small class="text-muted" style="font-size: 0.72rem;">{{ $school_name ?? 'SMKN 6 JEMBER' }}</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ asset('docs/Petunjuk_Penggunaan_Aplikasi_Absensi.pdf') }}" download="Petunjuk_Penggunaan_Aplikasi_Absensi.pdf" class="btn btn-primary btn-sm shadow-sm">
                <i class="bi bi-file-earmark-pdf-fill"></i> <span class="d-none d-sm-inline">Unduh</span> PDF
            </a>
            <a href="{{ url('/') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> <span>Beranda</span>
            </a>
        </div>
    </div>
</nav>

<main class="container py-4">
    <!-- Tab Navigasi Peran -->
    <div class="mb-4 p-1 rounded-4" style="background: rgba(255,255,255,0.52); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,0.85);">
        <ul class="nav nav-pills flex-wrap gap-1" id="guideTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold btn-sm px-3 py-2 rounded-3" data-bs-toggle="pill" data-bs-target="#guide-petugas" type="button" role="tab">
                    <i class="bi bi-clipboard2-check-fill"></i> Petugas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" data-bs-toggle="pill" data-bs-target="#guide-wali" type="button" role="tab">
                    <i class="bi bi-person-workspace"></i> Wali Kelas
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" data-bs-toggle="pill" data-bs-target="#guide-bk" type="button" role="tab">
                    <i class="bi bi-heart-pulse-fill"></i> Guru BK
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" data-bs-toggle="pill" data-bs-target="#guide-admin" type="button" role="tab">
                    <i class="bi bi-shield-lock-fill"></i> Admin
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" data-bs-toggle="pill" data-bs-target="#guide-pwa" type="button" role="tab">
                    <i class="bi bi-phone-fill"></i> Install PWA
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <!-- Petugas Kelas -->
        <div class="tab-pane fade show active" id="guide-petugas" role="tabpanel">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-clipboard2-check-fill text-primary me-2"></i>Petugas Absensi Kelas</h5>
                    <a href="{{ url('loginKelas') }}" class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-in-right"></i> Buka Portal</a>
                </div>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-primary-subtle">1</span>
                        <div><strong>Daftar Akun:</strong> Pilih menu <em>Daftar Akun</em>, isi nama, kelas, dan <strong>kode unik</strong> (sistem otomatis memperingatkan jika kode sudah dipakai).</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-primary-subtle">2</span>
                        <div><strong>Persetujuan Admin:</strong> Tunggu Admin menyetujui akun petugas agar bisa login.</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-primary-subtle">3</span>
                        <div><strong>Catat Ketidakhadiran atau Lapor Nihil:</strong> Klik tombol <i class="bi bi-person-plus-fill text-primary"></i> <strong>Tambah</strong> untuk mencatat siswa <strong>Alpha / Izin / Sakit</strong>. Jika seluruh siswa hadir, klik tombol <strong>Lapor Hadir Semua (Nihil)</strong> agar status kelas tercatat sudah melapor.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wali Kelas -->
        <div class="tab-pane fade" id="guide-wali" role="tabpanel">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-person-workspace text-info me-2"></i>Portal Wali Kelas</h5>
                    <a href="{{ url('wali') }}" class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-in-right"></i> Buka Portal</a>
                </div>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-info-subtle">1</span>
                        <div><strong>Login / Daftar:</strong> Masuk menggunakan kode wali kelas yang terdaftar atau daftar akun baru dengan kode unik.</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-info-subtle">2</span>
                        <div><strong>Kelola Absensi &amp; Bukti Surat Izin:</strong> Gunakan tombol <i class="bi bi-person-plus-fill text-warning"></i> <strong>Tambah</strong>, <i class="bi bi-pencil-square text-primary"></i> <strong>Ubah</strong> untuk mengganti keterangan (Alpha/Izin/Sakit), atau <i class="bi bi-trash text-danger"></i> <strong>Hapus</strong>. Saat memilih <strong>Izin</strong>, tersedia kolom untuk mengunggah <strong>Bukti Surat Izin</strong> (JPG/PNG/WEBP/PDF maks. 2MB).</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-info-subtle">3</span>
                        <div><strong>Monitoring Kelas Belum Lapor &amp; Peringatan:</strong> Sistem menampilkan peringatan jika petugas kelas belum melapor hari ini (belum ada absen maupun laporan nihil), serta menyorot siswa dengan Alpha &ge; 3 hari berturut-turut atau Izin/Sakit &gt; 3 kali.</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-info-subtle">4</span>
                        <div><strong>Rekap, Infografis &amp; Notifikasi Web Push:</strong> Pantau grafik proporsi &amp; tren harian, klik <i class="bi bi-printer-fill"></i> <strong>Cetak</strong> atau <i class="bi bi-clock-history"></i> <strong>Histori</strong>, dan klik <strong>Aktifkan Notifikasi</strong> agar pemberitahuan langsung masuk ke perangkat Anda.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guru BK -->
        <div class="tab-pane fade" id="guide-bk" role="tabpanel">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-heart-pulse-fill text-danger me-2"></i>Portal Guru BK</h5>
                    <a href="{{ url('bk') }}" class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-in-right"></i> Buka Portal</a>
                </div>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-danger-subtle">1</span>
                        <div><strong>Login Guru BK:</strong> Masuk memakai kode &amp; kata sandi Guru BK yang dibuat oleh Admin.</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-danger-subtle">2</span>
                        <div><strong>Catat, Ubah &amp; Unggah Bukti di Tanggal Tertentu:</strong> Pilih tanggal pada pemilih tanggal di kartu <em>Daftar Siswa Tidak Hadir</em>, lalu catat siswa tidak hadir (dapat melampirkan <strong>Bukti Surat Izin</strong> saat memilih <strong>Izin</strong>) atau klik <strong>Ubah</strong> untuk mengganti keterangan disertai <strong>Alasan Perubahan</strong> dan <strong>Bukti Alasan Perubahan</strong> (JPG/PNG/WEBP/PDF maks. 2MB).</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-danger-subtle">3</span>
                        <div><strong>Monitoring Kelas Belum Lapor:</strong> Kartu <em>Status Pelaporan Absensi Kelas</em> menampilkan rekap status setiap kelas binaan pada tanggal terpilih: <strong>Sudah Lapor</strong> (ada ketidakhadiran / <strong>Nihil</strong>) atau <strong>Belum Lapor</strong> (ditandai badge merah agar mudah ditindaklanjuti).</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-danger-subtle">4</span>
                        <div><strong>Monitoring Siswa &amp; Notifikasi Web Push:</strong> Filter berdasarkan kelas binaan &amp; periode tanggal untuk melihat grafik perbandingan kelas, peringatan dini siswa, serta aktifkan <strong>Notifikasi Perangkat (Web Push)</strong> untuk menerima pemberitahuan otomatis.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin -->
        <div class="tab-pane fade" id="guide-admin" role="tabpanel">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock-fill text-warning me-2"></i>Panel Administrator</h5>
                    <a href="{{ url('admin/login') }}" class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-in-right"></i> Buka Admin</a>
                </div>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-warning-subtle">1</span>
                        <div><strong>Persetujuan Petugas:</strong> Buka tab <strong>Petugas</strong> untuk menyetujui, memblokir, atau mereset sandi petugas kelas.</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-warning-subtle">2</span>
                        <div><strong>Data Wali, BK &amp; Siswa:</strong> Tambah satuan atau unggah massal melalui file Excel/CSV (<code>.xlsx</code> / <code>.csv</code>) menggunakan template yang tersedia.</div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <span class="step-badge bg-warning-subtle">3</span>
                        <div><strong>Pengaturan Sekolah:</strong> Ubah nama aplikasi, nama sekolah, logo, serta password admin di tab <strong>Pengaturan</strong>.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PWA -->
        <div class="tab-pane fade" id="guide-pwa" role="tabpanel">
            <div class="card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-phone-fill text-primary me-2"></i>Pasang Aplikasi di HP (PWA)</h5>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border bg-white bg-opacity-50 h-100">
                            <h6 class="fw-bold mb-2"><i class="bi bi-android2 text-success me-1"></i> Android (Chrome)</h6>
                            <ol class="small text-muted mb-0 ps-3 d-flex flex-column gap-1">
                                <li>Buka aplikasi lewat Google Chrome.</li>
                                <li>Ketuk tombol <strong>Pasang</strong> pada banner di pojok bawah, atau buka menu <i class="bi bi-three-dots-vertical"></i> → <strong>Tambahkan ke layar utama</strong>.</li>
                            </ol>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 rounded-4 border bg-white bg-opacity-50 h-100">
                            <h6 class="fw-bold mb-2"><i class="bi bi-apple text-dark me-1"></i> iPhone / iPad (Safari)</h6>
                            <ol class="small text-muted mb-0 ps-3 d-flex flex-column gap-1">
                                <li>Buka aplikasi lewat Safari.</li>
                                <li>Ketuk ikon <i class="bi bi-box-arrow-up"></i> <strong>Bagikan</strong> → pilih <strong>Tambah ke Layar Utama</strong> (<em>Add to Home Screen</em>).</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
