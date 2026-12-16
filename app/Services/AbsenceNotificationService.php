<?php

namespace App\Services;

use App\Models\Absen;
use App\Models\LaporanAbsen;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AbsenceNotificationService
{
    /**
     * Hitung daftar notifikasi ketidakhadiran untuk kelas-kelas tertentu pada periode [awal, akhir].
     *
     * Kriteria:
     * 1. Tidak masuk tanpa keterangan (Alpha / 'A') >= 3 hari berturut-turut.
     * 2. Keterangan Izin ('I') atau Sakit ('S') lebih dari 3 kali (> 3).
     */
    public function getNotifications(array $classes, string $awal, string $akhir): array
    {
        if (empty($classes)) {
            return [
                'alphaBerturut'     => collect(),
                'izinSakitBerlebih' => collect(),
                'totalAlerts'       => 0,
            ];
        }

        $students = Siswa::whereIn('kelas', $classes)
            ->select('nis', 'nama', 'kelas')
            ->get()
            ->keyBy('nis');

        if ($students->isEmpty()) {
            return [
                'alphaBerturut'     => collect(),
                'izinSakitBerlebih' => collect(),
                'totalAlerts'       => 0,
            ];
        }

        $records = Absen::whereIn('kelas', $classes)
            ->whereBetween(DB::raw('DATE(created_at)'), [$awal, $akhir])
            ->select('nis', 'kelas', 'ket', 'tgl', 'created_at')
            ->orderBy('nis', 'asc')
            ->orderBy(DB::raw('DATE(created_at)'), 'asc')
            ->get();

        $byStudent = $records->groupBy('nis');
        $alphaBerturut = collect();
        $izinSakitBerlebih = collect();

        foreach ($byStudent as $nis => $items) {
            $student = $students->get($nis);
            if (!$student) {
                continue;
            }

            $totalS = 0;
            $totalI = 0;
            $dailyStatuses = [];

            foreach ($items as $item) {
                if ($item->ket === 'S') {
                    $totalS++;
                } elseif ($item->ket === 'I') {
                    $totalI++;
                }

                $dateStr = $this->resolveDate($item->tgl, $item->created_at);
                if ($dateStr !== null) {
                    $dailyStatuses[$dateStr] = $item->ket;
                }
            }

            if (($totalS + $totalI) > 3) {
                $izinSakitBerlebih->push([
                    'nis'      => $student->nis,
                    'nama'     => $student->nama,
                    'kelas'    => $student->kelas,
                    'total_s'  => $totalS,
                    'total_i'  => $totalI,
                    'total_si' => $totalS + $totalI,
                ]);
            }

            ksort($dailyStatuses);
            $streakInfo = $this->findMaxAlphaStreak($dailyStatuses);
            if ($streakInfo['max_streak'] >= 3) {
                $alphaBerturut->push([
                    'nis'        => $student->nis,
                    'nama'       => $student->nama,
                    'kelas'      => $student->kelas,
                    'streak'     => $streakInfo['max_streak'],
                    'start_date' => $streakInfo['start_date'],
                    'end_date'   => $streakInfo['end_date'],
                ]);
            }
        }

        $alphaBerturut = $alphaBerturut
            ->sortByDesc('streak')
            ->values();

        $izinSakitBerlebih = $izinSakitBerlebih
            ->sortByDesc('total_si')
            ->values();

        return [
            'alphaBerturut'     => $alphaBerturut,
            'izinSakitBerlebih' => $izinSakitBerlebih,
            'totalAlerts'       => $alphaBerturut->count() + $izinSakitBerlebih->count(),
        ];
    }

    private function resolveDate(?string $tgl, $createdAt): ?string
    {
        if ($tgl) {
            $parsed = \DateTime::createFromFormat('d/m/Y', trim($tgl));
            if ($parsed && $parsed->format('d/m/Y') === trim($tgl)) {
                return $parsed->format('Y-m-d');
            }
        }

        if ($createdAt) {
            return Carbon::parse($createdAt)->format('Y-m-d');
        }

        return null;
    }

    /**
     * Hitung streak Alpha ('A') terpanjang pada map [Y-m-d => ket].
     * Jeda akhir pekan (Sabtu/Minggu) tanpa catatan lain tetap dianggap berurutan.
     */
    private function findMaxAlphaStreak(array $dailyStatuses): array
    {
        $maxStreak = 0;
        $bestStart = null;
        $bestEnd = null;

        $currentStreak = 0;
        $currentStart = null;
        $prevAlphaDate = null;

        foreach ($dailyStatuses as $dateStr => $ket) {
            if ($ket !== 'A') {
                $currentStreak = 0;
                $currentStart = null;
                $prevAlphaDate = null;
                continue;
            }

            $currentDate = Carbon::createFromFormat('Y-m-d', $dateStr)->startOfDay();
            $isConsecutive = false;

            if ($prevAlphaDate !== null) {
                $diffDays = $prevAlphaDate->diffInDays($currentDate);
                if ($diffDays === 1) {
                    $isConsecutive = true;
                } elseif ($diffDays > 1 && $diffDays <= 3) {
                    // Anggap berurutan jika seluruh hari di antara dua tanggal Alpha adalah akhir pekan (Sabtu/Minggu)
                    $allWeekend = true;
                    $cursor = $prevAlphaDate->copy()->addDay();
                    while ($cursor->lt($currentDate)) {
                        if (!$cursor->isWeekend()) {
                            $allWeekend = false;
                            break;
                        }
                        $cursor->addDay();
                    }
                    $isConsecutive = $allWeekend;
                }
            }

            if ($isConsecutive) {
                $currentStreak++;
            } else {
                $currentStreak = 1;
                $currentStart = $dateStr;
            }

            $prevAlphaDate = $currentDate;

            if ($currentStreak > $maxStreak) {
                $maxStreak = $currentStreak;
                $bestStart = $currentStart;
                $bestEnd = $dateStr;
            }
        }

        return [
            'max_streak' => $maxStreak,
            'start_date' => $bestStart ? Carbon::createFromFormat('Y-m-d', $bestStart)->format('d/m/Y') : null,
            'end_date'   => $bestEnd ? Carbon::createFromFormat('Y-m-d', $bestEnd)->format('d/m/Y') : null,
        ];
    }

    /**
     * Ambil status pelaporan absensi per kelas pada tanggal tertentu (Y-m-d).
     * Status: 'ada_absen' | 'nihil' | 'belum_lapor'
     */
    public function getClassReportStatuses(array $classes, string $tanggalYmd): \Illuminate\Support\Collection
    {
        if (empty($classes)) {
            return collect();
        }

        $tglDmy = Carbon::createFromFormat('Y-m-d', $tanggalYmd)->format('d/m/Y');

        $absenCounts = Absen::whereIn('kelas', $classes)
            ->where('tgl', $tglDmy)
            ->select('kelas', DB::raw('COUNT(*) as total'))
            ->groupBy('kelas')
            ->pluck('total', 'kelas');

        $nihilReports = LaporanAbsen::whereIn('kelas', $classes)
            ->where('tanggal', $tanggalYmd)
            ->get()
            ->keyBy('kelas');

        return collect($classes)->map(function ($kelas) use ($absenCounts, $nihilReports) {
            $count = (int) ($absenCounts[$kelas] ?? 0);
            if ($count > 0) {
                return [
                    'kelas'  => $kelas,
                    'status' => 'ada_absen',
                    'label'  => "Sudah Lapor ({$count} tidak hadir)",
                    'count'  => $count,
                ];
            }

            if ($nihilReports->has($kelas)) {
                return [
                    'kelas'  => $kelas,
                    'status' => 'nihil',
                    'label'  => 'Sudah Lapor (Nihil)',
                    'count'  => 0,
                ];
            }

            return [
                'kelas'  => $kelas,
                'status' => 'belum_lapor',
                'label'  => 'Belum Lapor',
                'count'  => 0,
            ];
        });
    }
}
