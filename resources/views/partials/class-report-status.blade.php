@php
    $statuses = collect($statusPelaporanKelas ?? []);
    $belumLapor = $statuses->where('status', 'belum_lapor');
    $sudahLaporCount = $statuses->where('status', '!=', 'belum_lapor')->count();
@endphp

@if($statuses->isNotEmpty())
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="fw-bold small text-dark">
                <i class="bi bi-clipboard2-pulse text-primary me-1"></i>
                Status Pelaporan Absensi Kelas ({{ $tanggalLabel ?? date('d/m/Y') }})
            </div>
            <div class="d-flex gap-2 align-items-center flex-wrap small">
                <span class="badge bg-success-subtle text-success border border-success-subtle">
                    Sudah Lapor: {{ $sudahLaporCount }}
                </span>
                @if($belumLapor->count() > 0)
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                        Belum Lapor: {{ $belumLapor->count() }}
                    </span>
                @endif
            </div>
        </div>
        <div class="d-flex flex-wrap gap-1">
            @foreach($statuses as $st)
                @if($st['status'] === 'belum_lapor')
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" title="Belum melaporkan catatan absensi">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $st['kelas'] }} &bull; Belum Lapor
                    </span>
                @elseif($st['status'] === 'nihil')
                    <span class="badge bg-success-subtle text-success border border-success-subtle" title="Sudah lapor: Hadir Semua (Nihil)">
                        <i class="bi bi-check2-all me-1"></i>{{ $st['kelas'] }} &bull; Nihil
                    </span>
                @else
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" title="{{ $st['label'] }}">
                        <i class="bi bi-check-circle-fill me-1"></i>{{ $st['kelas'] }} ({{ $st['count'] }})
                    </span>
                @endif
            @endforeach
        </div>
    </div>
</div>
@endif
