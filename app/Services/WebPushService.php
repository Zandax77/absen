<?php

namespace App\Services;

use App\Models\Bk;
use App\Models\PushSubscription;
use App\Models\Siswa;
use App\Models\Wali;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    private const KET_LABELS = [
        'A' => 'Alpha',
        'I' => 'Izin',
        'S' => 'Sakit',
    ];

    /**
     * Kirim notifikasi Web Push ke Wali Kelas dan Guru BK saat ada catatan ketidakhadiran baru.
     */
    public function notifyClassAbsence(string $kelas, string $nis, string $ket, string $tgl, string $actorRole = 'petugas'): void
    {
        $namaSiswa = Siswa::where('nis', $nis)->value('nama') ?: $nis;
        $ketLabel = self::KET_LABELS[$ket] ?? $ket;

        $title = "Absensi {$kelas}: {$namaSiswa} ({$ketLabel})";
        $body = "{$namaSiswa} ({$kelas}) tercatat {$ketLabel} pada {$tgl}.";

        // Cek apakah siswa memenuhi kriteria peringatan (Alpha >= 3 berturut-turut atau Izin/Sakit > 3)
        try {
            $akhir = Carbon::now('Asia/Jakarta')->format('Y-m-d');
            $awal = Carbon::now('Asia/Jakarta')->subDays(30)->format('Y-m-d');
            $alerts = app(AbsenceNotificationService::class)->getNotifications([$kelas], $awal, $akhir);

            $alphaMatch = $alerts['alphaBerturut']->firstWhere('nis', $nis);
            $siMatch = $alerts['izinSakitBerlebih']->firstWhere('nis', $nis);

            if ($alphaMatch) {
                $title = "Peringatan Alpha {$kelas}: {$namaSiswa}";
                $body = "{$namaSiswa} tercatat Alpha {$alphaMatch['streak']} hari berturut-turut ({$alphaMatch['start_date']} - {$alphaMatch['end_date']}).";
            } elseif ($siMatch) {
                $title = "Peringatan Izin/Sakit {$kelas}: {$namaSiswa}";
                $body = "{$namaSiswa} tercatat Izin/Sakit {$siMatch['total_si']} kali (S: {$siMatch['total_s']}, I: {$siMatch['total_i']}) dalam 30 hari terakhir.";
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal memeriksa kriteria peringatan Web Push: ' . $e->getMessage());
        }

        $this->dispatchToClassStakeholders($kelas, $title, $body, $actorRole, "absen-{$kelas}-{$nis}");
    }

    /**
     * Kirim notifikasi Web Push saat petugas kelas melaporkan Nihil (Hadir Semua).
     */
    public function notifyClassNihil(string $kelas, string $tgl): void
    {
        $title = "Laporan Kehadiran {$kelas} (Nihil)";
        $body = "Petugas kelas {$kelas} melaporkan seluruh siswa hadir pada {$tgl}.";

        $this->dispatchToClassStakeholders($kelas, $title, $body, 'petugas', "nihil-{$kelas}-{$tgl}");
    }

    /**
     * Kirim push ke perangkat tertentu milik subscriber yang sedang login (mis. tombol Uji Notifikasi).
     */
    public function sendTestToSubscriber(string $subscriberType, int $subscriberId): int
    {
        $subscriptions = PushSubscription::where('subscriber_type', $subscriberType)
            ->where('subscriber_id', $subscriberId)
            ->get();

        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $url = $subscriberType === 'bk' ? url('infoBk') : url('infoWali');

        return $this->sendToSubscriptions(
            $subscriptions,
            'Notifikasi Absensi Aktif',
            'Perangkat ini siap menerima pemberitahuan ketidakhadiran siswa.',
            $url,
            'test-notification'
        );
    }

    private function dispatchToClassStakeholders(string $kelas, string $title, string $body, string $actorRole, string $tag): void
    {
        if ($actorRole !== 'wali') {
            $waliIds = Wali::where('kelas', $kelas)->pluck('id');
            if ($waliIds->isNotEmpty()) {
                $waliSubs = PushSubscription::where('subscriber_type', 'wali')
                    ->whereIn('subscriber_id', $waliIds)
                    ->get();
                $this->sendToSubscriptions($waliSubs, $title, $body, url('infoWali'), $tag);
            }
        }

        if ($actorRole !== 'bk') {
            $bkIds = Bk::all()
                ->filter(fn (Bk $bk) => empty($bk->kelas_list) || in_array($kelas, $bk->kelas_list, true))
                ->pluck('id');

            if ($bkIds->isNotEmpty()) {
                $bkSubs = PushSubscription::where('subscriber_type', 'bk')
                    ->whereIn('subscriber_id', $bkIds)
                    ->get();
                $this->sendToSubscriptions($bkSubs, $title, $body, url('infoBk'), $tag);
            }
        }
    }

    private function sendToSubscriptions(Collection $subscriptions, string $title, string $body, string $url, ?string $tag = null): int
    {
        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $publicKey = (string) config('services.webpush.public_key');
        $privateKey = (string) config('services.webpush.private_key');
        $subject = (string) config('services.webpush.subject', 'mailto:admin@sekolah.sch.id');

        if ($publicKey === '' || $privateKey === '') {
            return 0;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => $subject,
                    'publicKey' => $publicKey,
                    'privateKey' => $privateKey,
                ],
            ]);

            $payload = json_encode([
                'title' => $title,
                'body' => $body,
                'url' => $url,
                'icon' => asset('images/logo_smk6.png'),
                'tag' => $tag ?: 'absensi-notif',
            ], JSON_UNESCAPED_UNICODE);

            $endpointToId = [];
            foreach ($subscriptions as $sub) {
                $endpointToId[$sub->endpoint] = $sub->id;
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding ?: 'aesgcm',
                    ]),
                    $payload
                );
            }

            $sentCount = 0;
            $expiredIds = [];
            foreach ($webPush->flush() as $report) {
                $endpoint = $report->getEndpoint();
                if ($report->isSuccess()) {
                    $sentCount++;
                } elseif ($report->isSubscriptionExpired() && isset($endpointToId[$endpoint])) {
                    $expiredIds[] = $endpointToId[$endpoint];
                } else {
                    Log::warning('Web Push gagal dikirim: ' . $report->getReason());
                }
            }

            if (!empty($expiredIds)) {
                PushSubscription::whereIn('id', $expiredIds)->delete();
            }

            return $sentCount;
        } catch (\Throwable $e) {
            Log::warning('Web Push error: ' . $e->getMessage());
            return 0;
        }
    }
}
