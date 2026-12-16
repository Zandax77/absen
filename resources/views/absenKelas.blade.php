<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Absensi Kelas - {{session()->get('kelas')}}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    @include('partials.pwa-head')
    
    <style>
        body { 
            background-color: #f0f2f5; 
            font-family: 'Inter', sans-serif;
            color: #334155;
        }
        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
        }
        .main-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-top: 16px;
        }
        .card-header-custom {
            padding: 16px 20px;
            background: white;
            border-bottom: 1px solid #f1f5f9;
        }
        .table thead {
            background-color: #f8fafc;
        }
        .table thead th {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: #64748b;
            border-top: none;
        }
        .badge-pill {
            padding: 5px 10px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        /* Custom Badge Colors */
        .bg-alpha { background-color: #fee2e2; color: #dc2626; } /* Red */
        .bg-izin { background-color: #e0f2fe; color: #0284c7; }  /* Blue */
        .bg-sakit { background-color: #fef3c7; color: #d97706; } /* Yellow/Orange */

        .btn-add {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s;
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: #94a3b8;
        }
        .empty-state i {
            font-size: 3rem;
            display: block;
            margin-bottom: 10px;
        }

        @media (max-width: 575.98px) {
            .card-header-custom { padding: 12px 14px; }
            .card-header-custom h5 { font-size: 0.95rem; }
            .card-header-custom .text-muted.small { font-size: 0.72rem; }
            .btn-add { font-size: 0.78rem; padding: 7px 12px; }
            .table { font-size: 0.82rem; }
            .table th, .table td { padding: 0.45rem 0.4rem; }
        }
    </style>
    @include('partials.ios-liquid-glass')
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="ms-3">
                    <div class="fw-bold leading-none" style="font-size: 0.9rem;">{{session()->get('opr')}}</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Petugas Absensi</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary px-3" data-bs-toggle="modal" data-bs-target="#modalGantiPassword" title="Ganti Kata Sandi">
                    <i class="bi bi-key-fill"></i> <span class="d-none d-sm-inline">Ganti Sandi</span>
                </button>
                <a href="logout" class="btn btn-sm btn-outline-danger px-3" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Keluar</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mt-3 mb-0" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mt-3 mb-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="main-card">
            <!-- Title Section -->
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 fw-bold text-dark">
                        <i class="bi bi-mortarboard-fill text-primary me-1"></i> {{session()->get('kelas')}}
                        @if(count($absen) > 0 || !empty($sudahLaporNihil))
                            <span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size: 0.7rem;">
                                <i class="bi bi-check-circle-fill me-1"></i>Sudah Lapor
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1" style="font-size: 0.7rem;">
                                <i class="bi bi-exclamation-circle-fill me-1"></i>Belum Lapor
                            </span>
                        @endif
                    </h5>
                    <div class="text-muted small">
                        <i class="bi bi-calendar3 me-1"></i> {{date('d F Y')}}
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                    @if(count($absen) === 0 && empty($sudahLaporNihil))
                        <form action="{{ route('petugas.laporNihil') }}" method="POST" class="d-inline" onsubmit="return confirm('Laporkan bahwa seluruh siswa kelas {{ session()->get('kelas') }} hadir semua hari ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-add shadow-sm" title="Laporkan Semua Hadir (Nihil)">
                                <i class="bi bi-check2-all"></i><span>Lapor Nihil</span>
                            </button>
                        </form>
                    @endif
                    <button class="btn btn-primary btn-add shadow-sm" data-bs-target="#absen" data-bs-toggle="modal" title="Tambah Siswa Tidak Hadir">
                        <i class="bi bi-person-plus-fill"></i><span>Tambah</span>
                    </button>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="80">No</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center" width="120">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; ?>
                        @forelse ($absen as $hasil)
                        <tr>
                            <td class="ps-4 text-muted">{{$no++}}</td>
                            <td class="fw-medium text-dark">{{$hasil['nama']}}</td>
                            <td class="text-center">
                                @if($hasil['ket'] == 'A')
                                    <span class="badge badge-pill bg-alpha"><i class="bi bi-x-circle-fill"></i> Alpha</span>
                                @elseif($hasil['ket'] == 'I')
                                    <span class="badge badge-pill bg-izin"><i class="bi bi-envelope-paper-fill"></i> Izin</span>
                                @else
                                    <span class="badge badge-pill bg-sakit"><i class="bi bi-thermometer-half"></i> Sakit</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="bi bi-clipboard-check"></i>
                                    <p class="mb-3">Semua siswa hadir (Nihil)</p>
                                    @if(!empty($sudahLaporNihil))
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                            <i class="bi bi-check-circle-fill me-1"></i> Laporan Hadir Semua (Nihil) hari ini sudah dikirim
                                        </span>
                                    @else
                                        <form action="{{ route('petugas.laporNihil') }}" method="POST" class="d-inline" onsubmit="return confirm('Laporkan bahwa seluruh siswa kelas {{ session()->get('kelas') }} hadir semua hari ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold shadow-sm">
                                                <i class="bi bi-check2-all me-1"></i> Laporkan Hadir Semua (Nihil)
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @php
            $chart7 = collect($tren7Hari ?? []);
            $sum7S = (int) $chart7->sum('s');
            $sum7I = (int) $chart7->sum('i');
            $sum7A = (int) $chart7->sum('a');
        @endphp

        <div class="main-card mt-3">
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-bar-chart-fill text-primary me-1"></i> Grafik Ketidakhadiran 7 Hari Terakhir
                    </h6>
                    <small class="text-muted">Ringkasan Sakit, Izin, dan Alpha kelas {{ session()->get('kelas') }}</small>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge badge-pill bg-sakit">Sakit: {{ $sum7S }}</span>
                    <span class="badge badge-pill bg-izin">Izin: {{ $sum7I }}</span>
                    <span class="badge badge-pill bg-alpha">Alpha: {{ $sum7A }}</span>
                </div>
            </div>
            <div class="p-3 p-sm-4">
                <div style="position: relative; min-height: 220px;">
                    <canvas id="chartPetugas7Hari"></canvas>
                </div>
            </div>
        </div>

        @php
            $seringAbsen = $siswaSeringAbsen ?? [];
        @endphp

        <div class="main-card mt-3">
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-person-exclamation text-danger me-1"></i> Siswa Sering Tidak Hadir (7 Hari Terakhir)
                    </h6>
                    <small class="text-muted">Urutan ketidakhadiran terbanyak di kelas {{ session()->get('kelas') }}</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="60">No</th>
                            <th>Nama Siswa</th>
                            <th class="text-center">Rincian</th>
                            <th class="text-center" width="100">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($seringAbsen as $idx => $st)
                            @php
                                $sCount = (int) data_get($st, 'total_s', 0);
                                $iCount = (int) data_get($st, 'total_i', 0);
                                $aCount = (int) data_get($st, 'total_a', 0);
                                $allCount = (int) data_get($st, 'total_absen', 0);
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-medium text-dark">{{ data_get($st, 'nama') }}</div>
                                    <small class="text-muted">{{ data_get($st, 'nis') }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex flex-wrap gap-1 justify-content-center">
                                        @if($sCount > 0)
                                            <span class="badge badge-pill bg-sakit">S: {{ $sCount }}</span>
                                        @endif
                                        @if($iCount > 0)
                                            <span class="badge badge-pill bg-izin">I: {{ $iCount }}</span>
                                        @endif
                                        @if($aCount > 0)
                                            <span class="badge badge-pill bg-alpha">A: {{ $aCount }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark-subtle text-dark rounded-pill px-3 py-1 fw-bold">{{ $allCount }}x</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">
                                    <i class="bi bi-emoji-smile me-1"></i> Tidak ada siswa yang tercatat tidak hadir dalam 7 hari terakhir.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal Tambah Absen -->
    <div class="modal fade" id="absen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Input Ketidakhadiran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="simpanAbsenKelas" method="POST" id="formAbsenKelas" novalidate>
                    @csrf
                    <div class="modal-body py-4">
                        @include('partials.student-search', [
                            'students' => $data,
                            'label' => 'Cari Nama Siswa',
                        ])
                        
                        <input type="hidden" name="tgl" value="{{date('d/m/Y')}}">
                        <input type="hidden" name="kelas" value="{{session()->get('kelas')}}">
                        
                        <div class="mb-2">
                            <label class="form-label fw-semibold small text-muted text-uppercase">Keterangan</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="ket" id="ket_a" value="A" checked>
                                <label class="btn btn-outline-danger flex-fill" for="ket_a"><i class="bi bi-x-circle"></i> Alpha</label>

                                <input type="radio" class="btn-check" name="ket" id="ket_i" value="I">
                                <label class="btn btn-outline-info flex-fill" for="ket_i"><i class="bi bi-envelope-paper"></i> Izin</label>

                                <input type="radio" class="btn-check" name="ket" id="ket_s" value="S">
                                <label class="btn btn-outline-warning flex-fill" for="ket_s"><i class="bi bi-thermometer-half"></i> Sakit</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 flex-nowrap gap-2">
                        <button type="button" class="btn btn-light text-muted flex-fill" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Batal</button>
                        <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-check2-circle"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('partials.change-password-modal', [
        'action' => route('petugas.password.update'),
        'roleLabel' => 'Petugas Kelas',
    ])

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('chartPetugas7Hari');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chart7->pluck('label')->values()),
                    datasets: [
                        { label: 'Sakit', data: @json($chart7->pluck('s')->values()), backgroundColor: '#f59e0b', borderRadius: 4 },
                        { label: 'Izin', data: @json($chart7->pluck('i')->values()), backgroundColor: '#0284c7', borderRadius: 4 },
                        { label: 'Alpha', data: @json($chart7->pluck('a')->values()), backgroundColor: '#dc2626', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 14 }
                        }
                    }
                }
            });
        });
    </script>
    @include('partials.pwa-register')
</body>
</html>