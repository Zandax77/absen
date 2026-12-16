@php
    $alphaList = $notifications['alphaBerturut'] ?? collect();
    $siList = $notifications['izinSakitBerlebih'] ?? collect();
    $totalAlerts = (int) ($notifications['totalAlerts'] ?? 0);
    $showKelas = $showKelas ?? false;
@endphp

@if($totalAlerts > 0)
<div class="card card-custom border-0 shadow-sm mb-4 overflow-hidden" id="panelNotifikasiAbsensi">
    <div class="card-header bg-danger bg-opacity-10 border-bottom border-danger border-opacity-25 py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger rounded-pill px-2 py-1">
                <i class="bi bi-bell-fill"></i> {{ $totalAlerts }}
            </span>
            <div>
                <h6 class="fw-bold text-danger mb-0">Notifikasi Perhatian Khusus Siswa</h6>
                <small class="text-muted">Periode: {{ date('d/m/Y', strtotime($awal)) }} - {{ date('d/m/Y', strtotime($akhir)) }}</small>
            </div>
        </div>
        <button class="btn btn-sm btn-outline-danger fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNotifikasiAbsensi" aria-expanded="true" aria-controls="collapseNotifikasiAbsensi">
            <i class="bi bi-chevron-down me-1"></i> Rincian
        </button>
    </div>

    <div class="collapse show" id="collapseNotifikasiAbsensi">
        <div class="card-body p-3 p-sm-4">
            <div class="row g-3">
                @if($alphaList->count() > 0)
                    <div class="col-12 {{ $siList->count() > 0 ? 'col-lg-6' : '' }}">
                        <div class="p-3 rounded-3 border border-danger border-opacity-25 bg-danger bg-opacity-10 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-danger small text-uppercase">
                                    <i class="bi bi-x-octagon-fill me-1"></i> Alpha &ge; 3 Hari Berturut-turut
                                </span>
                                <span class="badge bg-danger">{{ $alphaList->count() }} Siswa</span>
                            </div>
                            <div class="list-group list-group-flush rounded-2 overflow-hidden">
                                @foreach($alphaList as $item)
                                    <div class="list-group-item d-flex justify-content-between align-items-start gap-2 py-2 px-3">
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ $item['nama'] }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                @if($showKelas)
                                                    <span class="badge bg-primary bg-opacity-10 text-primary me-1">{{ $item['kelas'] }}</span>
                                                @endif
                                                {{ $item['start_date'] }} &ndash; {{ $item['end_date'] }}
                                            </div>
                                        </div>
                                        <span class="badge bg-danger flex-shrink-0">{{ $item['streak'] }} hari berturut</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if($siList->count() > 0)
                    <div class="col-12 {{ $alphaList->count() > 0 ? 'col-lg-6' : '' }}">
                        <div class="p-3 rounded-3 border border-warning border-opacity-50 bg-warning bg-opacity-10 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark small text-uppercase">
                                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Izin / Sakit &gt; 3 Kali
                                </span>
                                <span class="badge bg-warning text-dark">{{ $siList->count() }} Siswa</span>
                            </div>
                            <div class="list-group list-group-flush rounded-2 overflow-hidden">
                                @foreach($siList as $item)
                                    <div class="list-group-item d-flex justify-content-between align-items-start gap-2 py-2 px-3">
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ $item['nama'] }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                @if($showKelas)
                                                    <span class="badge bg-primary bg-opacity-10 text-primary me-1">{{ $item['kelas'] }}</span>
                                                @endif
                                                Sakit: <strong>{{ $item['total_s'] }}</strong> &bull; Izin: <strong>{{ $item['total_i'] }}</strong>
                                            </div>
                                        </div>
                                        <span class="badge bg-warning text-dark flex-shrink-0">{{ $item['total_si'] }}x</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
