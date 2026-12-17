<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\Bk;
use App\Models\LaporanAbsen;
use App\Models\Siswa;
use App\Services\AbsenceNotificationService;
use App\Services\AbsenEvidenceService;
use App\Services\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BkController extends Controller
{
    public function loginForm(Request $request)
    {
        if ($request->session()->has('bk_id')) {
            return redirect('infoBk');
        }
        return view('bk.login');
    }

    public function login(Request $request)
    {
        $kode = trim((string) $request->kode);
        $sandi = (string) $request->sandi;

        $bk = Bk::where('kode', $kode)->first();
        $authenticated = false;

        if ($bk) {
            if (Hash::check($sandi, $bk->sandi)) {
                $authenticated = true;
            } elseif ($bk->sandi === $sandi) {
                $authenticated = true;
                $bk->update(['sandi' => Hash::make($sandi)]);
            }
        }

        if (!$authenticated) {
            return redirect('bk')->with('error', 'Kode pengguna atau kata sandi Guru BK salah.');
        }

        $request->session()->put([
            'bk_id'   => $bk->id,
            'bk_nama' => $bk->nama,
            'bk_kode' => $bk->kode,
        ]);

        return redirect('infoBk');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['bk_id', 'bk_nama', 'bk_kode']);
        return redirect('/');
    }

    private function getAllowedClasses(Bk $bk): array
    {
        $assigned = $bk->kelas_list;
        if (!empty($assigned)) {
            return $assigned;
        }

        return Siswa::select('kelas')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas', 'asc')
            ->pluck('kelas')
            ->toArray();
    }

    public function dashboard(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $bkId = $request->session()->get('bk_id');
        $bk = $bkId ? Bk::find($bkId) : null;
        if (!$bk) {
            $request->session()->forget(['bk_id', 'bk_nama', 'bk_kode']);
            return redirect('bk');
        }

        $allowedClasses = $this->getAllowedClasses($bk);
        $selectedKelas = trim((string) $request->query('kelas', ''));
        if ($selectedKelas !== '' && !in_array($selectedKelas, $allowedClasses, true)) {
            $selectedKelas = '';
        }

        $filterClasses = $selectedKelas !== '' ? [$selectedKelas] : $allowedClasses;

        $defaultAwal = date('Y-m-01');
        $defaultAkhir = date('Y-m-d');
        $validDate = static function ($value) {
            $d = \DateTime::createFromFormat('Y-m-d', (string) $value);
            return $d && $d->format('Y-m-d') === $value;
        };

        $tglInput = $request->query('tgl', date('Y-m-d'));
        $tanggal = $validDate($tglInput) ? $tglInput : date('Y-m-d');
        $tanggalFormatted = date('d/m/Y', strtotime($tanggal));

        $awalInput = $request->query('awal', $defaultAwal);
        $akhirInput = $request->query('akhir', $defaultAkhir);
        $awal = $validDate($awalInput) ? $awalInput : $defaultAwal;
        $akhir = $validDate($akhirInput) ? $akhirInput : $defaultAkhir;
        if ($awal > $akhir) {
            [$awal, $akhir] = [$akhir, $awal];
        }

        $absenHariIni = empty($filterClasses)
            ? collect()
            : Absen::whereIn('absens.kelas', $filterClasses)
                ->where('absens.tgl', $tanggalFormatted)
                ->join('siswas', 'siswas.nis', '=', 'absens.nis')
                ->select(
                    'absens.id',
                    'siswas.nama',
                    'siswas.nis',
                    'absens.kelas',
                    'absens.ket',
                    'absens.opr',
                    'absens.bukti_izin',
                    'absens.alasan_perubahan',
                    'absens.bukti_perubahan'
                )
                ->orderBy('absens.kelas', 'asc')
                ->orderBy('siswas.nama', 'asc')
                ->get();

        $siswaList = empty($allowedClasses)
            ? collect()
            : Siswa::whereIn('kelas', $allowedClasses)
                ->orderBy('kelas', 'asc')
                ->orderBy('nama', 'asc')
                ->get()
                ->map(function ($s) {
                    return [
                        'nis'  => $s->nis,
                        'nama' => $s->nama . ' (' . $s->kelas . ')',
                    ];
                });

        $monitoringSiswa = empty($filterClasses)
            ? collect()
            : Siswa::whereIn('siswas.kelas', $filterClasses)
                ->leftJoin('absens', function ($join) use ($awal, $akhir, $filterClasses) {
                    $join->on('siswas.nis', '=', 'absens.nis')
                        ->whereIn('absens.kelas', $filterClasses)
                        ->whereBetween(DB::raw('DATE(absens.created_at)'), [$awal, $akhir]);
                })
                ->select(
                    'siswas.nis',
                    'siswas.nama',
                    'siswas.kelas',
                    DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'S' THEN 1 ELSE 0 END), 0) as total_s"),
                    DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'I' THEN 1 ELSE 0 END), 0) as total_i"),
                    DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'A' THEN 1 ELSE 0 END), 0) as total_a")
                )
                ->groupBy('siswas.nis', 'siswas.nama', 'siswas.kelas')
                ->orderByRaw("(COALESCE(SUM(CASE WHEN absens.ket IN ('S','I','A') THEN 1 ELSE 0 END), 0)) DESC")
                ->orderBy('siswas.kelas', 'asc')
                ->orderBy('siswas.nama', 'asc')
                ->get();

        $rekapPerKelas = empty($filterClasses)
            ? collect()
            : Absen::whereIn('kelas', $filterClasses)
                ->whereBetween(DB::raw('DATE(created_at)'), [$awal, $akhir])
                ->select(
                    'kelas',
                    DB::raw("COALESCE(SUM(CASE WHEN ket = 'S' THEN 1 ELSE 0 END), 0) as total_s"),
                    DB::raw("COALESCE(SUM(CASE WHEN ket = 'I' THEN 1 ELSE 0 END), 0) as total_i"),
                    DB::raw("COALESCE(SUM(CASE WHEN ket = 'A' THEN 1 ELSE 0 END), 0) as total_a")
                )
                ->groupBy('kelas')
                ->orderBy('kelas', 'asc')
                ->get();

        $trenHarian = empty($filterClasses)
            ? collect()
            : Absen::whereIn('kelas', $filterClasses)
                ->whereBetween(DB::raw('DATE(created_at)'), [$awal, $akhir])
                ->select(
                    DB::raw('DATE(created_at) as tanggal'),
                    DB::raw("COALESCE(SUM(CASE WHEN ket = 'S' THEN 1 ELSE 0 END), 0) as total_s"),
                    DB::raw("COALESCE(SUM(CASE WHEN ket = 'I' THEN 1 ELSE 0 END), 0) as total_i"),
                    DB::raw("COALESCE(SUM(CASE WHEN ket = 'A' THEN 1 ELSE 0 END), 0) as total_a")
                )
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('tanggal', 'asc')
                ->get();

        $notifService = app(AbsenceNotificationService::class);
        $notifications = $notifService->getNotifications($filterClasses, $awal, $akhir);
        $statusPelaporanKelas = $notifService->getClassReportStatuses($filterClasses, $tanggal);

        return view('bk.dashboard', compact(
            'bk',
            'allowedClasses',
            'selectedKelas',
            'tanggal',
            'tanggalFormatted',
            'awal',
            'akhir',
            'absenHariIni',
            'siswaList',
            'monitoringSiswa',
            'rekapPerKelas',
            'trenHarian',
            'notifications',
            'statusPelaporanKelas'
        ));
    }

    public function simpanAbsen(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $bkId = $request->session()->get('bk_id');
        $bk = $bkId ? Bk::find($bkId) : null;
        if (!$bk) {
            return redirect('bk');
        }

        $request->validate([
            'nis'        => 'required|string',
            'ket'        => 'required|in:A,I,S',
            'tgl'        => 'nullable|date_format:Y-m-d',
            'bukti_izin' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ], [
            'bukti_izin.mimes' => 'Bukti surat izin harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_izin.max'   => 'Ukuran bukti surat izin maksimal 2MB.',
        ]);

        $tglYmd = $request->input('tgl') ?: date('Y-m-d');
        $tglFormatted = date('d/m/Y', strtotime($tglYmd));

        $allowedClasses = $this->getAllowedClasses($bk);
        $siswa = Siswa::where('nis', $request->nis)->whereIn('kelas', $allowedClasses)->first();
        if (!$siswa) {
            return redirect('infoBk?tgl=' . urlencode($tglYmd))->with('error', 'Siswa tidak ditemukan di kelas binaan Anda.');
        }

        $exists = Absen::where('nis', $siswa->nis)->where('tgl', $tglFormatted)->exists();
        if ($exists) {
            return redirect('infoBk?tgl=' . urlencode($tglYmd))->with('error', "Siswa \"{$siswa->nama}\" sudah tercatat tidak hadir pada tanggal {$tglFormatted}.");
        }

        $buktiIzinPath = null;
        if ($request->ket === 'I' && $request->hasFile('bukti_izin')) {
            $buktiIzinPath = app(AbsenEvidenceService::class)->storeFile($request->file('bukti_izin'), 'izin');
        }

        $absen = new Absen([
            'tgl'        => $tglFormatted,
            'kelas'      => $siswa->kelas,
            'nis'        => $siswa->nis,
            'ket'        => $request->ket,
            'opr'        => $bk->nama . ' (BK)',
            'bukti_izin' => $buktiIzinPath,
        ]);
        $absen->created_at = $tglYmd . ' ' . date('H:i:s');
        $absen->updated_at = now();
        $absen->save();

        LaporanAbsen::where('kelas', $siswa->kelas)->where('tanggal', $tglYmd)->delete();

        app(WebPushService::class)->notifyClassAbsence($siswa->kelas, $siswa->nis, $request->ket, $tglFormatted, 'bk');

        return redirect('infoBk?tgl=' . urlencode($tglYmd))->with('success', "Ketidakhadiran \"{$siswa->nama}\" ({$tglFormatted}) berhasil dicatat.");
    }

    public function updateAbsen(Request $request, $id)
    {
        $bkId = $request->session()->get('bk_id');
        $bk = $bkId ? Bk::find($bkId) : null;
        if (!$bk) {
            return redirect('bk');
        }

        $request->validate([
            'ket'              => 'required|in:A,I,S',
            'tgl'              => 'nullable|date_format:Y-m-d',
            'alasan_perubahan' => 'nullable|string|max:1000',
            'bukti_izin'       => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
            'bukti_perubahan'  => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ], [
            'bukti_izin.mimes'      => 'Bukti surat izin harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_izin.max'        => 'Ukuran bukti surat izin maksimal 2MB.',
            'bukti_perubahan.mimes' => 'Bukti alasan perubahan harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_perubahan.max'   => 'Ukuran bukti alasan perubahan maksimal 2MB.',
        ]);

        $allowedClasses = $this->getAllowedClasses($bk);
        $absen = Absen::where('id', $id)
            ->whereIn('kelas', $allowedClasses)
            ->first();

        if ($absen) {
            $evidenceService = app(AbsenEvidenceService::class);
            $updates = ['ket' => $request->ket];

            if ($request->filled('alasan_perubahan')) {
                $updates['alasan_perubahan'] = trim((string) $request->alasan_perubahan);
            }

            if ($request->ket === 'I' && $request->hasFile('bukti_izin')) {
                $evidenceService->deleteFile($absen->bukti_izin);
                $updates['bukti_izin'] = $evidenceService->storeFile($request->file('bukti_izin'), 'izin');
            }

            if ($request->hasFile('bukti_perubahan')) {
                $evidenceService->deleteFile($absen->bukti_perubahan);
                $updates['bukti_perubahan'] = $evidenceService->storeFile($request->file('bukti_perubahan'), 'ubah');
            }

            $absen->update($updates);
        }

        $redirectUrl = $request->filled('tgl') ? 'infoBk?tgl=' . urlencode($request->tgl) : 'infoBk';
        return redirect($redirectUrl)->with('success', 'Keterangan absensi siswa berhasil diperbarui.');
    }

    public function hapusAbsen(Request $request, $id)
    {
        $bkId = $request->session()->get('bk_id');
        $bk = $bkId ? Bk::find($bkId) : null;
        if (!$bk) {
            return redirect('bk');
        }

        $allowedClasses = $this->getAllowedClasses($bk);
        $absen = Absen::where('id', $id)
            ->whereIn('kelas', $allowedClasses)
            ->first();

        if ($absen) {
            $evidenceService = app(AbsenEvidenceService::class);
            $evidenceService->deleteFile($absen->bukti_izin);
            $evidenceService->deleteFile($absen->bukti_perubahan);
            $absen->delete();
        }

        $tgl = $request->query('tgl');
        $redirectUrl = $tgl ? 'infoBk?tgl=' . urlencode($tgl) : 'infoBk';
        return redirect($redirectUrl)->with('success', 'Data ketidakhadiran siswa berhasil dihapus.');
    }

    /**
     * Ubah kata sandi akun Guru BK yang sedang login
     */
    public function updatePassword(Request $request)
    {
        $bkId = $request->session()->get('bk_id');
        $bk = $bkId ? Bk::find($bkId) : null;
        if (!$bk) {
            $request->session()->forget(['bk_id', 'bk_nama', 'bk_kode']);
            return redirect('bk');
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required'     => 'Kata sandi baru wajib diisi.',
            'new_password.min'          => 'Kata sandi baru minimal terdiri dari 6 karakter.',
            'new_password.confirmed'    => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->with('open_password_modal', true);
        }

        if (!Hash::check((string) $request->current_password, $bk->sandi)) {
            return back()
                ->with('password_error', 'Kata sandi saat ini tidak sesuai!')
                ->with('open_password_modal', true);
        }

        $bk->update([
            'sandi' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Kata sandi Guru BK berhasil diubah!');
    }
}
