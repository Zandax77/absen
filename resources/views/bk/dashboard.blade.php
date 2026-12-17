@extends('blank')
@section('isi')

<style>
    .breadcrumb-section {
        padding: 14px 16px;
        margin-bottom: 16px;
    }
    .table thead th {
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.6px;
    }
    .badge-status {
        padding: 6px 12px;
        font-weight: 600;
    }
    .mobile-absen-card {
        background: rgba(255, 255, 255, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.9);
        border-radius: 16px;
        padding: 12px 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
</style>

<div class="container py-3 py-md-4 px-2 px-sm-3">
    <!-- Header Guru BK -->
    <div class="breadcrumb-section">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <h5 class="mb-0 text-primary fw-bold fs-6 fs-md-5 lh-sm">
                <i class="bi bi-heart-pulse-fill me-1"></i> Portal Guru BK: {{ $bk->nama }}
            </h5>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGantiPassword" title="Ganti Kata Sandi">
                    <i class="bi bi-key-fill"></i> <span class="d-none d-sm-inline">Ganti Sandi</span>
                </button>
                <a href="{{ url('logoutBk') }}" class="btn btn-outline-danger btn-sm shadow-sm" onclick="return confirm('Yakin ingin log out?')">
                    <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Log out</span>
                </a>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-1">
            <small class="text-muted me-1">Kelas Binaan:</small>
            @if(count($bk->kelas_list) > 0)
                @foreach($bk->kelas_list as $klsBadge)
                    <span class="badge" style="background-color: rgba(13, 202, 240, 0.22); color: #055160; border: 1px solid rgba(13, 202, 240, 0.45);">{{ $klsBadge }}</span>
                @endforeach
            @else
                <span class="badge" style="background-color: rgba(108, 117, 125, 0.18); color: #334155; border: 1px solid rgba(108, 117, 125, 0.35);">Semua Kelas</span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @include('partials.webpush-optin')

    @include('partials.class-report-status', [
        'statusPelaporanKelas' => $statusPelaporanKelas,
        'tanggalLabel' => $tanggalFormatted,
    ])

    @include('partials.absence-notifications', [
        'notifications' => $notifications,
        'awal' => $awal,
        'akhir' => $akhir,
        'showKelas' => true,
    ])

    <!-- Card 1: Pencatatan & Perubahan Absensi Berdasarkan Tanggal -->
    <div class="card card-custom mb-4">
        <div class="card-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0">Daftar Siswa Tidak Hadir</h5>
                <p class="text-muted small mb-0"><i class="bi bi-calendar-event me-1"></i> Tanggal: {{ $tanggalFormatted }}</p>
            </div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <form action="{{ url('infoBk') }}" method="GET" class="d-flex align-items-center gap-2">
                    @if($selectedKelas !== '')
                        <input type="hidden" name="kelas" value="{{ $selectedKelas }}">
                    @endif
                    <input type="hidden" name="awal" value="{{ $awal }}">
                    <input type="hidden" name="akhir" value="{{ $akhir }}">
                    <input type="date" name="tgl" value="{{ $tanggal }}" class="form-control form-control-sm w-auto" onchange="this.form.submit()" aria-label="Pilih tanggal absensi">
                    @if($tanggal !== date('Y-m-d'))
                        <a href="{{ url('infoBk') }}" class="btn btn-light btn-sm text-nowrap flex-shrink-0" title="Kembali ke Hari Ini">
                            <i class="bi bi-calendar-check"></i> Hari Ini
                        </a>
                    @endif
                </form>
                <button class="btn btn-primary fw-semibold px-3 shadow-sm btn-sm text-nowrap flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalTambahAbsenBk" title="Catat Absensi">
                    <i class="bi bi-person-plus-fill"></i> Catat
                </button>
            </div>
        </div>
        <div class="card-body p-3 p-sm-4">
            <!-- Mobile Card List (< md) -->
            <div class="d-md-none d-flex flex-column gap-2">
                @forelse ($absenHariIni as $item)
                    <div class="mobile-absen-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div class="fw-bold text-dark lh-sm">{{ $item->nama }}</div>
                            @if($item->ket == 'A')
                                <span class="badge bg-danger flex-shrink-0">Alpha</span>
                            @elseif($item->ket == 'I')
                                <span class="badge bg-info text-dark flex-shrink-0">Izin</span>
                            @else
                                <span class="badge bg-warning text-dark flex-shrink-0">Sakit</span>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-2">
                            <span class="badge" style="background-color: rgba(13, 110, 253, 0.14); color: #0a58ca;">{{ $item->kelas }}</span>
                            <span>{{ $item->nis }}</span>
                            <span>&bull; {{ $item->opr }}</span>
                        </div>
                        @if(!empty($item->bukti_izin) || !empty($item->alasan_perubahan) || !empty($item->bukti_perubahan))
                            <div class="small mb-2 d-flex flex-column gap-1">
                                @if(!empty($item->bukti_izin))
                                    <a href="{{ asset($item->bukti_izin) }}" target="_blank" class="text-info-emphasis text-decoration-none">
                                        <i class="bi bi-paperclip"></i> Bukti Surat Izin
                                    </a>
                                @endif
                                @if(!empty($item->alasan_perubahan))
                                    <span class="text-muted"><i class="bi bi-chat-left-text"></i> Alasan ubah: {{ $item->alasan_perubahan }}</span>
                                @endif
                                @if(!empty($item->bukti_perubahan))
                                    <a href="{{ asset($item->bukti_perubahan) }}" target="_blank" class="text-primary text-decoration-none">
                                        <i class="bi bi-file-earmark-check"></i> Bukti Perubahan
                                    </a>
                                @endif
                            </div>
                        @endif
                        <div class="d-flex gap-2">
                            <button type="button"
                                    class="btn btn-light btn-sm text-primary border flex-fill btn-edit-absen-bk"
                                    data-id="{{ $item->id }}"
                                    data-nama="{{ $item->nama }} ({{ $item->kelas }})"
                                    data-ket="{{ $item->ket }}"
                                    data-alasan="{{ $item->alasan_perubahan ?? '' }}"
                                    data-bukti-izin="{{ !empty($item->bukti_izin) ? asset($item->bukti_izin) : '' }}"
                                    data-bukti-perubahan="{{ !empty($item->bukti_perubahan) ? asset($item->bukti_perubahan) : '' }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditAbsenBk">
                                <i class="bi bi-pencil-square me-1"></i> Ubah
                            </button>
                            <a href="{{ url('hapusAbsenBk/' . $item->id) }}?tgl={{ $tanggal }}"
                               class="btn btn-light btn-sm text-danger border flex-fill"
                               onclick="return confirm('Batalkan ketidakhadiran siswa ini?')">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check2-circle display-6 d-block mb-2"></i>
                        Semua siswa di kelas binaan hadir hari ini (Nihil)
                    </div>
                @endforelse
            </div>

            <!-- Desktop Table (>= md) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absenHariIni as $idx => $item)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-bold">{{ $item->nama }}</div>
                                    <small class="text-muted">{{ $item->nis }} &bull; Dicatat: {{ $item->opr }}</small>
                                    @if(!empty($item->bukti_izin) || !empty($item->alasan_perubahan) || !empty($item->bukti_perubahan))
                                        <div class="mt-1 d-flex flex-wrap align-items-center gap-2 small">
                                            @if(!empty($item->bukti_izin))
                                                <a href="{{ asset($item->bukti_izin) }}" target="_blank" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none">
                                                    <i class="bi bi-paperclip"></i> Bukti Surat Izin
                                                </a>
                                            @endif
                                            @if(!empty($item->alasan_perubahan))
                                                <span class="text-muted"><i class="bi bi-chat-left-text"></i> {{ $item->alasan_perubahan }}</span>
                                            @endif
                                            @if(!empty($item->bukti_perubahan))
                                                <a href="{{ asset($item->bukti_perubahan) }}" target="_blank" class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none">
                                                    <i class="bi bi-file-earmark-check"></i> Bukti Perubahan
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $item->kelas }}</span></td>
                                <td class="text-center">
                                    @if($item->ket == 'A')
                                        <span class="badge bg-danger badge-status">Alpha</span>
                                    @elseif($item->ket == 'I')
                                        <span class="badge bg-info badge-status text-dark">Izin</span>
                                    @else
                                        <span class="badge bg-warning badge-status text-dark">Sakit</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1 flex-wrap justify-content-center">
                                        <button type="button"
                                                class="btn btn-light btn-sm text-primary border btn-edit-absen-bk"
                                                data-id="{{ $item->id }}"
                                                data-nama="{{ $item->nama }} ({{ $item->kelas }})"
                                                data-ket="{{ $item->ket }}"
                                                data-alasan="{{ $item->alasan_perubahan ?? '' }}"
                                                data-bukti-izin="{{ !empty($item->bukti_izin) ? asset($item->bukti_izin) : '' }}"
                                                data-bukti-perubahan="{{ !empty($item->bukti_perubahan) ? asset($item->bukti_perubahan) : '' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditAbsenBk">
                                            <i class="bi bi-pencil-square"></i> Ubah
                                        </button>
                                        <a href="{{ url('hapusAbsenBk/' . $item->id) }}?tgl={{ $tanggal }}"
                                           class="btn btn-light btn-sm text-danger border"
                                           onclick="return confirm('Batalkan ketidakhadiran siswa ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle display-5 d-block mb-2"></i>
                                    Semua siswa di kelas binaan hadir hari ini (Nihil)
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Card 2: Monitoring Absensi Siswa -->
    @php
        $sumSakit = (int) $monitoringSiswa->sum('total_s');
        $sumIzin = (int) $monitoringSiswa->sum('total_i');
        $sumAlpha = (int) $monitoringSiswa->sum('total_a');
        $totalAbsenPeriode = $sumSakit + $sumIzin + $sumAlpha;
    @endphp

    <div class="card card-custom overflow-hidden">
        <div class="card-header py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0"><i class="bi bi-activity text-primary me-1"></i> Monitoring Absensi Siswa</h5>
                <small class="text-muted">Periode: {{ date('d/m/Y', strtotime($awal)) }} - {{ date('d/m/Y', strtotime($akhir)) }}</small>
            </div>
            @if($selectedKelas !== '')
                <a href="{{ url('rekapAbsen/cetak.php') }}?kelas={{ urlencode($selectedKelas) }}&awal={{ $awal }}&akhir={{ $akhir }}"
                   target="_blank"
                   class="btn btn-light btn-sm text-primary fw-semibold">
                    <i class="bi bi-printer me-1"></i> Cetak Kelas {{ $selectedKelas }}
                </a>
            @endif
        </div>

        <div class="card-body p-3 p-sm-4">
            <!-- Filter Kelas & Tanggal -->
            <form action="{{ url('infoBk') }}" method="GET" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-md-3">
                    <label for="filterKelasBk" class="form-label small fw-semibold text-muted mb-1">Kelas Binaan</label>
                    <select id="filterKelasBk" name="kelas" class="form-select form-select-sm">
                        <option value="">Semua Kelas Binaan</option>
                        @foreach($allowedClasses as $klsOpt)
                            <option value="{{ $klsOpt }}" {{ $selectedKelas === $klsOpt ? 'selected' : '' }}>{{ $klsOpt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="awalBk" class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                    <input type="date" id="awalBk" name="awal" value="{{ $awal }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-6 col-md-3">
                    <label for="akhirBk" class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                    <input type="date" id="akhirBk" name="akhir" value="{{ $akhir }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3 flex-fill">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ url('infoBk') }}" class="btn btn-light btn-sm px-3">Reset</a>
                </div>
            </form>

            <!-- Ringkasan Statistik -->
            <div class="row g-3 mb-4">
                <div class="col-4">
                    <div class="p-3 rounded-4 border bg-white bg-opacity-50 text-center">
                        <div class="small text-muted fw-semibold text-uppercase"><i class="bi bi-thermometer-half text-warning me-1"></i>Sakit</div>
                        <div class="fs-4 fw-bold text-warning">{{ $sumSakit }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-4 border bg-white bg-opacity-50 text-center">
                        <div class="small text-muted fw-semibold text-uppercase"><i class="bi bi-envelope-paper-fill text-info me-1"></i>Izin</div>
                        <div class="fs-4 fw-bold text-info">{{ $sumIzin }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-4 border bg-white bg-opacity-50 text-center">
                        <div class="small text-muted fw-semibold text-uppercase"><i class="bi bi-x-circle-fill text-danger me-1"></i>Alpha</div>
                        <div class="fs-4 fw-bold text-danger">{{ $sumAlpha }}</div>
                    </div>
                </div>
            </div>

            <!-- Infografis BK -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-5">
                    <div class="p-3 rounded-4 border bg-white bg-opacity-50 h-100 d-flex flex-column">
                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                            <i class="bi bi-bar-chart-steps me-1"></i> Ketidakhadiran Per Kelas
                        </h6>
                        @if($rekapPerKelas->count() > 0)
                            <div class="position-relative flex-grow-1" style="min-height: 220px;">
                                <canvas id="chartBkPerKelas"></canvas>
                            </div>
                        @else
                            <div class="text-center text-muted py-5 my-auto">
                                <small>Belum ada ketidakhadiran pada periode ini</small>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="p-3 rounded-4 border bg-white bg-opacity-50 h-100 d-flex flex-column">
                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                            <i class="bi bi-graph-up me-1"></i> Tren Ketidakhadiran Harian
                        </h6>
                        @if($trenHarian->count() > 0)
                            <div class="position-relative flex-grow-1" style="min-height: 220px;">
                                <canvas id="chartBkTren"></canvas>
                            </div>
                        @else
                            <div class="text-center text-muted py-5 my-auto">
                                <small>Belum ada data harian pada periode ini</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tabel Monitoring Siswa (Diurutkan dari ketidakhadiran terbanyak) -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h6 class="fw-bold mb-0">Rekap Monitoring Siswa (Urutan Ketidakhadiran Terbanyak)</h6>
                <input type="text" id="monitoringSearchInput" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari nama / NIS...">
            </div>
            <!-- Mobile Monitoring Card List (< md) -->
            <div class="d-md-none d-flex flex-column gap-2">
                @forelse($monitoringSiswa as $m)
                    @php
                        $totalRow = (int) $m->total_s + (int) $m->total_i + (int) $m->total_a;
                    @endphp
                    <div class="mobile-absen-card monitoring-row" data-search="{{ strtolower($m->nama . ' ' . $m->nis . ' ' . $m->kelas) }}">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <div class="fw-semibold text-dark lh-sm">{{ $m->nama }}</div>
                                <small class="text-muted">{{ $m->nis }} &bull; {{ $m->kelas }}</small>
                            </div>
                            <span class="badge {{ $totalRow >= 3 ? 'bg-danger' : 'bg-light text-dark border' }}">Total: {{ $totalRow }}</span>
                        </div>
                        <div class="d-flex gap-2 mt-2 small text-center">
                            <div class="flex-fill py-1 rounded-3 bg-warning-subtle">S: <strong>{{ $m->total_s }}</strong></div>
                            <div class="flex-fill py-1 rounded-3 bg-info-subtle">I: <strong>{{ $m->total_i }}</strong></div>
                            <div class="flex-fill py-1 rounded-3 bg-danger-subtle">A: <strong>{{ $m->total_a }}</strong></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">Belum ada data siswa pada kelas binaan.</div>
                @endforelse
            </div>

            <!-- Desktop Monitoring Table (>= md) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0" id="monitoringTable">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th class="text-center" width="10%">Sakit</th>
                            <th class="text-center" width="10%">Izin</th>
                            <th class="text-center" width="10%">Alpha</th>
                            <th class="text-center" width="10%">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monitoringSiswa as $idx => $m)
                            @php
                                $totalRow = (int) $m->total_s + (int) $m->total_i + (int) $m->total_a;
                            @endphp
                            <tr class="monitoring-row" data-search="{{ strtolower($m->nama . ' ' . $m->nis . ' ' . $m->kelas) }}">
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $m->nama }}</div>
                                    <small class="text-muted">{{ $m->nis }}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $m->kelas }}</span></td>
                                <td class="text-center">
                                    @if($m->total_s > 0)<span class="badge bg-warning text-dark">{{ $m->total_s }}</span>@else<span class="text-muted">0</span>@endif
                                </td>
                                <td class="text-center">
                                    @if($m->total_i > 0)<span class="badge bg-info text-dark">{{ $m->total_i }}</span>@else<span class="text-muted">0</span>@endif
                                </td>
                                <td class="text-center">
                                    @if($m->total_a > 0)<span class="badge bg-danger">{{ $m->total_a }}</span>@else<span class="text-muted">0</span>@endif
                                </td>
                                <td class="text-center fw-bold {{ $totalRow >= 3 ? 'text-danger' : '' }}">{{ $totalRow }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data siswa pada kelas binaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Absensi Guru BK -->
<div class="modal fade" id="modalTambahAbsenBk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Catat Ketidakhadiran Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('simpanAbsenBk') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="tgl" value="{{ $tanggal }}">
                <div class="modal-body p-4">
                    @include('partials.student-search', [
                        'students' => $siswaList,
                        'label' => 'Cari Nama Siswa (Lintas Kelas Binaan)',
                        'labelClass' => 'form-label fw-bold small text-muted text-uppercase',
                        'wrapperClass' => 'mb-3',
                    ])

                    <div class="mb-2">
                        <label class="form-label fw-bold small text-muted text-uppercase">Keterangan</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="ket" id="bk_ket_a" value="A" checked>
                            <label class="btn btn-outline-danger flex-fill" for="bk_ket_a">Alpha</label>

                            <input type="radio" class="btn-check" name="ket" id="bk_ket_i" value="I">
                            <label class="btn btn-outline-info flex-fill" for="bk_ket_i">Izin</label>

                            <input type="radio" class="btn-check" name="ket" id="bk_ket_s" value="S">
                            <label class="btn btn-outline-warning flex-fill" for="bk_ket_s">Sakit</label>
                        </div>
                    </div>

                    <div class="mt-3 d-none" id="bkAddBuktiIzinGroup">
                        <label class="form-label fw-bold small text-muted text-uppercase">Bukti Surat Izin (Opsional)</label>
                        <input type="file" name="bukti_izin" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <small class="text-muted">Format JPG, PNG, WEBP, atau PDF (maks. 2MB).</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ubah Keterangan Absensi Guru BK -->
<div class="modal fade" id="modalEditAbsenBk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Ubah Keterangan Absensi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditAbsenBk" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tgl" value="{{ $tanggal }}">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Siswa</label>
                        <input type="text" id="editAbsenBkNama" class="form-control" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-bold small text-muted text-uppercase">Keterangan Baru</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="ket" id="bk_edit_ket_a" value="A">
                            <label class="btn btn-outline-danger flex-fill" for="bk_edit_ket_a">Alpha</label>

                            <input type="radio" class="btn-check" name="ket" id="bk_edit_ket_i" value="I">
                            <label class="btn btn-outline-info flex-fill" for="bk_edit_ket_i">Izin</label>

                            <input type="radio" class="btn-check" name="ket" id="bk_edit_ket_s" value="S">
                            <label class="btn btn-outline-warning flex-fill" for="bk_edit_ket_s">Sakit</label>
                        </div>
                    </div>

                    <div class="mt-3 d-none" id="bkEditBuktiIzinGroup">
                        <label class="form-label fw-bold small text-muted text-uppercase">Bukti Surat Izin (Opsional)</label>
                        <input type="file" name="bukti_izin" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted">Format JPG, PNG, WEBP, atau PDF (maks. 2MB).</small>
                            <a href="#" id="bkEditBuktiIzinLink" target="_blank" class="small text-primary d-none">Lihat bukti izin</a>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Alasan Perubahan Keterangan ({{ $tanggalFormatted }})</label>
                        <textarea name="alasan_perubahan" id="editAbsenBkAlasan" class="form-control form-control-sm" rows="2" maxlength="1000" placeholder="Contoh: Siswa menyerahkan surat izin orang tua / surat keterangan dokter"></textarea>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Bukti Alasan Perubahan (Opsional)</label>
                        <input type="file" name="bukti_perubahan" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted">Format JPG, PNG, WEBP, atau PDF (maks. 2MB).</small>
                            <a href="#" id="bkEditBuktiPerubahanLink" target="_blank" class="small text-primary d-none">Lihat bukti perubahan</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Edit modal population
        const editForm = document.getElementById('formEditAbsenBk');
        const editNama = document.getElementById('editAbsenBkNama');
        const editAlasan = document.getElementById('editAbsenBkAlasan');
        const updateBaseUrl = "{{ url('updateAbsenBk') }}";
        const bkAddBuktiGroup = document.getElementById('bkAddBuktiIzinGroup');
        const bkEditBuktiGroup = document.getElementById('bkEditBuktiIzinGroup');
        const bkEditBuktiIzinLink = document.getElementById('bkEditBuktiIzinLink');
        const bkEditBuktiPerubahanLink = document.getElementById('bkEditBuktiPerubahanLink');

        function toggleBkIzinGroup(selector, groupEl) {
            if (!groupEl) return;
            const checked = document.querySelector(selector + ':checked');
            groupEl.classList.toggle('d-none', !checked || checked.value !== 'I');
        }

        document.querySelectorAll('#modalTambahAbsenBk input[name="ket"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                toggleBkIzinGroup('#modalTambahAbsenBk input[name="ket"]', bkAddBuktiGroup);
            });
        });
        document.querySelectorAll('#formEditAbsenBk input[name="ket"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                toggleBkIzinGroup('#formEditAbsenBk input[name="ket"]', bkEditBuktiGroup);
            });
        });

        document.querySelectorAll('.btn-edit-absen-bk').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (editForm) editForm.action = updateBaseUrl + '/' + encodeURIComponent(btn.dataset.id);
                if (editNama) editNama.value = btn.dataset.nama || '';
                if (editAlasan) editAlasan.value = btn.dataset.alasan || '';
                const radio = document.querySelector('#formEditAbsenBk input[name="ket"][value="' + (btn.dataset.ket || 'A') + '"]');
                if (radio) radio.checked = true;
                toggleBkIzinGroup('#formEditAbsenBk input[name="ket"]', bkEditBuktiGroup);

                if (bkEditBuktiIzinLink) {
                    const urlIzin = btn.dataset.buktiIzin || '';
                    bkEditBuktiIzinLink.href = urlIzin || '#';
                    bkEditBuktiIzinLink.classList.toggle('d-none', !urlIzin);
                }
                if (bkEditBuktiPerubahanLink) {
                    const urlUbah = btn.dataset.buktiPerubahan || '';
                    bkEditBuktiPerubahanLink.href = urlUbah || '#';
                    bkEditBuktiPerubahanLink.classList.toggle('d-none', !urlUbah);
                }
            });
        });

        // Quick search in monitoring table
        const searchInput = document.getElementById('monitoringSearchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const q = searchInput.value.trim().toLowerCase();
                document.querySelectorAll('.monitoring-row').forEach(function (row) {
                    const text = row.dataset.search || '';
                    row.style.display = (!q || text.includes(q)) ? '' : 'none';
                });
            });
        }

        // Chart Per Kelas
        const perKelasEl = document.getElementById('chartBkPerKelas');
        if (perKelasEl) {
            new Chart(perKelasEl, {
                type: 'bar',
                data: {
                    labels: @json($rekapPerKelas->pluck('kelas')->values()),
                    datasets: [
                        { label: 'Sakit', data: @json($rekapPerKelas->pluck('total_s')->map(fn($v) => (int) $v)->values()), backgroundColor: '#f59e0b', borderRadius: 4 },
                        { label: 'Izin', data: @json($rekapPerKelas->pluck('total_i')->map(fn($v) => (int) $v)->values()), backgroundColor: '#0dcaf0', borderRadius: 4 },
                        { label: 'Alpha', data: @json($rekapPerKelas->pluck('total_a')->map(fn($v) => (int) $v)->values()), backgroundColor: '#dc3545', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12 } } }
                }
            });
        }

        // Chart Tren Harian
        const trenEl = document.getElementById('chartBkTren');
        if (trenEl) {
            new Chart(trenEl, {
                type: 'bar',
                data: {
                    labels: @json($trenHarian->map(fn($r) => date('d M', strtotime($r->tanggal)))->values()),
                    datasets: [
                        { label: 'Sakit', data: @json($trenHarian->pluck('total_s')->map(fn($v) => (int) $v)->values()), backgroundColor: '#f59e0b', borderRadius: 4 },
                        { label: 'Izin', data: @json($trenHarian->pluck('total_i')->map(fn($v) => (int) $v)->values()), backgroundColor: '#0dcaf0', borderRadius: 4 },
                        { label: 'Alpha', data: @json($trenHarian->pluck('total_a')->map(fn($v) => (int) $v)->values()), backgroundColor: '#dc3545', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12 } } }
                }
            });
        }
    });
</script>

@include('partials.change-password-modal', [
    'action' => route('bk.password.update'),
    'roleLabel' => 'Guru BK',
])

@endsection
