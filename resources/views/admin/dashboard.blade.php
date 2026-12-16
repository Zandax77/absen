@extends('blank')
@section('isi')
<div class="container py-4">

  <!-- Top Header / Bar -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 mb-4 border-bottom dashboard-header">
    <div class="d-flex align-items-center gap-2 gap-sm-3">
      <img src="{{asset($school_logo ?? 'images/logo_smk6.png')}}" width="55" height="55" alt="Logo" class="rounded">
      <div>
        <h4 class="fw-bold mb-0 text-dark">{{ $school_name ?? 'SMKN 6 JEMBER' }} &bull; Dashboard Admin</h4>
        <small class="text-muted">
          Login sebagai: <span class="badge bg-primary-subtle text-primary fw-semibold"><i class="bi bi-shield-check me-1"></i>{{ session('admin_username') ?? 'Admin' }}</span>
        </small>
      </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a href="{{ url('rekapAbsen') }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-graph-up me-1"></i> Rekap Realtime
      </a>
      <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUbahPasswordAdmin">
        <i class="bi bi-key-fill me-1"></i> Ubah Password
      </button>
      <a href="{{ route('admin.logout') }}" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terdapat kesalahan pada isian form:</div>
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Statistik Ringkasan -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body p-3 d-flex align-items-center">
          <div class="bg-primary-subtle text-primary rounded-3 p-3 me-3 fs-3">
            <i class="bi bi-person-badge"></i>
          </div>
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Petugas Kelas</span>
            <h4 class="mb-0 fw-bold">{{ $totalPetugas }}</h4>
            <small class="text-warning fw-semibold">
              <i class="bi bi-clock-history"></i> {{ $petugasMenunggu }} menunggu persetujuan
            </small>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body p-3 d-flex align-items-center">
          <div class="bg-success-subtle text-success rounded-3 p-3 me-3 fs-3">
            <i class="bi bi-person-workspace"></i>
          </div>
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Wali Kelas</span>
            <h4 class="mb-0 fw-bold">{{ $totalWali }}</h4>
            <small class="text-muted">Akun guru terdaftar</small>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 h-100" style="cursor: pointer;" onclick="document.getElementById('siswa-tab').click()">
        <div class="card-body p-3 d-flex align-items-center">
          <div class="bg-info-subtle text-info rounded-3 p-3 me-3 fs-3">
            <i class="bi bi-people"></i>
          </div>
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Total Siswa</span>
            <h4 class="mb-0 fw-bold">{{ $totalSiswa }}</h4>
            <small class="text-primary fw-semibold"><i class="bi bi-arrow-right-circle me-1"></i>Kelola Siswa</small>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body p-3 d-flex align-items-center">
          <div class="bg-warning-subtle text-warning rounded-3 p-3 me-3 fs-3">
            <i class="bi bi-calendar-check"></i>
          </div>
          <div>
            <span class="text-muted small text-uppercase fw-semibold">Absensi Hari Ini</span>
            <h4 class="mb-0 fw-bold">{{ $totalAbsenHariIni }}</h4>
            <small class="text-muted">{{ date('d F Y') }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Nav Tabs (iOS Pill Segmented Bar, Ringkas & Tanpa Terpotong) -->
  <div class="mb-4 p-1 rounded-4 d-inline-flex flex-wrap gap-1 w-100" style="background: rgba(255,255,255,0.52); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,0.85);">
  <ul class="nav nav-pills flex-wrap gap-1 w-100" id="adminTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active fw-semibold btn-sm px-3 py-2 rounded-3" id="petugas-tab" data-bs-toggle="tab" data-bs-target="#tab-petugas" type="button" role="tab" title="Kelola Petugas Kelas">
        <i class="bi bi-person-check-fill"></i> <span>Petugas</span>
        @if($petugasMenunggu > 0)
          <span class="badge bg-danger rounded-pill ms-1">{{ $petugasMenunggu }}</span>
        @endif
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="wali-tab" data-bs-toggle="tab" data-bs-target="#tab-wali" type="button" role="tab" title="Data Wali Kelas">
        <i class="bi bi-person-lines-fill"></i> <span>Wali</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="bk-tab" data-bs-toggle="tab" data-bs-target="#tab-bk" type="button" role="tab" title="Data Guru BK">
        <i class="bi bi-heart-pulse-fill"></i> <span>BK</span>
        <span class="badge bg-secondary-subtle rounded-pill ms-1">{{ $totalBk }}</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#tab-siswa" type="button" role="tab" title="Kelola Data Siswa">
        <i class="bi bi-people-fill"></i> <span>Siswa</span>
        <span class="badge bg-info-subtle rounded-pill ms-1">{{ $totalSiswa }}</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="import-tab" data-bs-toggle="tab" data-bs-target="#tab-import" type="button" role="tab" title="Import Data Siswa">
        <i class="bi bi-file-earmark-excel-fill"></i> <span>Import</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="shortcut-tab" data-bs-toggle="tab" data-bs-target="#tab-shortcut" type="button" role="tab" title="Akses Modul Aplikasi">
        <i class="bi bi-grid-fill"></i> <span>Modul</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="settings-tab" data-bs-toggle="tab" data-bs-target="#tab-settings" type="button" role="tab" title="Pengaturan Sekolah">
        <i class="bi bi-gear-fill"></i> <span>Pengaturan</span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link fw-semibold btn-sm px-3 py-2 rounded-3" id="statistik-tab" data-bs-toggle="tab" data-bs-target="#tab-statistik" type="button" role="tab" title="Statistik Penggunaan Aplikasi">
        <i class="bi bi-bar-chart-line-fill"></i> <span>Statistik</span>
      </button>
    </li>
  </ul>
  </div>

  <!-- Tab Contents -->
  <div class="tab-content" id="adminTabsContent">

    <!-- Tab 1: Petugas Kelas -->
    <div class="tab-pane fade show active" id="tab-petugas" role="tabpanel">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-0 text-dark">Daftar Akun Petugas Absensi Siswa</h5>
            <small class="text-muted">Kelola pendaftaran, persetujuan, edit, dan reset password petugas langsung di dashboard</small>
          </div>
          <button type="button" class="btn btn-primary btn-sm fw-semibold shadow-sm"
            data-mode="create"
            data-role="petugas"
            data-url="{{ route('admin.petugas.store') }}"
            onclick="bukaModalPengguna(this)">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Petugas
          </button>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3" width="60">No</th>
                  <th>Nama Petugas</th>
                  <th>Kelas</th>
                  <th>Kode Pengguna</th>
                  <th class="text-center">Status</th>
                  <th class="text-center" width="320">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($petugas as $index => $item)
                  <tr>
                    <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                    <td class="fw-semibold text-dark">{{ $item->nama }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $item->kelas }}</span></td>
                    <td><code>{{ $item->kode }}</code></td>
                    <td class="text-center">
                      @if($item->status == 'disetujui')
                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill">
                          <i class="bi bi-check-circle me-1"></i> Disetujui
                        </span>
                      @else
                        <span class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill">
                          <i class="bi bi-hourglass-split me-1"></i> Menunggu
                        </span>
                      @endif
                    </td>
                    <td class="text-center">
                      <div class="d-flex flex-column flex-sm-row gap-1 justify-content-center btn-group btn-group-sm" role="group">
                        @if($item->status == 'menunggu')
                          <a href="{{ url('setujui/' . $item->kode) }}" class="btn btn-success" title="Setujui Akun">
                            <i class="bi bi-check-lg me-1"></i> Setujui
                          </a>
                        @else
                          <a href="{{ url('blokir/' . $item->kode) }}" class="btn btn-outline-warning" title="Tangguhkan / Blokir" onclick="return confirm('Tangguhkan akses akun ini?')">
                            <i class="bi bi-slash-circle me-1"></i> Blokir
                          </a>
                        @endif
                        <button type="button" class="btn btn-outline-success" title="Bagikan Kode & Sandi"
                          data-id="{{ $item->id }}"
                          data-role="Petugas Kelas"
                          data-portal="Portal Petugas Kelas"
                          data-login-url="{{ url('loginKelas') }}"
                          data-nama="{{ $item->nama }}"
                          data-kelas="{{ $item->kelas }}"
                          data-kode="{{ $item->kode }}"
                          data-generate-url="{{ route('admin.petugas.generateShare', $item->id) }}"
                          onclick="bukaModalBagikanAkun(this)">
                          <i class="bi bi-share-fill"></i> Bagikan
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Edit Akun Petugas"
                          data-mode="edit"
                          data-role="petugas"
                          data-url="{{ route('admin.petugas.update', $item->id) }}"
                          data-nama="{{ $item->nama }}"
                          data-kelas="{{ $item->kelas }}"
                          data-kode="{{ $item->kode }}"
                          data-status="{{ $item->status }}"
                          onclick="bukaModalPengguna(this)">
                          <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                        <button type="button" class="btn btn-outline-secondary" title="Reset Password Petugas"
                          data-url="{{ route('admin.petugas.resetPassword', $item->id) }}"
                          data-nama="{{ $item->nama }}"
                          data-role="Petugas Kelas"
                          data-kelas="{{ $item->kelas }}"
                          data-kode="{{ $item->kode }}"
                          onclick="bukaModalResetPassword(this)">
                          <i class="bi bi-key-fill me-1"></i> Reset
                        </button>
                        <a href="{{ url('hapus/' . $item->kode) }}" class="btn btn-outline-danger" title="Hapus Akun" onclick="return confirm('Hapus permanen akun petugas ini?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                      <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                      <div class="mb-3">Belum ada pendaftaran petugas kelas.</div>
                      <button type="button" class="btn btn-primary btn-sm fw-semibold"
                        data-mode="create"
                        data-role="petugas"
                        data-url="{{ route('admin.petugas.store') }}"
                        onclick="bukaModalPengguna(this)">
                        <i class="bi bi-person-plus-fill me-1"></i> Tambah Petugas Pertama
                      </button>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 2: Wali Kelas -->
    <div class="tab-pane fade" id="tab-wali" role="tabpanel">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-0 text-dark">Daftar Akun Wali Kelas</h5>
            <small class="text-muted">Kelola akun wali kelas (tambah, ubah, hapus, unggah massal, dan reset password) langsung di dashboard</small>
          </div>
          <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-success btn-sm fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUnggahWali">
              <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Data Wali
            </button>
            <button type="button" class="btn btn-primary btn-sm fw-semibold shadow-sm"
              data-mode="create"
              data-role="wali"
              data-url="{{ route('admin.wali.store') }}"
              onclick="bukaModalPengguna(this)">
              <i class="bi bi-person-plus-fill me-1"></i> Tambah Wali Kelas
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3" width="60">No</th>
                  <th>Nama Wali Kelas</th>
                  <th>Kelas Bimbingan</th>
                  <th>Kode Pengguna</th>
                  <th class="text-center" width="270">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($walis as $index => $w)
                  <tr>
                    <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                    <td class="fw-semibold text-dark">{{ $w->nama }}</td>
                    <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $w->kelas }}</span></td>
                    <td><code>{{ $w->kode }}</code></td>
                    <td class="text-center">
                      <div class="d-flex flex-column flex-sm-row gap-1 justify-content-center btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-success" title="Bagikan Kode & Sandi"
                          data-id="{{ $w->id }}"
                          data-role="Wali Kelas"
                          data-portal="Portal Wali Kelas"
                          data-login-url="{{ url('wali') }}"
                          data-nama="{{ $w->nama }}"
                          data-kelas="{{ $w->kelas }}"
                          data-kode="{{ $w->kode }}"
                          data-generate-url="{{ route('admin.wali.generateShare', $w->id) }}"
                          onclick="bukaModalBagikanAkun(this)">
                          <i class="bi bi-share-fill"></i> Bagikan
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Edit Akun Wali Kelas"
                          data-mode="edit"
                          data-role="wali"
                          data-url="{{ route('admin.wali.update', $w->id) }}"
                          data-nama="{{ $w->nama }}"
                          data-kelas="{{ $w->kelas }}"
                          data-kode="{{ $w->kode }}"
                          onclick="bukaModalPengguna(this)">
                          <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                        <button type="button" class="btn btn-outline-secondary" title="Reset Password Wali Kelas"
                          data-url="{{ route('admin.wali.resetPassword', $w->id) }}"
                          data-nama="{{ $w->nama }}"
                          data-role="Wali Kelas"
                          data-kelas="{{ $w->kelas }}"
                          data-kode="{{ $w->kode }}"
                          onclick="bukaModalResetPassword(this)">
                          <i class="bi bi-key-fill me-1"></i> Reset
                        </button>
                        <a href="{{ route('admin.wali.destroy', $w->id) }}" class="btn btn-outline-danger" title="Hapus Akun Wali Kelas" onclick="return confirm('Hapus permanen akun wali kelas \'{{ addslashes($w->nama) }}\'?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                      <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                      <div class="mb-3">Belum ada data wali kelas.</div>
                      <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button type="button" class="btn btn-primary btn-sm fw-semibold"
                          data-mode="create"
                          data-role="wali"
                          data-url="{{ route('admin.wali.store') }}"
                          onclick="bukaModalPengguna(this)">
                          <i class="bi bi-person-plus-fill me-1"></i> Tambah Wali Kelas
                        </button>
                        <button type="button" class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalUnggahWali">
                          <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Data Wali (Excel / CSV)
                        </button>
                      </div>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 2B: Data Guru BK -->
    <div class="tab-pane fade" id="tab-bk" role="tabpanel">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-0 text-dark">Daftar Akun Guru BK</h5>
            <small class="text-muted">Kelola akun guru BK (tambah, ubah kelas binaan, hapus, unggah massal, dan reset password)</small>
          </div>
          <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-success btn-sm fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUnggahBk">
              <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Data Guru BK
            </button>
            <button type="button" class="btn btn-primary btn-sm fw-semibold shadow-sm"
              data-mode="create"
              data-url="{{ route('admin.bk.store') }}"
              onclick="bukaModalBk(this)">
              <i class="bi bi-person-plus-fill me-1"></i> Tambah Guru BK
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3" width="60">No</th>
                  <th>Nama Guru BK</th>
                  <th>Kelas Binaan</th>
                  <th>Kode Pengguna</th>
                  <th class="text-center" width="270">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($bks as $index => $b)
                  <tr>
                    <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                    <td class="fw-semibold text-dark">{{ $b->nama }}</td>
                    <td>
                      @if(count($b->kelas_list) > 0)
                        <div class="d-flex flex-wrap gap-1">
                          @foreach($b->kelas_list as $klsItem)
                            <span class="badge" style="background-color: rgba(13, 202, 240, 0.22); color: #055160; border: 1px solid rgba(13, 202, 240, 0.45);">{{ $klsItem }}</span>
                          @endforeach
                        </div>
                      @else
                        <span class="badge" style="background-color: rgba(108, 117, 125, 0.18); color: #334155; border: 1px solid rgba(108, 117, 125, 0.35);">Semua Kelas</span>
                      @endif
                    </td>
                    <td><code>{{ $b->kode }}</code></td>
                    <td class="text-center">
                      <div class="d-flex flex-column flex-sm-row gap-1 justify-content-center btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-success" title="Bagikan Kode & Sandi"
                          data-id="{{ $b->id }}"
                          data-role="Guru BK"
                          data-portal="Portal Guru BK"
                          data-login-url="{{ url('bk') }}"
                          data-nama="{{ $b->nama }}"
                          data-kelas="{{ $b->kelas ?: 'Semua Kelas' }}"
                          data-kode="{{ $b->kode }}"
                          data-generate-url="{{ route('admin.bk.generateShare', $b->id) }}"
                          onclick="bukaModalBagikanAkun(this)">
                          <i class="bi bi-share-fill"></i> Bagikan
                        </button>
                        <button type="button" class="btn btn-outline-primary" title="Edit Akun Guru BK"
                          data-mode="edit"
                          data-url="{{ route('admin.bk.update', $b->id) }}"
                          data-nama="{{ $b->nama }}"
                          data-kelas="{{ $b->kelas }}"
                          data-kode="{{ $b->kode }}"
                          onclick="bukaModalBk(this)">
                          <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                        <button type="button" class="btn btn-outline-secondary" title="Reset Password Guru BK"
                          data-url="{{ route('admin.bk.resetPassword', $b->id) }}"
                          data-nama="{{ $b->nama }}"
                          data-role="Guru BK"
                          data-kelas="{{ $b->kelas ?: 'Semua Kelas' }}"
                          data-kode="{{ $b->kode }}"
                          onclick="bukaModalResetPassword(this)">
                          <i class="bi bi-key-fill me-1"></i> Reset
                        </button>
                        <a href="{{ route('admin.bk.destroy', $b->id) }}" class="btn btn-outline-danger" title="Hapus Akun Guru BK" onclick="return confirm('Hapus permanen akun guru BK \'{{ addslashes($b->nama) }}\'?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                      <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                      <div class="mb-3">Belum ada data guru BK.</div>
                      <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button type="button" class="btn btn-primary btn-sm fw-semibold"
                          data-mode="create"
                          data-url="{{ route('admin.bk.store') }}"
                          onclick="bukaModalBk(this)">
                          <i class="bi bi-person-plus-fill me-1"></i> Tambah Guru BK
                        </button>
                        <button type="button" class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalUnggahBk">
                          <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Data Guru BK (Excel / CSV)
                        </button>
                      </div>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 3: Kelola Data Siswa (CRUD) -->
    <div class="tab-pane fade" id="tab-siswa" role="tabpanel">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-people-fill text-info me-2"></i>Kelola Data Master Siswa</h5>
            <small class="text-muted">Tambah siswa baru, ubah rincian siswa, hapus data, serta filter per kelas</small>
          </div>
          <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-primary btn-sm fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
              <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa Baru
            </button>
            <button type="button" class="btn btn-outline-success btn-sm fw-semibold" onclick="document.getElementById('import-tab').click()">
              <i class="bi bi-file-earmark-excel me-1"></i> Import Berkas
            </button>
            @if($totalSiswa > 0)
              <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapusMassalSiswa" title="Pilihan Reset Siswa">
                <i class="bi bi-trash3 me-1"></i> Reset Data
              </button>
            @endif
          </div>
        </div>

        <!-- Filter & Bar Pencarian Siswa -->
        <div class="card-body p-3 p-sm-4 border-bottom bg-light bg-opacity-50">
          <form action="{{ url('admin') }}" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="siswa">
            <div class="col-12 col-md-5">
              <div class="input-group">
                <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="q" class="form-control border-start-0" placeholder="Cari nama atau NIS siswa..." value="{{ request('q') }}">
              </div>
            </div>
            <div class="col-12 col-sm-6 col-md-4">
              <select name="kelas" class="form-select">
                <option value="">-- Semua Kelas ({{ $daftarKelas->count() }} kelas) --</option>
                @foreach($daftarKelas as $kls)
                  <option value="{{ $kls }}" {{ request('kelas') == $kls ? 'selected' : '' }}>{{ $kls }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 d-flex gap-2">
              <button type="submit" class="btn btn-primary w-100 fw-semibold">
                <i class="bi bi-funnel me-1"></i> Filter
              </button>
              @if(request('q') || request('kelas'))
                <a href="{{ url('admin') }}?tab=siswa" class="btn btn-outline-secondary" title="Hapus Filter">
                  <i class="bi bi-x-circle"></i>
                </a>
              @endif
            </div>
          </form>
        </div>

        <!-- Tabel Siswa -->
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3" width="60">No</th>
                  <th width="140">NIS</th>
                  <th>Nama Lengkap Siswa</th>
                  <th width="140">Jenis Kelamin</th>
                  <th width="160">Kelas</th>
                  <th class="text-center" width="170">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($siswas as $index => $item)
                  <tr>
                    <td class="ps-3 text-muted">{{ $siswas->firstItem() + $index }}</td>
                    <td>
                      <span class="font-monospace fw-semibold px-2 py-1 bg-light rounded border text-secondary">{{ $item->nis }}</span>
                    </td>
                    <td>
                      <span class="fw-bold text-dark">{{ $item->nama }}</span>
                    </td>
                    <td>
                      @if(strtoupper($item->jk) == 'L')
                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 rounded-pill">
                          <i class="bi bi-gender-male me-1"></i>Laki-laki
                        </span>
                      @elseif(strtoupper($item->jk) == 'P')
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">
                          <i class="bi bi-gender-female me-1"></i>Perempuan
                        </span>
                      @else
                        <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 rounded-pill">{{ $item->jk }}</span>
                      @endif
                    </td>
                    <td>
                      <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">{{ $item->kelas }}</span>
                    </td>
                    <td class="text-center">
                      <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary" title="Ubah Data Siswa"
                          data-id="{{ $item->id }}"
                          data-nis="{{ $item->nis }}"
                          data-nama="{{ $item->nama }}"
                          data-jk="{{ strtoupper($item->jk) }}"
                          data-kelas="{{ $item->kelas }}"
                          onclick="bukaModalEdit(this)">
                          <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                        <a href="{{ route('admin.siswa.destroy', $item->id) }}" class="btn btn-outline-danger" title="Hapus Siswa" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa \'{{ addslashes($item->nama) }}\' (NIS: {{ $item->nis }})?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                      <div class="py-3">
                        <i class="bi bi-people fs-1 d-block mb-2 text-secondary opacity-50"></i>
                        @if(request('q') || request('kelas'))
                          <h6 class="fw-bold text-dark">Data Siswa Tidak Ditemukan</h6>
                          <p class="small mb-3">Tidak ada data siswa yang cocok dengan kriteria filter yang Anda pilih.</p>
                          <a href="{{ url('admin') }}?tab=siswa" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Seluruh Siswa
                          </a>
                        @else
                          <h6 class="fw-bold text-dark">Belum Ada Data Siswa</h6>
                          <p class="small mb-3">Mulai tambahkan data siswa secara manual atau unggah berkas Excel / CSV.</p>
                          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa Pertama
                          </button>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Pagination & Info Bawah -->
          @if($siswas->total() > 0)
            <div class="card-footer bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 border-top">
              <div class="small text-muted">
                Menampilkan <strong>{{ $siswas->firstItem() ?? 0 }}</strong> - <strong>{{ $siswas->lastItem() ?? 0 }}</strong> dari <strong>{{ $siswas->total() }}</strong> total siswa
                @if(request('kelas'))
                  (Filter Kelas: <span class="badge bg-light text-dark border">{{ request('kelas') }}</span>)
                @endif
              </div>
              <div class="pagination-wrapper">
                {{ $siswas->links() }}
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
    <div class="tab-pane fade" id="tab-import" role="tabpanel">
      <div class="row g-4">
        <!-- Import Siswa -->
        <div class="col-12 col-lg-8 mx-auto">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
              <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-excel text-success me-2"></i>Import Data Siswa</h5>
              <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.template.siswa.xlsx') }}" class="btn btn-success fw-semibold" title="Format Excel">
                  <i class="bi bi-file-earmark-spreadsheet me-1"></i> Template Excel (.xlsx)
                </a>
                <a href="{{ route('admin.template.siswa') }}" class="btn btn-outline-secondary" title="Format CSV">
                  .CSV
                </a>
              </div>
            </div>
            <div class="card-body p-4">
              <p class="text-muted small">
                Unggah file Excel (<strong>.xlsx</strong>) atau CSV berisi data siswa. Header kolom: <code>nis, nama, kelas, jk</code>.
              </p>
              <form action="{{ route('admin.siswa.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Pilih Berkas (Excel / CSV)</label>
                  <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
                </div>
                <div class="p-3 bg-light rounded small mb-3">
                  <span class="fw-bold d-block mb-1">Contoh data siswa:</span>
                  <code>nis,nama,kelas,jk<br>1001,Ahmad Fajar Pratama,X RPL 1,L<br>1002,Annisa Rahmawati,X RPL 1,P</code>
                </div>
                <button type="submit" class="btn btn-success w-100 fw-semibold">
                  <i class="bi bi-cloud-arrow-up me-1"></i> Unggah & Simpan Data Siswa
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 4: Modul Pintasan -->
    <div class="tab-pane fade" id="tab-shortcut" role="tabpanel">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0 text-dark">Pintasan Modul Aplikasi Presensi</h5>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-3">
              <a href="{{ url('rekapAbsen') }}" target="_blank" class="card text-decoration-none border h-100 p-3 shadow-none hover-shadow">
                <div class="fs-2 text-primary mb-2"><i class="bi bi-graph-up-arrow"></i></div>
                <h6 class="fw-bold text-dark mb-1">Rekap Absensi Realtime</h6>
                <small class="text-muted">Grafik tren, statistik ketidakhadiran, dan perbandingan kelas.</small>
              </a>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <a href="{{ url('rekapAbsen/histori') }}" target="_blank" class="card text-decoration-none border h-100 p-3 shadow-none hover-shadow">
                <div class="fs-2 text-warning mb-2"><i class="bi bi-clock-history"></i></div>
                <h6 class="fw-bold text-dark mb-1">Riwayat & Cetak Rekap</h6>
                <small class="text-muted">Cari histori absensi siswa per periode & cetak lembar rekap.</small>
              </a>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <a href="{{ url('loginKelas') }}" target="_blank" class="card text-decoration-none border h-100 p-3 shadow-none hover-shadow">
                <div class="fs-2 text-success mb-2"><i class="bi bi-clipboard2-check"></i></div>
                <h6 class="fw-bold text-dark mb-1">Portal Absensi Siswa</h6>
                <small class="text-muted">Halaman login untuk petugas pencatat absensi harian kelas.</small>
              </a>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <a href="{{ url('wali') }}" target="_blank" class="card text-decoration-none border h-100 p-3 shadow-none hover-shadow">
                <div class="fs-2 text-info mb-2"><i class="bi bi-person-workspace"></i></div>
                <h6 class="fw-bold text-dark mb-1">Portal Wali Kelas</h6>
                <small class="text-muted">Halaman pemantauan dan input absensi khusus bimbingan wali kelas.</small>
              </a>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
              <a href="{{ url('bk') }}" target="_blank" class="card text-decoration-none border h-100 p-3 shadow-none hover-shadow">
                <div class="fs-2 text-danger mb-2"><i class="bi bi-heart-pulse-fill"></i></div>
                <h6 class="fw-bold text-dark mb-1">Portal Guru BK</h6>
                <small class="text-muted">Catat, ubah, dan monitoring absensi siswa lintas kelas binaan.</small>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 6: Statistik Penggunaan Aplikasi -->
    <div class="tab-pane fade" id="tab-statistik" role="tabpanel">
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
          <div class="card p-3 h-100 text-center">
            <div class="text-primary fs-3 mb-1"><i class="bi bi-database-check"></i></div>
            <div class="small text-muted fw-semibold">Total Catatan</div>
            <div class="fs-4 fw-bold">{{ $totalAbsenAll }}</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card p-3 h-100 text-center">
            <div class="text-info fs-3 mb-1"><i class="bi bi-calendar-month"></i></div>
            <div class="small text-muted fw-semibold">Bulan Ini</div>
            <div class="fs-4 fw-bold">{{ $totalAbsenBulanIni }}</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card p-3 h-100 text-center">
            <div class="text-warning fs-3 mb-1"><i class="bi bi-calendar-week"></i></div>
            <div class="small text-muted fw-semibold">7 Hari Terakhir</div>
            <div class="fs-4 fw-bold">{{ $totalAbsen7Hari }}</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="card p-3 h-100 text-center">
            <div class="text-success fs-3 mb-1"><i class="bi bi-building-check"></i></div>
            <div class="small text-muted fw-semibold">Kelas Aktif Hari Ini</div>
            <div class="fs-4 fw-bold">{{ $kelasAktifHariIni }} <span class="fs-6 text-muted fw-normal">/ {{ $daftarKelas->count() }}</span></div>
          </div>
        </div>
      </div>

      <div class="mb-4">
        @include('partials.class-report-status', [
            'statusPelaporanKelas' => $statusPelaporanKelas,
            'tanggalLabel' => date('d/m/Y'),
        ])
      </div>

      <div class="row g-3 mb-4">
        <div class="col-12 col-lg-8">
          <div class="card p-3 p-sm-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up text-primary me-2"></i>Aktivitas Pencatatan (14 Hari Terakhir)</h6>
            <div style="min-height: 240px; position: relative;">
              <canvas id="chartAdminAktivitas"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-lg-4">
          <div class="card p-3 p-sm-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-info me-2"></i>Distribusi Keterangan</h6>
            <div style="min-height: 240px; position: relative;">
              <canvas id="chartAdminDistribusi"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <h6 class="fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Pengguna Paling Aktif Mencatat</h6>
          <span class="badge bg-primary-subtle">Total Akun: {{ $totalPetugas + $totalWali + $totalBk }}</span>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-3" width="60">No</th>
                  <th>Nama Operator / Guru</th>
                  <th class="text-center">Hari Ini</th>
                  <th class="text-center">Total Input</th>
                  <th>Terakhir Aktif</th>
                </tr>
              </thead>
              <tbody>
                @forelse($topOperator as $idx => $op)
                  <tr>
                    <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                    <td class="fw-semibold">{{ $op->opr }}</td>
                    <td class="text-center"><span class="badge bg-info-subtle">{{ $op->input_hari_ini }}</span></td>
                    <td class="text-center fw-bold">{{ $op->total_input }}</td>
                    <td class="small text-muted">{{ $op->terakhir_aktif ? date('d/m/Y H:i', strtotime($op->terakhir_aktif)) : '-' }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada aktivitas pencatatan.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 5: Pengaturan Sekolah -->
    <div class="tab-pane fade" id="tab-settings" role="tabpanel">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-gear-fill text-primary me-2"></i>Pengaturan Nama & Logo Sekolah</h5>
        </div>
        <div class="card-body p-4">
          <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
              <div class="col-12 col-md-4 text-center">
                <label class="form-label fw-bold d-block mb-3">Logo Sekolah Saat Ini</label>
                <div class="p-3 border rounded-3 bg-light d-inline-block shadow-sm mb-3">
                  <img src="{{ asset($currentSchoolLogo ?? 'images/logo_smk6.png') }}" id="logoPreview" width="140" height="140" class="img-fluid rounded" alt="Logo Sekolah" style="object-fit: contain; max-height: 140px;">
                </div>
                <div class="text-muted small">Format: PNG, JPG, JPEG, SVG, WEBP (Maks. 2MB)</div>
              </div>

              <div class="col-12 col-md-8">
                <div class="mb-3">
                  <label for="school_name" class="form-label fw-semibold">Nama Sekolah <span class="text-danger">*</span></label>
                  <input type="text" name="school_name" id="school_name" class="form-control form-control-lg" value="{{ $currentSchoolName ?? 'SMKN 6 JEMBER' }}" required placeholder="Contoh: SMKN 6 JEMBER">
                  <div class="form-text">Nama sekolah ini akan tampil di seluruh halaman login, registrasi, laporan, dan header dashboard.</div>
                </div>

                <div class="mb-3">
                  <label for="app_title" class="form-label fw-semibold">Judul / Tagline Aplikasi</label>
                  <input type="text" name="app_title" id="app_title" class="form-control" value="{{ $currentAppTitle ?? 'Aplikasi Pencatat Kehadiran Siswa Kelas' }}" placeholder="Contoh: Aplikasi Pencatat Kehadiran Siswa Kelas">
                  <div class="form-text">Tampil sebagai sub-judul atau nama aplikasi di area login dan footer.</div>
                </div>

                <div class="mb-4">
                  <label for="logoInput" class="form-label fw-semibold">Unggah File Logo Baru</label>
                  <input type="file" name="logo" id="logoInput" class="form-control" accept="image/*" onchange="previewImage(event)">
                  <div class="form-text">Biarkan kosong jika tidak ingin mengubah logo saat ini. Disarankan gambar berlatar transparan (PNG).</div>
                </div>

                <button type="submit" class="btn btn-primary fw-semibold px-4 py-2 shadow-sm">
                  <i class="bi bi-save me-1"></i> Simpan Pengaturan Sekolah
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Keamanan Akun Admin -->
      <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-shield-lock-fill text-danger me-2"></i>Keamanan Akun Administrator</h5>
          <span class="badge bg-primary-subtle text-primary">Akun: {{ session('admin_username') ?? 'admin' }}</span>
        </div>
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div>
            <h6 class="fw-bold text-dark mb-1">Ubah Password Admin</h6>
            <p class="text-muted small mb-0">Perbarui kata sandi akun administrator secara berkala untuk menjaga keamanan data aplikasi.</p>
          </div>
          <button type="button" class="btn btn-outline-danger fw-semibold text-nowrap" data-bs-toggle="modal" data-bs-target="#modalUbahPasswordAdmin">
            <i class="bi bi-key-fill me-1"></i> Ubah Password Admin
          </button>
        </div>
      </div>
    </div>

  </div>

</div>

<!-- Modal Tambah Siswa (Create) -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-labelledby="modalTambahSiswaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form action="{{ route('admin.siswa.store') }}" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold text-dark" id="modalTambahSiswaLabel">
            <i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Data Siswa Baru
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label for="tambah_nis" class="form-label fw-semibold small">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
            <input type="text" name="nis" id="tambah_nis" class="form-control" required placeholder="Contoh: 1001" autofocus>
            <div class="form-text">NIS harus unik dan belum digunakan siswa lain.</div>
          </div>
          <div class="mb-3">
            <label for="tambah_nama" class="form-label fw-semibold small">Nama Lengkap Siswa <span class="text-danger">*</span></label>
            <input type="text" name="nama" id="tambah_nama" class="form-control" required placeholder="Contoh: Muhammad Rizky Pratama">
          </div>
          <div class="mb-3">
            <label for="tambah_kelas" class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
            <input type="text" name="kelas" id="tambah_kelas" list="listKelasDatalist" class="form-control" required placeholder="Contoh: X RPL 1" autocomplete="off">
            <div class="form-text">Pilih salah satu kelas dari daftar atau ketik nama kelas baru.</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small d-block">Jenis Kelamin <span class="text-danger">*</span></label>
            <div class="d-flex gap-4 pt-1">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="jk" id="tambah_jk_l" value="L" required checked>
                <label class="form-check-label" for="tambah_jk_l">
                  <i class="bi bi-gender-male text-info me-1"></i> Laki-laki (L)
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="jk" id="tambah_jk_p" value="P" required>
                <label class="form-check-label" for="tambah_jk_p">
                  <i class="bi bi-gender-female text-danger me-1"></i> Perempuan (P)
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-semibold">
            <i class="bi bi-check-lg me-1"></i> Simpan Data Siswa
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Siswa (Update) -->
<div class="modal fade" id="modalEditSiswa" tabindex="-1" aria-labelledby="modalEditSiswaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form id="formEditSiswa" action="" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold text-dark" id="modalEditSiswaLabel">
            <i class="bi bi-pencil-square text-primary me-2"></i>Ubah Data Siswa
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label for="edit_nis" class="form-label fw-semibold small">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
            <input type="text" name="nis" id="edit_nis" class="form-control" required placeholder="Contoh: 1001">
          </div>
          <div class="mb-3">
            <label for="edit_nama" class="form-label fw-semibold small">Nama Lengkap Siswa <span class="text-danger">*</span></label>
            <input type="text" name="nama" id="edit_nama" class="form-control" required placeholder="Contoh: Muhammad Rizky Pratama">
          </div>
          <div class="mb-3">
            <label for="edit_kelas" class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
            <input type="text" name="kelas" id="edit_kelas" list="listKelasDatalist" class="form-control" required placeholder="Contoh: X RPL 1" autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small d-block">Jenis Kelamin <span class="text-danger">*</span></label>
            <div class="d-flex gap-4 pt-1">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="jk" id="edit_jk_l" value="L" required>
                <label class="form-check-label" for="edit_jk_l">
                  <i class="bi bi-gender-male text-info me-1"></i> Laki-laki (L)
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="jk" id="edit_jk_p" value="P" required>
                <label class="form-check-label" for="edit_jk_p">
                  <i class="bi bi-gender-female text-danger me-1"></i> Perempuan (P)
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-semibold">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Reset / Hapus Massal Data Siswa -->
<div class="modal fade" id="modalHapusMassalSiswa" tabindex="-1" aria-labelledby="modalHapusMassalSiswaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form action="{{ route('admin.siswa.destroyAll') }}" method="POST">
        @csrf
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title fw-bold" id="modalHapusMassalSiswaLabel">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Reset / Hapus Data Siswa
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <p class="text-danger fw-semibold mb-2">Peringatan: Tindakan ini akan menghapus data secara permanen!</p>
          <p class="small text-muted mb-3">Pilih target penghapusan apakah menghapus seluruh siswa atau hanya siswa pada kelas tertentu:</p>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Target Siswa yang Dihapus:</label>
            <select name="kelas" class="form-select">
              <option value="">-- Kosongkan Seluruh Database Siswa (Semua Kelas) --</option>
              @foreach($daftarKelas as $kls)
                <option value="{{ $kls }}">Hanya Siswa Kelas {{ $kls }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger btn-sm fw-semibold" onclick="return confirm('Apakah Anda yakin ingin melanjutkan proses penghapusan data siswa ini?')">
            <i class="bi bi-trash-fill me-1"></i> Ya, Lanjutkan Hapus
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Ubah Password Admin -->
<div class="modal fade" id="modalUbahPasswordAdmin" tabindex="-1" aria-labelledby="modalUbahPasswordAdminLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form action="{{ route('admin.password.update') }}" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold text-dark" id="modalUbahPasswordAdminLabel">
            <i class="bi bi-shield-lock-fill text-danger me-2"></i>Ubah Password Admin
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="alert alert-light border small d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-person-badge text-primary fs-5"></i>
            <div>
              Username Admin: <strong>{{ session('admin_username') ?? 'admin' }}</strong>
            </div>
          </div>
          <div class="mb-3">
            <label for="admin_current_password" class="form-label fw-semibold small">Password Saat Ini <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" name="current_password" id="admin_current_password" class="form-control" required placeholder="Masukkan password saat ini">
              <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('admin_current_password', this)" title="Lihat/Sembunyikan">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
          <div class="mb-3">
            <label for="admin_new_password" class="form-label fw-semibold small">Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" name="new_password" id="admin_new_password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
              <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('admin_new_password', this)" title="Lihat/Sembunyikan">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
          <div class="mb-2">
            <label for="admin_new_password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" name="new_password_confirmation" id="admin_new_password_confirmation" class="form-control" required minlength="6" placeholder="Ulangi password baru">
              <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('admin_new_password_confirmation', this)" title="Lihat/Sembunyikan">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger btn-sm fw-semibold">
            <i class="bi bi-check-lg me-1"></i> Simpan Password Baru
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Reset Password Pengguna (Petugas / Wali) -->
<div class="modal fade" id="modalResetPasswordPengguna" tabindex="-1" aria-labelledby="modalResetPasswordPenggunaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form id="formResetPasswordPengguna" action="" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold text-dark" id="modalResetPasswordPenggunaLabel">
            <i class="bi bi-key-fill text-warning me-2"></i>Reset Password Pengguna
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="p-3 bg-light rounded border mb-3 small">
            <div class="mb-1"><span class="text-muted">Peran:</span> <span id="reset_user_role" class="badge bg-primary-subtle text-primary"></span></div>
            <div class="mb-1"><span class="text-muted">Nama:</span> <strong id="reset_user_nama" class="text-dark"></strong></div>
            <div class="mb-1"><span class="text-muted">Kelas:</span> <strong id="reset_user_kelas" class="text-dark"></strong></div>
            <div><span class="text-muted">Kode Pengguna:</span> <code id="reset_user_kode"></code></div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-2">
            <label for="reset_new_password" class="form-label fw-semibold small mb-0">Password Baru <span class="text-danger">*</span></label>
            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.75rem;" onclick="isiPasswordDefaultReset()">
              <i class="bi bi-magic me-1"></i> Isi Default: 123456
            </button>
          </div>
          <div class="input-group mb-3">
            <input type="password" name="new_password" id="reset_new_password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
            <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('reset_new_password', this)" title="Lihat/Sembunyikan">
              <i class="bi bi-eye"></i>
            </button>
          </div>

          <div class="mb-2">
            <label for="reset_new_password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" name="new_password_confirmation" id="reset_new_password_confirmation" class="form-control" required minlength="6" placeholder="Ulangi password baru">
              <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('reset_new_password_confirmation', this)" title="Lihat/Sembunyikan">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning btn-sm fw-semibold">
            <i class="bi bi-key-fill me-1"></i> Reset Password
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Unggah Data Wali Kelas (Excel / CSV) -->
<div class="modal fade" id="modalUnggahWali" tabindex="-1" aria-labelledby="modalUnggahWaliLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form action="{{ route('admin.wali.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold text-dark" id="modalUnggahWaliLabel">
            <i class="bi bi-file-earmark-excel-fill text-success me-2"></i>Unggah Data Wali Kelas
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <span class="small text-muted">Unduh format template terlebih dahulu:</span>
            <div class="btn-group btn-group-sm">
              <a href="{{ route('admin.template.wali.xlsx') }}" class="btn btn-outline-success fw-semibold">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Template .XLSX
              </a>
              <a href="{{ route('admin.template.wali') }}" class="btn btn-outline-secondary">
                .CSV
              </a>
            </div>
          </div>

          <div class="mb-3">
            <label for="unggah_wali_file" class="form-label fw-semibold small">Pilih Berkas Excel / CSV <span class="text-danger">*</span></label>
            <input type="file" name="file" id="unggah_wali_file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
            <div class="form-text">Mendukung format <code>.xlsx</code>, <code>.xls</code>, dan <code>.csv</code> (pemisah koma atau titik koma).</div>
          </div>

          <div class="p-3 bg-light rounded border small">
            <span class="fw-bold d-block mb-1">Format Kolom Wajib:</span>
            <code>kode, nama, kelas, sandi</code>
            <div class="mt-2 text-muted">
              Contoh: <code>WALI_XRPL1, Budi Santoso S.Pd., X RPL 1, guru123</code><br>
              Jika <code>kode</code> sudah terdaftar, data nama &amp; kelas diperbarui (kolom <code>sandi</code> boleh kosong untuk mempertahankan sandi lama).
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm fw-semibold">
            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah &amp; Simpan Data Wali
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Unggah Data Guru BK (Excel / CSV) -->
<div class="modal fade" id="modalUnggahBk" tabindex="-1" aria-labelledby="modalUnggahBkLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <form action="{{ route('admin.bk.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold" id="modalUnggahBkLabel">
            <i class="bi bi-file-earmark-excel-fill text-success me-2"></i>Unggah Data Guru BK
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <span class="small text-muted">Unduh format template terlebih dahulu:</span>
            <a href="{{ route('admin.template.bk') }}" class="btn btn-outline-success btn-sm fw-semibold">
              <i class="bi bi-file-earmark-spreadsheet me-1"></i> Template .CSV
            </a>
          </div>

          <div class="mb-3">
            <label for="unggah_bk_file" class="form-label fw-semibold small">Pilih Berkas Excel / CSV <span class="text-danger">*</span></label>
            <input type="file" name="file" id="unggah_bk_file" class="form-control" accept=".xlsx,.xls,.csv,.txt" required>
            <div class="form-text">Mendukung format <code>.xlsx</code>, <code>.xls</code>, dan <code>.csv</code>.</div>
          </div>

          <div class="p-3 bg-light rounded border small">
            <span class="fw-bold d-block mb-1">Format Kolom:</span>
            <code>kode, nama, kelas, sandi</code>
            <div class="mt-2 text-muted">
              Contoh: <code>BK_01, Dra. Siti Aminah, "XIRPL 1, XIRPL 2", bk12345</code><br>
              Pisahkan beberapa kelas dengan koma (<code>,</code>) atau titik koma (<code>;</code>). Kosongkan <code>kelas</code> jika membina semua kelas.
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm fw-semibold">
            <i class="bi bi-cloud-arrow-up me-1"></i> Unggah &amp; Simpan Guru BK
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah / Edit Akun Guru BK -->
<div class="modal fade" id="modalKelolaBk" tabindex="-1" aria-labelledby="modalKelolaBkLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <form id="formKelolaBk" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold" id="modalKelolaBkLabel">
            <i class="bi bi-heart-pulse-fill text-primary me-2"></i><span id="bk_modal_title">Tambah Guru BK</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label for="bk_nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" id="bk_nama" class="form-control" placeholder="Contoh: Dra. Siti Aminah" required>
          </div>
          <div class="mb-3">
            <label for="bk_kode" class="form-label fw-semibold small">Kode Pengguna <span class="text-danger">*</span></label>
            <input type="text" name="kode" id="bk_kode" class="form-control" placeholder="Contoh: BK_01" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Kelas Binaan (bisa pilih lebih dari satu)</label>
            <div class="border rounded p-2 bg-light" style="max-height: 170px; overflow-y: auto;">
              @forelse($daftarKelas as $kls)
                <div class="form-check">
                  <input class="form-check-input bk-kelas-checkbox" type="checkbox" name="kelas_list[]" value="{{ $kls }}" id="bk_kls_{{ $loop->index }}">
                  <label class="form-check-label small" for="bk_kls_{{ $loop->index }}">{{ $kls }}</label>
                </div>
              @empty
                <small class="text-muted">Belum ada data kelas.</small>
              @endforelse
            </div>
            <div class="form-text">Kosongkan semua centang jika Guru BK memantau seluruh kelas.</div>
          </div>
          <div class="mb-1" id="bk_sandi_wrapper">
            <label for="bk_sandi" class="form-label fw-semibold small">Kata Sandi <span class="text-danger">*</span></label>
            <input type="password" name="sandi" id="bk_sandi" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-semibold">
            <i class="bi bi-check-lg me-1"></i> <span id="bk_submit_label">Simpan Akun</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Bagikan Kode & Sandi Akun Pengguna -->
<div class="modal fade" id="modalBagikanAkun" tabindex="-1" aria-labelledby="modalBagikanAkunLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold" id="modalBagikanAkunLabel">
          <i class="bi bi-share-fill text-success me-2"></i>Bagikan Akun <span id="share_akun_role">Pengguna</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="p-3 rounded-3 bg-light border mb-3 small">
          <div class="fw-bold text-dark" id="share_akun_nama">-</div>
          <div class="text-muted">Kelas: <span id="share_akun_kelas" class="fw-semibold">-</span> &bull; Kode: <code id="share_akun_kode">-</code></div>
        </div>

        <div class="mb-3">
          <label for="share_akun_sandi" class="form-label fw-semibold small">Kata Sandi untuk Dibagikan</label>
          <div class="input-group">
            <input type="text" id="share_akun_sandi" class="form-control" placeholder="Ketik sandi atau klik Buat Sandi Baru">
            <button type="button" id="btnGenerateSandiAkun" class="btn btn-outline-primary">
              <i class="bi bi-arrow-repeat"></i> Buat Sandi Baru
            </button>
          </div>
          <div class="form-text">Sandi lama terenkripsi; klik <strong>Buat Sandi Baru</strong> untuk mereset dan langsung menyiapkan pesan.</div>
        </div>

        <div class="mb-2">
          <label for="share_akun_pesan" class="form-label fw-semibold small">Pesan Siap Kirim</label>
          <textarea id="share_akun_pesan" class="form-control small" rows="6" readonly></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light flex-nowrap gap-2">
        <button type="button" id="btnSalinPesanAkun" class="btn btn-light flex-fill">
          <i class="bi bi-clipboard-check"></i> Salin Pesan
        </button>
        <a id="btnWaAkun" href="#" target="_blank" class="btn btn-success flex-fill">
          <i class="bi bi-whatsapp"></i> Kirim WhatsApp
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah / Edit Akun Pengguna (Petugas Kelas / Wali Kelas) -->
<div class="modal fade" id="modalKelolaPengguna" tabindex="-1" aria-labelledby="modalKelolaPenggunaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow border-0">
      <form id="formKelolaPengguna" action="" method="POST">
        @csrf
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold text-dark" id="modalKelolaPenggunaLabel">
            <i class="bi bi-person-gear text-primary me-2"></i><span id="pengguna_modal_title">Kelola Akun</span>
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label for="pengguna_nama" class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" id="pengguna_nama" class="form-control" required placeholder="Contoh: Budi Santoso, S.Pd.">
          </div>
          <div class="mb-3">
            <label for="pengguna_kelas" class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
            <input type="text" name="kelas" id="pengguna_kelas" list="listKelasDatalist" class="form-control" required placeholder="Contoh: XRPL 1" autocomplete="off">
          </div>
          <div class="mb-3">
            <label for="pengguna_kode" class="form-label fw-semibold small">Kode Pengguna <span class="text-danger">*</span></label>
            <input type="text" name="kode" id="pengguna_kode" class="form-control" required placeholder="Contoh: ptg_xrpl1 / wali_xrpl1">
            <div class="form-text">Digunakan untuk login ke portal terkait dan harus unik.</div>
          </div>
          <div class="mb-3" id="pengguna_sandi_wrapper">
            <label for="pengguna_sandi" class="form-label fw-semibold small">Kata Sandi Awal <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" name="sandi" id="pengguna_sandi" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
              <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('pengguna_sandi', this)" title="Lihat/Sembunyikan">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>
          <div class="mb-2" id="pengguna_status_wrapper">
            <label for="pengguna_status" class="form-label fw-semibold small">Status Persetujuan <span class="text-danger">*</span></label>
            <select name="status" id="pengguna_status" class="form-select">
              <option value="disetujui">Disetujui (Aktif)</option>
              <option value="menunggu">Menunggu Persetujuan</option>
            </select>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm fw-semibold">
            <i class="bi bi-save me-1"></i> <span id="pengguna_submit_label">Simpan</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Datalist Kelas untuk Input Cepat & Konsisten -->
<datalist id="listKelasDatalist">
  @foreach($daftarKelas as $kls)
    <option value="{{ $kls }}">
  @endforeach
</datalist>

<script>
function previewImage(event) {
  const file = event.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('logoPreview').src = e.target.result;
    }
    reader.readAsDataURL(file);
  }
}

function bukaModalEdit(el) {
  const id = el.getAttribute('data-id');
  const nis = el.getAttribute('data-nis');
  const nama = el.getAttribute('data-nama');
  const kelas = el.getAttribute('data-kelas');
  const jk = el.getAttribute('data-jk');

  const form = document.getElementById('formEditSiswa');
  form.action = "{{ url('admin/siswa') }}/" + id + "/update";

  document.getElementById('edit_nis').value = nis;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_kelas').value = kelas;

  if (jk === 'P') {
    document.getElementById('edit_jk_p').checked = true;
  } else {
    document.getElementById('edit_jk_l').checked = true;
  }

  const modal = new bootstrap.Modal(document.getElementById('modalEditSiswa'));
  modal.show();
}

function togglePasswordVisibility(inputId, btn) {
  const input = document.getElementById(inputId);
  const icon = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bi-eye');
    icon.classList.add('bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('bi-eye-slash');
    icon.classList.add('bi-eye');
  }
}

function bukaModalResetPassword(el) {
  const form = document.getElementById('formResetPasswordPengguna');
  form.action = el.getAttribute('data-url');

  document.getElementById('reset_user_role').textContent = el.getAttribute('data-role');
  document.getElementById('reset_user_nama').textContent = el.getAttribute('data-nama');
  document.getElementById('reset_user_kelas').textContent = el.getAttribute('data-kelas');
  document.getElementById('reset_user_kode').textContent = el.getAttribute('data-kode');

  document.getElementById('reset_new_password').value = '';
  document.getElementById('reset_new_password_confirmation').value = '';

  const modal = new bootstrap.Modal(document.getElementById('modalResetPasswordPengguna'));
  modal.show();
}

function isiPasswordDefaultReset() {
  document.getElementById('reset_new_password').value = '123456';
  document.getElementById('reset_new_password_confirmation').value = '123456';
}

function bukaModalPengguna(el) {
  const mode = el.getAttribute('data-mode');
  const role = el.getAttribute('data-role');
  const roleLabel = role === 'petugas' ? 'Petugas Kelas' : 'Wali Kelas';

  document.getElementById('formKelolaPengguna').action = el.getAttribute('data-url');
  document.getElementById('pengguna_modal_title').textContent = (mode === 'create' ? 'Tambah ' : 'Edit ') + roleLabel;
  document.getElementById('pengguna_submit_label').textContent = mode === 'create' ? 'Simpan Akun' : 'Simpan Perubahan';

  document.getElementById('pengguna_nama').value = mode === 'edit' ? (el.getAttribute('data-nama') || '') : '';
  document.getElementById('pengguna_kelas').value = mode === 'edit' ? (el.getAttribute('data-kelas') || '') : '';
  document.getElementById('pengguna_kode').value = mode === 'edit' ? (el.getAttribute('data-kode') || '') : '';

  const sandiWrapper = document.getElementById('pengguna_sandi_wrapper');
  const sandiInput = document.getElementById('pengguna_sandi');
  if (mode === 'create') {
    sandiWrapper.style.display = '';
    sandiInput.disabled = false;
    sandiInput.required = true;
    sandiInput.value = '';
  } else {
    sandiWrapper.style.display = 'none';
    sandiInput.disabled = true;
    sandiInput.required = false;
    sandiInput.value = '';
  }

  const statusWrapper = document.getElementById('pengguna_status_wrapper');
  const statusSelect = document.getElementById('pengguna_status');
  if (role === 'petugas') {
    statusWrapper.style.display = '';
    statusSelect.disabled = false;
    statusSelect.value = mode === 'edit' ? (el.getAttribute('data-status') || 'disetujui') : 'disetujui';
  } else {
    statusWrapper.style.display = 'none';
    statusSelect.disabled = true;
  }

  const modal = new bootstrap.Modal(document.getElementById('modalKelolaPengguna'));
  modal.show();
}

function bukaModalBk(el) {
  const mode = el.getAttribute('data-mode');
  document.getElementById('formKelolaBk').action = el.getAttribute('data-url');
  document.getElementById('bk_modal_title').textContent = mode === 'create' ? 'Tambah Guru BK' : 'Edit Guru BK';
  document.getElementById('bk_submit_label').textContent = mode === 'create' ? 'Simpan Akun' : 'Simpan Perubahan';

  document.getElementById('bk_nama').value = mode === 'edit' ? (el.getAttribute('data-nama') || '') : '';
  document.getElementById('bk_kode').value = mode === 'edit' ? (el.getAttribute('data-kode') || '') : '';

  const selectedRaw = mode === 'edit' ? (el.getAttribute('data-kelas') || '') : '';
  const selectedSet = new Set(selectedRaw.split(/[;,|]+/).map(s => s.trim()).filter(Boolean));
  document.querySelectorAll('.bk-kelas-checkbox').forEach(cb => {
    cb.checked = selectedSet.has(cb.value);
  });

  const sandiWrapper = document.getElementById('bk_sandi_wrapper');
  const sandiInput = document.getElementById('bk_sandi');
  if (mode === 'create') {
    sandiWrapper.style.display = '';
    sandiInput.disabled = false;
    sandiInput.required = true;
    sandiInput.value = '';
  } else {
    sandiWrapper.style.display = 'none';
    sandiInput.disabled = true;
    sandiInput.required = false;
    sandiInput.value = '';
  }

  const modal = new bootstrap.Modal(document.getElementById('modalKelolaBk'));
  modal.show();
}

let activeShareAkun = { id: null, role: '', portal: '', loginUrl: '', nama: '', kelas: '', kode: '', generateUrl: '' };

function updateShareAkunMessage() {
  const sandi = document.getElementById('share_akun_sandi').value.trim();
  const pesan =
    "Assalamu'alaikum Wr. Wb.\n" +
    "Berikut akun " + activeShareAkun.portal + " Anda:\n\n" +
    "Nama: " + activeShareAkun.nama + "\n" +
    "Kelas: " + activeShareAkun.kelas + "\n" +
    "Link Login: " + activeShareAkun.loginUrl + "\n" +
    "Kode Pengguna: " + activeShareAkun.kode + "\n" +
    "Kata Sandi: " + (sandi || "[Belum diisi - klik Buat Sandi Baru]") + "\n\n" +
    "Silakan segera login dan jaga kerahasiaan akun Anda.";

  document.getElementById('share_akun_pesan').value = pesan;
  document.getElementById('btnWaAkun').href = "https://wa.me/?text=" + encodeURIComponent(pesan);
}

function bukaModalBagikanAkun(el, prefilledSandi = '') {
  activeShareAkun = {
    id: el.getAttribute('data-id'),
    role: el.getAttribute('data-role') || 'Pengguna',
    portal: el.getAttribute('data-portal') || 'Portal Pengguna',
    loginUrl: el.getAttribute('data-login-url') || '',
    nama: el.getAttribute('data-nama') || '',
    kelas: el.getAttribute('data-kelas') || '',
    kode: el.getAttribute('data-kode') || '',
    generateUrl: el.getAttribute('data-generate-url') || ''
  };

  document.getElementById('share_akun_role').textContent = activeShareAkun.role;
  document.getElementById('share_akun_nama').textContent = activeShareAkun.nama;
  document.getElementById('share_akun_kelas').textContent = activeShareAkun.kelas;
  document.getElementById('share_akun_kode').textContent = activeShareAkun.kode;
  document.getElementById('share_akun_sandi').value = prefilledSandi;
  updateShareAkunMessage();

  const modal = new bootstrap.Modal(document.getElementById('modalBagikanAkun'));
  modal.show();
}

document.addEventListener('DOMContentLoaded', function () {
  const sandiInput = document.getElementById('share_akun_sandi');
  if (sandiInput) {
    sandiInput.addEventListener('input', updateShareAkunMessage);
  }

  const genBtn = document.getElementById('btnGenerateSandiAkun');
  if (genBtn) {
    genBtn.addEventListener('click', async function () {
      if (!activeShareAkun.generateUrl) return;
      genBtn.disabled = true;
      try {
        const res = await fetch(activeShareAkun.generateUrl, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          }
        });
        if (res.ok) {
          const data = await res.json();
          if (data.login_url) {
            activeShareAkun.loginUrl = data.login_url;
          }
          if (data.sandi) {
            document.getElementById('share_akun_sandi').value = data.sandi;
            updateShareAkunMessage();
          }
        }
      } finally {
        genBtn.disabled = false;
      }
    });
  }

  const copyBtn = document.getElementById('btnSalinPesanAkun');
  if (copyBtn) {
    copyBtn.addEventListener('click', async function () {
      const textArea = document.getElementById('share_akun_pesan');
      const text = textArea.value;
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
      } else {
        textArea.select();
        document.execCommand('copy');
      }
      const originalHtml = copyBtn.innerHTML;
      copyBtn.innerHTML = '<i class="bi bi-check2-all"></i> Tersalin!';
      setTimeout(() => { copyBtn.innerHTML = originalHtml; }, 1800);
    });
  }

  @if(session('share_akun'))
    @php $sa = session('share_akun'); @endphp
    bukaModalBagikanAkun({
      getAttribute: function (attr) {
        const map = {
          'data-id': "{{ $sa['id'] }}",
          'data-role': @json($sa['role']),
          'data-portal': @json($sa['portal']),
          'data-login-url': @json($sa['login_url']),
          'data-nama': @json($sa['nama']),
          'data-kelas': @json($sa['kelas']),
          'data-kode': @json($sa['kode']),
          'data-generate-url': @json($sa['generate_url'])
        };
        return map[attr] || '';
      }
    }, @json($sa['sandi']));
  @endif
});

// Aktifkan tab otomatis jika ada query param ?tab=... atau hash
document.addEventListener('DOMContentLoaded', function() {
  const urlParams = new URLSearchParams(window.location.search);
  const tabParam = urlParams.get('tab');
  if (tabParam) {
    const triggerEl = document.querySelector(`button[data-bs-target="#tab-${tabParam}"]`);
    if (triggerEl) {
      const tab = new bootstrap.Tab(triggerEl);
      tab.show();
    }
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const actEl = document.getElementById('chartAdminAktivitas');
  if (actEl) {
    new Chart(actEl, {
      type: 'bar',
      data: {
        labels: @json($trenPenggunaan->map(fn($r) => date('d M', strtotime($r->tanggal)))->values()),
        datasets: [{
          label: 'Jumlah Input Absensi',
          data: @json($trenPenggunaan->pluck('total')->map(fn($v) => (int) $v)->values()),
          backgroundColor: 'rgba(0, 122, 255, 0.78)',
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        plugins: { legend: { display: false } }
      }
    });
  }

  const distEl = document.getElementById('chartAdminDistribusi');
  if (distEl) {
    new Chart(distEl, {
      type: 'doughnut',
      data: {
        labels: ['Sakit', 'Izin', 'Alpha'],
        datasets: [{
          data: [{{ (int) $distribusiKet['S'] }}, {{ (int) $distribusiKet['I'] }}, {{ (int) $distribusiKet['A'] }}],
          backgroundColor: ['#f59e0b', '#0dcaf0', '#dc3545'],
          borderWidth: 2,
          borderColor: '#ffffff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } } }
      }
    });
  }
});
</script>
@endsection
