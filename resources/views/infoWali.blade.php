@extends('blank')
@section('isi')

<style>
    /* Custom Styling untuk mempercantik */
    .breadcrumb-section {
        background: #ffffff;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        border-bottom: 2px solid #dee2e6;
    }
    .badge-status {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
    }
    .iframe-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        background: white;
        margin-top: 30px;
    }
    .iframe-header {
        background: #4e73df;
        color: white;
        padding: 10px 20px;
        font-weight: bold;
    }
</style>

<div class="container py-4">
    <!-- Header / Info Profil -->
    <div class="breadcrumb-section d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h5 class="mb-0 text-primary fw-bold">
                <i class="bi bi-person-workspace"></i> Wali Kelas: {{session()->get('kelas')}}
            </h5>
            <small class="text-muted">Nama: <b>{{session()->get('opr')}}</b></small>
        </div>
        <div class="mt-2 mt-md-0 d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGantiPassword" title="Ganti Kata Sandi">
                <i class="bi bi-key-fill"></i> <span class="d-none d-sm-inline">Ganti Sandi</span>
            </button>
            <a href="logoutWali" class="btn btn-outline-danger btn-sm shadow-sm" onclick="return confirm('Yakin ingin log out?')" title="Keluar">
                <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Keluar</span>
            </a>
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

    @if(!empty($belumLaporHariIni))
        <div class="alert alert-warning border-0 shadow-sm mb-3 d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-warning flex-shrink-0"></i>
            <div>
                <div class="fw-bold">Petugas Kelas Belum Melaporkan Absensi Hari Ini</div>
                <div class="small">Belum ada catatan ketidakhadiran maupun laporan <strong>Hadir Semua (Nihil)</strong> dari petugas kelas <strong>{{ session()->get('kelas') }}</strong> untuk tanggal {{ date('d/m/Y') }}.</div>
            </div>
        </div>
    @elseif(!empty($sudahLaporNihil) && count($absen) === 0)
        <div class="alert alert-success border-0 shadow-sm mb-3 d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check2-all fs-5 flex-shrink-0"></i>
            <div class="small">Petugas kelas <strong>{{ session()->get('kelas') }}</strong> sudah melaporkan bahwa <strong>seluruh siswa hadir (Nihil)</strong> hari ini.</div>
        </div>
    @endif

    @include('partials.webpush-optin')

    @include('partials.absence-notifications', [
        'notifications' => $notifications,
        'awal' => $awal,
        'akhir' => $akhir,
        'showKelas' => false,
    ])

    <!-- Konten Utama -->
    <div class="card card-custom">
        <div class="card-header bg-white border-0 pt-3 pt-sm-4 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0"><i class="bi bi-clipboard2-x text-primary me-1"></i> Tidak Hadir</h5>
                <p class="text-muted small mb-0"><i class="bi bi-calendar-event me-1"></i> {{date('d/m/Y')}}</p>
            </div>
            <button class="btn btn-warning fw-bold px-3 shadow-sm btn-sm" data-bs-target="#absen" data-bs-toggle="modal" title="Tambah Data">
                <i class="bi bi-person-plus-fill"></i> Tambah
            </button>
        </div>
        
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Siswa</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; ?>
                        @forelse ($absen as $hasil)
                        @php
                            $buktiIzin = $hasil['bukti_izin'] ?? null;
                            $buktiPerubahan = $hasil['bukti_perubahan'] ?? null;
                        @endphp
                        <tr>
                            <td>{{$no++}}</td>
                            <td>
                                <div class="fw-bold">{{$hasil['nama']}}</div>
                                @if(!empty($buktiIzin))
                                    <a href="{{ asset($buktiIzin) }}" target="_blank" class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none mt-1">
                                        <i class="bi bi-paperclip"></i> Bukti Surat Izin
                                    </a>
                                @endif
                                @if(!empty($hasil['alasan_perubahan']) || !empty($buktiPerubahan))
                                    <div class="small text-muted mt-1">
                                        @if(!empty($hasil['alasan_perubahan']))
                                            <span><i class="bi bi-chat-left-text"></i> Perubahan BK: {{ $hasil['alasan_perubahan'] }}</span>
                                        @endif
                                        @if(!empty($buktiPerubahan))
                                            <a href="{{ asset($buktiPerubahan) }}" target="_blank" class="ms-1 text-primary text-decoration-none">
                                                <i class="bi bi-file-earmark-check"></i> Lihat Bukti Perubahan
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($hasil['ket'] == 'A')
                                    <span class="badge bg-danger badge-status"><i class="bi bi-x-circle-fill"></i> Alpha</span>
                                @elseif($hasil['ket'] == 'I')
                                    <span class="badge bg-info badge-status text-dark"><i class="bi bi-envelope-paper-fill"></i> Izin</span>
                                @else
                                    <span class="badge bg-warning badge-status text-dark"><i class="bi bi-thermometer-half"></i> Sakit</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-center">
                                    <button type="button"
                                            class="btn btn-light btn-sm text-primary border btn-edit-absen"
                                            data-id="{{ $hasil['id'] }}"
                                            data-nama="{{ $hasil['nama'] }}"
                                            data-ket="{{ $hasil['ket'] }}"
                                            data-bukti-izin="{{ !empty($buktiIzin) ? asset($buktiIzin) : '' }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditAbsen"
                                            title="Ubah Keterangan">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </button>
                                    <a href="hapusAbsen/{{$hasil['id']}}" 
                                       class="btn btn-light btn-sm text-danger border" 
                                       onclick="return confirm('Batalkan ketidakhadiran siswa ini?')"
                                       title="Hapus Data">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-check2-circle display-4 d-block mb-2"></i>
                                Belum ada data absensi hari ini (Nihil)
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section Rekapitulasi Khusus Kelas -->
    <div class="card card-custom mt-4 overflow-hidden">
        <div class="iframe-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 px-3 px-sm-4">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-graph-up"></i>
                    <span>Rekapitulasi Absensi Kelas {{ session()->get('kelas') }}</span>
                </div>
                <small class="fw-normal opacity-75">
                    Periode: {{ date('d/m/Y', strtotime($awal)) }} - {{ date('d/m/Y', strtotime($akhir)) }}
                </small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('rekapAbsen/histori') }}?kelas={{ urlencode(session()->get('kelas')) }}&awal={{ $awal }}&akhir={{ $akhir }}"
                   target="_blank"
                   class="btn btn-outline-light btn-sm"
                   title="Histori Kelas">
                    <i class="bi bi-clock-history"></i> Histori
                </a>
                <a href="{{ url('rekapAbsen/cetak.php') }}?kelas={{ urlencode(session()->get('kelas')) }}&awal={{ $awal }}&akhir={{ $akhir }}"
                   target="_blank"
                   class="btn btn-light btn-sm text-primary fw-semibold"
                   title="Cetak Laporan">
                    <i class="bi bi-printer-fill"></i> Cetak
                </a>
            </div>
        </div>

        <div class="card-body p-3 p-sm-4">
            <form action="{{ url('infoWali') }}" method="GET" class="row g-2 align-items-end mb-4">
                <div class="col-6 col-md-4 col-lg-3">
                    <label for="awal" class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                    <input type="date" id="awal" name="awal" value="{{ $awal }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <label for="akhir" class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                    <input type="date" id="akhir" name="akhir" value="{{ $akhir }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-12 col-md-4 col-lg-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ url('infoWali') }}" class="btn btn-outline-secondary btn-sm px-3">
                        Reset
                    </a>
                </div>
            </form>

            <div class="row g-3 mb-4">
                <div class="col-4">
                    <div class="p-3 rounded-3 border bg-light text-center">
                        <div class="small text-muted fw-semibold text-uppercase"><i class="bi bi-thermometer-half text-warning me-1"></i>Sakit</div>
                        <div class="fs-4 fw-bold text-warning">{{ $rekapKelas->sum('total_s') }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-3 border bg-light text-center">
                        <div class="small text-muted fw-semibold text-uppercase"><i class="bi bi-envelope-paper-fill text-info me-1"></i>Izin</div>
                        <div class="fs-4 fw-bold text-info">{{ $rekapKelas->sum('total_i') }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded-3 border bg-light text-center">
                        <div class="small text-muted fw-semibold text-uppercase"><i class="bi bi-x-circle-fill text-danger me-1"></i>Alpha</div>
                        <div class="fs-4 fw-bold text-danger">{{ $rekapKelas->sum('total_a') }}</div>
                    </div>
                </div>
            </div>

            @php
                $sumSakit = (int) $rekapKelas->sum('total_s');
                $sumIzin = (int) $rekapKelas->sum('total_i');
                $sumAlpha = (int) $rekapKelas->sum('total_a');
                $totalAbsenPeriode = $sumSakit + $sumIzin + $sumAlpha;
            @endphp

            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-5">
                    <div class="p-3 rounded-3 border bg-white h-100 d-flex flex-column">
                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                            <i class="bi bi-pie-chart me-1"></i> Proporsi Ketidakhadiran
                        </h6>
                        @if ($totalAbsenPeriode > 0)
                            <div class="position-relative flex-grow-1" style="min-height: 220px;">
                                <canvas id="chartProporsiKelas"></canvas>
                            </div>
                        @else
                            <div class="text-center text-muted py-5 my-auto">
                                <i class="bi bi-pie-chart fs-2 d-block mb-2 opacity-50"></i>
                                <small>Belum ada ketidakhadiran pada periode ini</small>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="p-3 rounded-3 border bg-white h-100 d-flex flex-column">
                        <h6 class="fw-bold text-muted small text-uppercase mb-3">
                            <i class="bi bi-bar-chart me-1"></i> Tren Ketidakhadiran Harian
                        </h6>
                        @if ($trenHarian->count() > 0)
                            <div class="position-relative flex-grow-1" style="min-height: 220px;">
                                <canvas id="chartTrenKelas"></canvas>
                            </div>
                        @else
                            <div class="text-center text-muted py-5 my-auto">
                                <i class="bi bi-bar-chart fs-2 d-block mb-2 opacity-50"></i>
                                <small>Belum ada data harian pada periode ini</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Siswa</th>
                            <th class="text-center" width="12%">Sakit</th>
                            <th class="text-center" width="12%">Izin</th>
                            <th class="text-center" width="12%">Alpha</th>
                            <th class="text-center" width="12%">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapKelas as $idx => $rekap)
                            @php
                                $totalRow = (int) $rekap->total_s + (int) $rekap->total_i + (int) $rekap->total_a;
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $rekap->nama }}</div>
                                    <small class="text-muted">{{ $rekap->nis }}</small>
                                </td>
                                <td class="text-center">
                                    @if ($rekap->total_s > 0)
                                        <span class="badge bg-warning text-dark">{{ $rekap->total_s }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($rekap->total_i > 0)
                                        <span class="badge bg-info text-dark">{{ $rekap->total_i }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($rekap->total_a > 0)
                                        <span class="badge bg-danger">{{ $rekap->total_a }}</span>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold">{{ $totalRow }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada data siswa untuk kelas {{ session()->get('kelas') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Absen -->
<div class="modal fade" id="absen" tabindex="-1" aria-labelledby="absenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold" id="absenLabel">Tambah Siswa Tidak Hadir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="simpanAbsenKelasWali" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="modal-body p-4">
                    @include('partials.student-search', [
                        'students' => $data,
                        'label' => 'Cari Nama Siswa',
                        'labelClass' => 'form-label fw-bold',
                        'wrapperClass' => 'mb-3',
                    ])

                    <input type="hidden" name="tgl" value="{{date('d/m/Y')}}">
                    <input type="hidden" name="kelas" value="{{session()->get('kelas')}}">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="ket" id="ket_a" value="A" checked>
                            <label class="btn btn-outline-danger flex-fill" for="ket_a">Alpha</label>

                            <input type="radio" class="btn-check" name="ket" id="ket_i" value="I">
                            <label class="btn btn-outline-info flex-fill" for="ket_i">Izin</label>

                            <input type="radio" class="btn-check" name="ket" id="ket_s" value="S">
                            <label class="btn btn-outline-warning flex-fill" for="ket_s">Sakit</label>
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="waliAddBuktiIzinGroup">
                        <label class="form-label fw-bold small text-muted text-uppercase">Bukti Surat Izin (Opsional)</label>
                        <input type="file" name="bukti_izin" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <small class="text-muted">Format JPG, PNG, WEBP, atau PDF (maks. 2MB).</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary px-4" type="submit">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Keterangan Absen -->
<div class="modal fade" id="modalEditAbsen" tabindex="-1" aria-labelledby="modalEditAbsenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalEditAbsenLabel">Ubah Keterangan Absensi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditAbsen" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Siswa</label>
                        <input type="text" id="editAbsenNama" class="form-control" readonly>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold small text-muted text-uppercase">Keterangan Baru</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="ket" id="edit_ket_a" value="A">
                            <label class="btn btn-outline-danger flex-fill" for="edit_ket_a">Alpha</label>

                            <input type="radio" class="btn-check" name="ket" id="edit_ket_i" value="I">
                            <label class="btn btn-outline-info flex-fill" for="edit_ket_i">Izin</label>

                            <input type="radio" class="btn-check" name="ket" id="edit_ket_s" value="S">
                            <label class="btn btn-outline-warning flex-fill" for="edit_ket_s">Sakit</label>
                        </div>
                    </div>

                    <div class="mt-3 d-none" id="waliEditBuktiIzinGroup">
                        <label class="form-label fw-bold small text-muted text-uppercase">Bukti Surat Izin (Opsional)</label>
                        <input type="file" name="bukti_izin" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted">Format JPG, PNG, WEBP, atau PDF (maks. 2MB).</small>
                            <a href="#" id="waliEditBuktiIzinLink" target="_blank" class="small text-primary d-none">Lihat bukti saat ini</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary px-4" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('formEditAbsen');
        const editNama = document.getElementById('editAbsenNama');
        const updateBaseUrl = "{{ url('updateAbsen') }}";
        const waliAddBuktiGroup = document.getElementById('waliAddBuktiIzinGroup');
        const waliEditBuktiGroup = document.getElementById('waliEditBuktiIzinGroup');
        const waliEditBuktiLink = document.getElementById('waliEditBuktiIzinLink');

        function toggleBuktiGroup(selector, groupEl) {
            if (!groupEl) return;
            const checked = document.querySelector(selector + ':checked');
            groupEl.classList.toggle('d-none', !checked || checked.value !== 'I');
        }

        document.querySelectorAll('#absen input[name="ket"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                toggleBuktiGroup('#absen input[name="ket"]', waliAddBuktiGroup);
            });
        });
        document.querySelectorAll('#formEditAbsen input[name="ket"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                toggleBuktiGroup('#formEditAbsen input[name="ket"]', waliEditBuktiGroup);
            });
        });

        document.querySelectorAll('.btn-edit-absen').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.dataset.id;
                const nama = btn.dataset.nama || '';
                const ket = btn.dataset.ket || 'A';
                const buktiIzin = btn.dataset.buktiIzin || '';

                if (editForm) editForm.action = updateBaseUrl + '/' + encodeURIComponent(id);
                if (editNama) editNama.value = nama;

                const radio = document.querySelector('#formEditAbsen input[name="ket"][value="' + ket + '"]');
                if (radio) radio.checked = true;
                toggleBuktiGroup('#formEditAbsen input[name="ket"]', waliEditBuktiGroup);
                if (waliEditBuktiLink) {
                    if (buktiIzin) {
                        waliEditBuktiLink.href = buktiIzin;
                        waliEditBuktiLink.classList.remove('d-none');
                    } else {
                        waliEditBuktiLink.classList.add('d-none');
                    }
                }
            });
        });
        const proporsiEl = document.getElementById('chartProporsiKelas');
        if (proporsiEl) {
            new Chart(proporsiEl, {
                type: 'doughnut',
                data: {
                    labels: ['Sakit', 'Izin', 'Alpha'],
                    datasets: [{
                        data: [{{ $sumSakit }}, {{ $sumIzin }}, {{ $sumAlpha }}],
                        backgroundColor: ['#f59e0b', '#0dcaf0', '#dc3545'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 14 }
                        }
                    }
                }
            });
        }

        const trenEl = document.getElementById('chartTrenKelas');
        if (trenEl) {
            const labels = @json($trenHarian->map(fn($row) => date('d M', strtotime($row->tanggal)))->values());
            const dataSakit = @json($trenHarian->pluck('total_s')->map(fn($v) => (int) $v)->values());
            const dataIzin = @json($trenHarian->pluck('total_i')->map(fn($v) => (int) $v)->values());
            const dataAlpha = @json($trenHarian->pluck('total_a')->map(fn($v) => (int) $v)->values());

            new Chart(trenEl, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Sakit', data: dataSakit, backgroundColor: '#f59e0b', borderRadius: 4 },
                        { label: 'Izin', data: dataIzin, backgroundColor: '#0dcaf0', borderRadius: 4 },
                        { label: 'Alpha', data: dataAlpha, backgroundColor: '#dc3545', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: {
                            stacked: true,
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 14 }
                        }
                    }
                }
            });
        }
    });
</script>

@include('partials.change-password-modal', [
    'action' => route('wali.password.update'),
    'roleLabel' => 'Wali Kelas',
])

@endsection