<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Petugas;
use App\Models\Absen;
use App\Models\Wali;
use App\Models\Bk;
use App\Models\LaporanAbsen;
use App\Services\AbsenceNotificationService;
use App\Services\AbsenEvidenceService;
use App\Services\WebPushService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;



class Kendali extends Controller
{
    public function index(Request $request){
        return view('landing');
    }

    public function info(){
        return view('info');
    }

    public function loginKelas(){
        return view('loginKelas');
    }

    public function logout(Request $request){
        $request->session()->flush();
        return redirect('/');
    }

    public function prosesLoginKelas(Request $request){
        $user = $request->kode;
        $pass = $request->sandi;

        $petugas = Petugas::where('kode', $user)->where('status','disetujui')->first();
        if ($petugas && Hash::check($pass, $petugas->sandi)) {
            $request->session()->put('portal_role', 'petugas');
            $request->session()->put('petugas_id', $petugas->id);
            $request->session()->put('opr', $petugas->nama);
            $request->session()->put('kelas', $petugas->kelas);
            return redirect('absenKelas');
        } else {
            return view('gagalLogin');
        }

    }

    public function regPetugasKelas(){
        $data = Siswa::select('kelas')->groupby('kelas')->get();
        return view('regPetugasKelas',['kelas'=>$data]);
    }

    public function cekKodeAkun(Request $request){
        $type = $request->query('type', 'petugas');
        $kode = trim((string) $request->query('kode', ''));

        if ($kode === '') {
            return response()->json(['available' => true, 'message' => '']);
        }

        $exists = $type === 'wali'
            ? Wali::where('kode', $kode)->exists()
            : Petugas::where('kode', $kode)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists
                ? 'Kode "' . $kode . '" sudah digunakan. Silakan ganti dengan kode lain.'
                : 'Kode tersedia.',
        ]);
    }

    public function simpanPetugasKelas(Request $request){
        $request->merge(['kode' => trim((string) $request->kode)]);
        $request->validate([
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'kode'  => 'required|string|max:100|unique:petugas,kode',
            'sandi' => 'required|string|min:1',
        ], [
            'kode.unique' => 'Kode pengguna "' . $request->kode . '" sudah terdaftar. Silakan ganti dengan kode lain.',
            'kode.required' => 'Kode pengguna wajib diisi.',
        ]);

        $nama = $request->nama;
        $kelas = $request->kelas;
        $kode = $request->kode;
        $sandi = Hash::make($request->sandi);

        Petugas::create([
            'nama'=>$nama,
            'kelas'=>$kelas,
            'kode'=>$kode,
            'sandi'=>$sandi,
            'status'=>'menunggu'
        ]);
        return view('hasilRegPetugasKelas');
    }

    public function operator(){
        return redirect(url('admin') . '?tab=petugas');
    }

    public function setujuiUser($kode){
        Petugas::where('kode', $kode)->update(['status' => 'disetujui']);
        return redirect(url('admin') . '?tab=petugas')->with('success', 'Akun petugas berhasil disetujui!');
    }

    public function blokirUser($kode){
        Petugas::where('kode', $kode)->update(['status' => 'menunggu']);
        return redirect(url('admin') . '?tab=petugas')->with('success', 'Akun petugas berhasil ditangguhkan!');
    }

    public function hapusUser($kode){
        Petugas::where('kode', $kode)->delete();
        return redirect(url('admin') . '?tab=petugas')->with('success', 'Akun petugas berhasil dihapus!');
    }



    private function hasPortalSession(Request $request, string $expectedRole): bool
    {
        $opr = $request->session()->get('opr');
        $kelas = $request->session()->get('kelas');
        if (!$opr || !$kelas) {
            return false;
        }

        $role = $request->session()->get('portal_role');
        if ($role !== null && $role !== $expectedRole) {
            return false;
        }

        return true;
    }

    public function absenKelas(Request $request){
        date_default_timezone_set('Asia/Jakarta');
        if (!$this->hasPortalSession($request, 'petugas')) {
            return redirect('loginKelas');
        }

        $kelas = $request->session()->get('kelas');
        $data = Siswa::where('kelas', $kelas)->get();
        $tgl = date('d/m/Y');
        $tanggalYmd = date('Y-m-d');
        $absen = Absen::where('tgl', $tgl)->where('absens.kelas', $kelas)
            ->join('siswas', 'siswas.nis', '=', 'absens.nis')
            ->select('siswas.nama', 'absens.ket')
            ->get();
        $sudahLaporNihil = LaporanAbsen::where('kelas', $kelas)
            ->where('tanggal', $tanggalYmd)
            ->exists();

        $start7 = date('Y-m-d', strtotime('-6 days'));
        $raw7Hari = Absen::where('kelas', $kelas)
            ->whereBetween(DB::raw('DATE(created_at)'), [$start7, $tanggalYmd])
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw("COALESCE(SUM(CASE WHEN ket = 'S' THEN 1 ELSE 0 END), 0) as total_s"),
                DB::raw("COALESCE(SUM(CASE WHEN ket = 'I' THEN 1 ELSE 0 END), 0) as total_i"),
                DB::raw("COALESCE(SUM(CASE WHEN ket = 'A' THEN 1 ELSE 0 END), 0) as total_a")
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy('tanggal');

        $tren7Hari = collect();
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $row = $raw7Hari->get($d);
            $tren7Hari->push([
                'label' => date('d M', strtotime($d)),
                's'     => (int) ($row->total_s ?? 0),
                'i'     => (int) ($row->total_i ?? 0),
                'a'     => (int) ($row->total_a ?? 0),
            ]);
        }

        $siswaSeringAbsen = Absen::where('absens.kelas', $kelas)
            ->whereBetween(DB::raw('DATE(absens.created_at)'), [$start7, $tanggalYmd])
            ->join('siswas', 'siswas.nis', '=', 'absens.nis')
            ->select(
                'siswas.nis',
                'siswas.nama',
                DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'S' THEN 1 ELSE 0 END), 0) as total_s"),
                DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'I' THEN 1 ELSE 0 END), 0) as total_i"),
                DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'A' THEN 1 ELSE 0 END), 0) as total_a"),
                DB::raw('COUNT(*) as total_absen')
            )
            ->groupBy('siswas.nis', 'siswas.nama')
            ->orderByDesc('total_absen')
            ->orderByDesc('total_a')
            ->orderBy('siswas.nama', 'asc')
            ->limit(5)
            ->get();

        return view('absenKelas', [
            'data' => $data,
            'absen' => $absen,
            'sudahLaporNihil' => $sudahLaporNihil,
            'tren7Hari' => $tren7Hari,
            'siswaSeringAbsen' => $siswaSeringAbsen,
        ]);
    }

    public function laporAbsenNihil(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        if (!$this->hasPortalSession($request, 'petugas')) {
            return redirect('loginKelas');
        }

        $kelas = $request->session()->get('kelas');
        $opr = $request->session()->get('opr');
        $tgl = date('d/m/Y');
        $tanggalYmd = date('Y-m-d');

        if (Absen::where('kelas', $kelas)->where('tgl', $tgl)->exists()) {
            return redirect('absenKelas')->with('error', 'Sudah ada catatan siswa tidak hadir hari ini.');
        }

        LaporanAbsen::updateOrCreate(
            ['kelas' => $kelas, 'tanggal' => $tanggalYmd],
            ['tgl' => $tgl, 'status' => 'nihil', 'opr' => $opr]
        );

        app(WebPushService::class)->notifyClassNihil($kelas, $tgl);

        return redirect('absenKelas')->with('success', "Laporan kehadiran kelas {$kelas} (Nihil / Hadir Semua) hari ini berhasil dikirim.");
    }

    public function simpanAbsenKelas(Request $request){
        return $this->storeClassAbsence(
            $request,
            'petugas',
            'loginKelas',
            'absenKelas',
            'Siswa tersebut telah tercatat hari ini. Hubungi Wali Kelas jika perlu perbaikan.'
        );
    }

	public function updateAbsen(Request $request,$id){
        if (!$this->hasPortalSession($request, 'wali')) {
            return redirect('wali');
        }
        $kelas = $request->session()->get('kelas');
        $request->validate([
            'ket' => 'required|in:A,I,S',
            'bukti_izin' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ], [
            'bukti_izin.mimes' => 'Bukti surat izin harus berupa JPG, PNG, WEBP, atau PDF.',
            'bukti_izin.max' => 'Ukuran bukti surat izin maksimal 2MB.',
        ]);

        $absen = Absen::where('id', $id)->where('kelas', $kelas)->first();
        if ($absen) {
            $evidenceService = app(AbsenEvidenceService::class);
            $updates = ['ket' => $request->ket];
            if ($request->ket === 'I' && $request->hasFile('bukti_izin')) {
                $evidenceService->deleteFile($absen->bukti_izin);
                $updates['bukti_izin'] = $evidenceService->storeFile($request->file('bukti_izin'), 'izin');
            }
            $absen->update($updates);
        }

        return redirect('infoWali')->with('success', 'Keterangan absensi siswa berhasil diubah.');
    }

    public function simpanAbsenKelasWali(Request $request){
        return $this->storeClassAbsence(
            $request,
            'wali',
            'wali',
            'infoWali',
            'Siswa tersebut telah tercatat hari ini, periksa kembali untuk perbaikan.'
        );
    }

    private function storeClassAbsence(
        Request $request,
        string $expectedRole,
        string $loginPath,
        string $redirectPath,
        string $duplicateMessage
    ) {
        date_default_timezone_set('Asia/Jakarta');
        if (!$this->hasPortalSession($request, $expectedRole)) {
            return redirect($loginPath);
        }

        $kelas = $request->session()->get('kelas');
        $opr = $request->session()->get('opr');
        $tgl = $request->tgl ?: date('d/m/Y');
        $nis = trim((string) $request->nis);
        $ket = $request->ket;

        if ($nis === '' || !in_array($ket, ['A', 'I', 'S'], true)) {
            return redirect($redirectPath)->with('error', 'Data ketidakhadiran tidak valid.');
        }

        if (!Siswa::where('nis', $nis)->where('kelas', $kelas)->exists()) {
            return redirect($redirectPath)->with('error', 'Siswa tidak ditemukan di kelas Anda.');
        }

        if (Absen::where('nis', $nis)->where('tgl', $tgl)->exists()) {
            return redirect($redirectPath)->with('error', $duplicateMessage);
        }

        $buktiIzinPath = null;
        if ($ket === 'I' && $request->hasFile('bukti_izin')) {
            $request->validate([
                'bukti_izin' => 'file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
            ], [
                'bukti_izin.mimes' => 'Bukti surat izin harus berupa JPG, PNG, WEBP, atau PDF.',
                'bukti_izin.max' => 'Ukuran bukti surat izin maksimal 2MB.',
            ]);
            $buktiIzinPath = app(AbsenEvidenceService::class)->storeFile($request->file('bukti_izin'), 'izin');
        }

        Absen::create([
            'tgl'        => $tgl,
            'kelas'      => $kelas,
            'nis'        => $nis,
            'ket'        => $ket,
            'opr'        => $opr,
            'bukti_izin' => $buktiIzinPath,
        ]);

        // Jika sebelumnya dilaporkan nihil pada hari yang sama, hapus penanda nihil
        LaporanAbsen::where('kelas', $kelas)->where('tgl', $tgl)->delete();

        app(WebPushService::class)->notifyClassAbsence($kelas, $nis, $ket, $tgl, $expectedRole);

        return redirect($redirectPath)->with('success', 'Ketidakhadiran siswa berhasil dicatat.');
    }

    //walikelas

    public function loginWali(){
        return view('loginWaliKelas');
    }

    public function prosesLoginWali(Request $request){
        $user = (string) $request->kode;
        $pass = (string) $request->sandi;

        if ($user === '' || $pass === '') {
            return view('gagalLoginWali');
        }

        // Support both plaintext kode (imported/new) and legacy md5(kode), plus Hash::check and legacy md5(sandi)
        $candidates = Wali::whereIn('kode', [$user, md5($user)])->get();
        $matchedWali = null;

        foreach ($candidates as $wali) {
            if (Hash::check($pass, $wali->sandi) || hash_equals((string) $wali->sandi, md5($pass))) {
                $matchedWali = $wali;
                break;
            }
        }

        if ($matchedWali) {
            if (Hash::needsRehash($matchedWali->sandi)) {
                $matchedWali->sandi = Hash::make($pass);
                $matchedWali->save();
            }

            $request->session()->put('portal_role', 'wali');
            $request->session()->put('wali_id', $matchedWali->id);
            $request->session()->put('opr', $matchedWali->nama);
            $request->session()->put('kelas', $matchedWali->kelas);
            return redirect('infoWali');
        }

        return view('gagalLoginWali');
    }

    public function logoutWali(Request $request){
        $request->session()->flush();
        return redirect('/');
    }

    public function regWali(){
        $data = Siswa::select('kelas')->groupby('kelas')->get();
        return view('regWaliKelas',['kelas'=>$data]);
    }

    public function simpanWali(Request $request){
        $request->merge(['kode' => trim((string) $request->kode)]);
        $request->validate([
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'kode'  => 'required|string|max:100|unique:walis,kode',
            'sandi' => 'required|string|min:1',
        ], [
            'kode.unique' => 'Kode pengguna "' . $request->kode . '" sudah terdaftar. Silakan ganti dengan kode lain.',
            'kode.required' => 'Kode pengguna wajib diisi.',
        ]);

        $nama = $request->nama;
        $kelas = $request->kelas;
        $kode = $request->kode;
        $sandi = Hash::make($request->sandi);

        Wali::create([
            'kode'=>$kode,
            'nama'=>$nama,
            'kelas'=>$kelas,
            'sandi'=>$sandi,
        ]);
        return view('hasilRegWali');
    }

    public function dataWali(){
        return redirect(url('admin') . '?tab=wali');
    }

    public function infoWali(Request $request){
    	date_default_timezone_set('Asia/Jakarta');
        if (!$this->hasPortalSession($request, 'wali')) {
            return redirect('wali');
        }

        $kelas = $request->session()->get('kelas');
        $tgl = date('d/m/Y');
        $data = Absen::where('absens.kelas',$kelas)->where('tgl',$tgl)
            ->join('siswas','siswas.nis','=','absens.nis')
            ->select('absens.id','siswas.nama','absens.ket','absens.bukti_izin','absens.alasan_perubahan','absens.bukti_perubahan')
            ->get();

        $siswa = Siswa::where('kelas',$kelas)->get();

        $defaultAwal = date('Y-m-01');
        $defaultAkhir = date('Y-m-d');
        $awalInput = $request->query('awal', $defaultAwal);
        $akhirInput = $request->query('akhir', $defaultAkhir);

        $validDate = static function ($value) {
            $d = \DateTime::createFromFormat('Y-m-d', (string) $value);
            return $d && $d->format('Y-m-d') === $value;
        };

        $awal = $validDate($awalInput) ? $awalInput : $defaultAwal;
        $akhir = $validDate($akhirInput) ? $akhirInput : $defaultAkhir;
        if ($awal > $akhir) {
            [$awal, $akhir] = [$akhir, $awal];
        }

        $rekapKelas = Siswa::where('siswas.kelas', $kelas)
            ->leftJoin('absens', function ($join) use ($awal, $akhir, $kelas) {
                $join->on('siswas.nis', '=', 'absens.nis')
                    ->where('absens.kelas', '=', $kelas)
                    ->whereBetween(DB::raw('DATE(absens.created_at)'), [$awal, $akhir]);
            })
            ->select(
                'siswas.nis',
                'siswas.nama',
                DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'S' THEN 1 ELSE 0 END), 0) as total_s"),
                DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'I' THEN 1 ELSE 0 END), 0) as total_i"),
                DB::raw("COALESCE(SUM(CASE WHEN absens.ket = 'A' THEN 1 ELSE 0 END), 0) as total_a")
            )
            ->groupBy('siswas.nis', 'siswas.nama')
            ->orderBy('siswas.nama', 'asc')
            ->get();

        $trenHarian = Absen::where('kelas', $kelas)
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
        
        $notifications = app(AbsenceNotificationService::class)->getNotifications([$kelas], $awal, $akhir);
        $sudahLaporNihil = LaporanAbsen::where('kelas', $kelas)
            ->where('tanggal', date('Y-m-d'))
            ->exists();
        $belumLaporHariIni = $data->isEmpty() && !$sudahLaporNihil;

        return view('infoWali', [
            'absen' => $data,
            'data' => $siswa,
            'rekapKelas' => $rekapKelas,
            'trenHarian' => $trenHarian,
            'awal' => $awal,
            'akhir' => $akhir,
            'notifications' => $notifications,
            'sudahLaporNihil' => $sudahLaporNihil,
            'belumLaporHariIni' => $belumLaporHariIni,
        ]);
    }

    public function hapusAbsen(Request $request,$id){
        if (!$this->hasPortalSession($request, 'wali')) {
            return redirect('wali');
        }
        $kelas = $request->session()->get('kelas');

        $absen = Absen::where('id',$id)->where('kelas',$kelas)->first();
        if ($absen) {
            $evidenceService = app(AbsenEvidenceService::class);
            $evidenceService->deleteFile($absen->bukti_izin);
            $evidenceService->deleteFile($absen->bukti_perubahan);
            $absen->delete();
        }
        return redirect('infoWali')->with('success', 'Data ketidakhadiran siswa berhasil dihapus.');
    }

    public function editAbsen(Request $request, $id){
        if (!$this->hasPortalSession($request, 'wali')) {
            return redirect('wali');
        }
        $kelas = $request->session()->get('kelas');
        $data = Absen::where('id',$id)->where('kelas', $kelas)->get();
        if ($data->isEmpty()) {
            return redirect('infoWali')->with('error', 'Data absensi tidak ditemukan.');
        }
        return view('editAbsen',['data'=>$data]);
    }

    public function ubahAbsen(Request $request, $id){
        if (!$this->hasPortalSession($request, 'wali')) {
            return redirect('wali');
        }
        $kelas = $request->session()->get('kelas');

        $request->validate([
            'ket' => 'required|in:A,I,S',
        ]);

        Absen::where('id', $id)
            ->where('kelas', $kelas)
            ->update([
                'ket' => $request->ket,
            ]);

        return redirect('infoWali')->with('success', 'Keterangan absensi siswa berhasil diubah.');
    }

    //rekap absen
    //rekap harian
    public function rekapHarian(){
    	date_default_timezone_set('Asia/Jakarta');
        $sekarang = date('d/m/Y');
        
        
        //$nihil = request()->input('nihil');
        $nihil = 0;

        //kelas X RPL
        $XRPL = Siswa::where('kelas','like','XRP'.'%')->count();
        $xRPLa = Absen::where('kelas','like','XRP'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xRPLs = Absen::where('kelas','like','XRP'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xRPLi = Absen::where('kelas','like','XRP'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xRPLa>0||$xRPLs>0||$xRPLi>0){
            $XRPL_hadir = $XRPL-($xRPLa+$xRPLi+$xRPLs);    
        }else{
            $XRPL_hadir = 0;
        }
        
        //kelas X DKV
        $xDKV = Siswa::where('kelas','like','XDKV'.'%')->count();
        $xDKVa = Absen::where('kelas','like','XDK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xDKVs = Absen::where('kelas','like','XDK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xDKVi = Absen::where('kelas','like','XDK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xDKVa>0||$xDKVs>0||$xDKVi>0){
            $XDKV_hadir = $xDKV-($xDKVa+$xDKVi+$xDKVs);    
        }else{
            $XDKV_hadir = 0;
        }
        

        //kelas X KKBT
        $XKKBT = Siswa::where('kelas','like','XKK'.'%')->count();
        $xKKBTa = Absen::where('kelas','like','XKK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xKKBTs = Absen::where('kelas','like','XKK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xKKBTi = Absen::where('kelas','like','XKK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xKKBTa>0||$xKKBTs>0||$xKKBTi>0){
            $XKKBT_hadir = $XKKBT-($xKKBTa+$xKKBTi+$xKKBTs);    
        }else{
            $XKKBT_hadir = 0;
        }
        

        //kelas X MP
        $XMP = Siswa::where('kelas','like','XMP'.'%')->count();
        $xMPa = Absen::where('kelas','like','XMP'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xMPs = Absen::where('kelas','like','XMP'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xMPi = Absen::where('kelas','like','XMP'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xMPa>0||$xMPs>0||$xMPi>0){
            $XMP_hadir = $XMP-($xMPa+$xMPi+$xMPs);    
        }else{
            $XMP_hadir = 0;
        }
        

        //kelas X BD
        $XBD= Siswa::where('kelas','like','XBD'.'%')->count();
        $xBDa = Absen::where('kelas','like','XBD'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xBDs = Absen::where('kelas','like','XBD'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xBDi = Absen::where('kelas','like','XBD'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xBDa>0||$xBDs>0||$xBDi>0){
            $XBD_hadir = $XBD-($xBDa+$xBDi+$xBDs);    
        }else{
            $XBD_hadir = 0;
        }
        

        //kelas X AK
        $XAK = Siswa::where('kelas','like','XAK'.'%')->count();
        $xAKa = Absen::where('kelas','like','XAK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xAKs = Absen::where('kelas','like','XAK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xAKi = Absen::where('kelas','like','XAK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xAKa>0||$xAKs>0||$xAKi>0){
            $XAK_hadir = $XAK-($xAKa+$xAKi+$xAKs);    
        }else{
            $XAK_hadir = 0;
        }
        

        //kelas XI

         //kelas XI RPL
         $XIRPL = Siswa::where('kelas','like','XIRP'.'%')->count();
         $xiRPLa = Absen::where('kelas','like','XIRP'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
         $xiRPLs = Absen::where('kelas','like','XIRP'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
         $xiRPLi = Absen::where('kelas','like','XIRP'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

         if($nihil==1||$xiRPLa>0||$xiRPLs>0||$xiRPLi>0){
            $XIRPL_hadir = $XIRPL-($xiRPLa+$xiRPLi+$xiRPLs);    
         }else{
            $XIRPL_hadir = 0;
         }
         

         //kelas XI DKV
         $XIDKV = Siswa::where('kelas','like','XIDKV'.'%')->count();
         $xiDKVa = Absen::where('kelas','like','XIDK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
         $xiDKVs = Absen::where('kelas','like','XIDK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
         $xiDKVi = Absen::where('kelas','like','XIDK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

         if($nihil==1||$xiDKVa>0||$xiDKVs>0||$xiDKVi>0){
            $XIDKV_hadir = $XIDKV-($xiDKVa+$xiDKVi+$xiDKVs);    
         }else{
             $XIDKV_hadir = 0;
         }
         

         //kelas XI KKBT
         $xiKKBT = Siswa::where('kelas','like','XIKK'.'%')->count();
         $xiKKBTa = Absen::where('kelas','like','XIKK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
         $xiKKBTs = Absen::where('kelas','like','XIKK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
         $xiKKBTi = Absen::where('kelas','like','XIKK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

         $nihil = 0;
         if($nihil==1||$xiKKBTa>0||$xiKKBTs>0||$xiKKBTi>0){
            $xiKKBT_hadir = $xiKKBT-($xiKKBTa+$xiKKBTi+$xiKKBTs);    
         }else{
            $xiKKBT_hadir = 0;
         }
         

         //kelas XI MP
         $XIMP = Siswa::where('kelas','like','XIMP'.'%')->count();
         $xiMPa = Absen::where('kelas','like','XIMP'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
         $xiMPs = Absen::where('kelas','like','XIMP'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
         $xiMPi = Absen::where('kelas','like','XIMP'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

         if($nihil==1|| $xiMPa>0||$xiMPs>0||$xiMPi>0){
            $XIMP_hadir = $XIMP-($xiMPa+$xiMPi+$xiMPs);    
         }else{
            $XIMP_hadir = 0;
         }
         

         //kelas XI BD
         $XIBD= Siswa::where('kelas','like','XIBD'.'%')->count();
         $xiBDa = Absen::where('kelas','like','XIBD'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
         $xiBDs = Absen::where('kelas','like','XIBD'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
         $xiBDi = Absen::where('kelas','like','XIBD'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

         if($nihil==1||$xiBDa>0||$xiBDs>0||$xiBDi>0){
            $XIBD_hadir = $XIBD-($xiBDa+$xiBDi+$xiBDs);    
         }else{
            $XIBD_hadir = 0;
         }
         

         //kelas XI AK
         $XIAK = Siswa::where('kelas','like','XIAK'.'%')->count();
         $xiAKa = Absen::where('kelas','like','XIAK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
         $xiAKs = Absen::where('kelas','like','XIAK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
         $xiAKi = Absen::where('kelas','like','XIAK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

         //$nihil = 0;
         if($nihil==1||$xiAKa>0||$xiAKs>0||$xiAKi>0){
            $XIAK_hadir = $XIAK-($xiAKa+$xiAKi+$xiAKs);    
         }else{
            $XIAK_hadir = 0;
         }
         


         //kelas XII

          //kelas XII RPL
        $XIIRPL = Siswa::where('kelas','like','XIIRP'.'%')->count();
        $xiiRPLa = Absen::where('kelas','like','XIIRP'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xiiRPLs = Absen::where('kelas','like','XIIRP'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xiiRPLi = Absen::where('kelas','like','XIIRP'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        $nihil = 0;
        if($nihil==1||$xiiRPLa>0||$xiiRPLi>0||$xiiRPLs>0){
            $XIIRPL_hadir = $XIIRPL-($xiiRPLa+$xiiRPLi+$xiiRPLs);
        }
        else{
            $XIIRPL_hadir = 0;
        }

        //kelas XII DKV
        $XIIDKV = Siswa::where('kelas','like','XIIDKV'.'%')->count();
        $xiiDKVa = Absen::where('kelas','like','XIIDKV'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xiiDKVs = Absen::where('kelas','like','XIIDKV'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xiiDKVi = Absen::where('kelas','like','XIIDKV'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xiiDKVa>0||$xiiDKVs>0||$xiiDKVi>0){
            $XIIDKV_hadir = $XIIDKV-($xiiDKVa+$xiiDKVi+$xiiDKVs);    
        }else{
            $XIIDKV_hadir = 0;
        }
        

        //kelas XII KKBT
        $XIIKKBT = Siswa::where('kelas','like','XIIKK'.'%')->count();
        $xiiKKBTa = Absen::where('kelas','like','XIIKK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xiiKKBTs = Absen::where('kelas','like','XIIKK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xiiKKBTi = Absen::where('kelas','like','XIIKK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        $nihil = 0;
        if($nihil==1){
            $XIIKKBT_hadir = $XIIKKBT-($xiiKKBTa+$xiiKKBTi+$xiiKKBTs);
        }else{
            $XIIKKBT_hadir = 0;
        }
                
        
        
        

        //kelas XII MP/OTKP
        $XIIMP = Siswa::where('kelas','like','XIIMP'.'%')->count();
        $xiiMPa = Absen::where('kelas','like','XIIMP'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xiiMPs = Absen::where('kelas','like','XIIMP'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xiiMPi = Absen::where('kelas','like','XIIMP'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xiiMPa>0||$xiiMPs>0||$xiiMPi>0){
            $XIIMP_hadir = $XIIMP-($xiiMPa+$xiiMPi+$xiiMPs);    
        }else{
            $XIIMP_hadir = 0;
        }
        

        //kelas XII BDP
        $XIIBD= Siswa::where('kelas','like','XIIBD'.'%')->count();
        $xiiBDa = Absen::where('kelas','like','XIIBD'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xiiBDs = Absen::where('kelas','like','XIIBD'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xiiBDi = Absen::where('kelas','like','XIIBD'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xiiBDa>0||$xiiBDs>0||$xiiBDi>0){
            $XIIBD_hadir = $XIIBD-($xiiBDa+$xiiBDi+$xiiBDs);    
        }else{
            $XIIBD_hadir = 0;
        }
        

        //kelas XII AKL
        $XIIAK = Siswa::where('kelas','like','XIIAK'.'%')->count();
        $xiiAKa = Absen::where('kelas','like','XIIAK'.'%')->where('ket','A')->where('tgl',$sekarang)->count();
        $xiiAKs = Absen::where('kelas','like','XIIAK'.'%')->where('ket','S')->where('tgl',$sekarang)->count();
        $xiiAKi = Absen::where('kelas','like','XIIAK'.'%')->where('ket','I')->where('tgl',$sekarang)->count();

        if($nihil==1||$xiiAKa>0||$xiiAKs>0||$xiiAKi>0){
            $XIIAK_hadir = $XIIAK-($xiiAKa+$xiiAKi+$xiiAKs);    
        }else{
            $XIIAK_hadir = 0;
        }
        

        $siswa = Siswa::count();
        $totalAlpa = Absen::where('ket','A')->where('tgl',$sekarang)->count();
        $totalIzin = Absen::where('ket','I')->where('tgl',$sekarang)->count();
        $totalSakit = Absen::where('ket','S')->where('tgl',$sekarang)->count();
        
        //$totalHadir = $siswa-($totalAlpa+$totalIzin+$totalSakit);
        $totalHadir = $XRPL_hadir+$XDKV_hadir+$XAK_hadir+$XMP_hadir+$XBD_hadir+$XKKBT_hadir+$XIRPL_hadir+$XIDKV_hadir+$XIAK_hadir+$XIMP_hadir+$XIBD_hadir+$xiKKBT_hadir+$XIIRPL_hadir+$XIIDKV_hadir+$XIIAK_hadir+$XIIMP_hadir+$XIIBD_hadir+$XIIKKBT_hadir;

        return view('info',[
            'xrpl'=>$XRPL_hadir,'xrplA'=>$xRPLa,'xrplI'=>$xRPLi,'xrplS'=>$xRPLs,
            'xdkv'=>$XDKV_hadir,'xdkvA'=>$xDKVa,'xdkvI'=>$xDKVi,'xdkvS'=>$xDKVs,
            'xkkbt'=>$XKKBT_hadir,'xkkbtA'=>$xKKBTa,'xkkbtI'=>$xKKBTi,'xkkbtS'=>$xKKBTs,
            'xmp'=>$XMP_hadir,'xmpA'=>$xMPa,'xmpI'=>$xMPi,'xmpS'=>$xMPs,
            'xbd'=>$XBD_hadir,'xbdA'=>$xBDa,'xbdI'=>$xBDi,'xbdS'=>$xBDs,
            'xak'=>$XAK_hadir,'xakA'=>$xAKa,'xakI'=>$xAKi,'xakS'=>$xAKs,
            'xirpl'=>$XIRPL_hadir,'xirplA'=>$xiRPLa,'xirplI'=>$xiRPLi,'xirplS'=>$xiRPLs,
            'xidkv'=>$XIDKV_hadir,'xidkvA'=>$xiDKVa,'xidkvI'=>$xDKVi,'xidkvS'=>$xiDKVs,
            'xikkbt'=>$xiKKBT_hadir,'xikkbtA'=>$xiKKBTa,'xikkbtI'=>$xiKKBTi,'xikkbtS'=>$xiKKBTs,
            'ximp'=>$XIMP_hadir,'ximpA'=>$xMPa,'ximpI'=>$xiMPi,'ximpS'=>$xiMPs,
            'xibd'=>$XIBD_hadir,'xibdA'=>$xiBDa,'xibdI'=>$xiBDi,'xibdS'=>$xiBDs,
            'xiak'=>$XIAK_hadir,'xiakA'=>$xiAKa,'xiakI'=>$xiAKi,'xiakS'=>$xiAKs,
            'xiirpl'=>$XIIRPL_hadir,'xiirplA'=>$xiiRPLa,'xiirplI'=>$xiiRPLi,'xiirplS'=>$xiiRPLs,
            'xiiDKV'=>$XIIDKV_hadir,'xiiDKVA'=>$xiiDKVa,'xiiDKVI'=>$xiiDKVi,'xiiDKVS'=>$xiiDKVs,
            'xiikkbt'=>$XIIKKBT_hadir,'xiikkbtA'=>$xiiKKBTa,'xiikkbtI'=>$xiiKKBTi,'xiikkbtS'=>$xiiKKBTs,
            'xiimp'=>$XIIMP_hadir,'xiimpA'=>$xiiMPa,'xiimpI'=>$xiiMPi,'xiimpS'=>$xiiMPs,
            'xiibd'=>$XIIBD_hadir,'xiibdA'=>$xiiBDa,'xiibdI'=>$xiiBDi,'xiibdS'=>$xiiBDs,
            'xiiak'=>$XIIAK_hadir,'xiiakA'=>$xiiAKa,'xiiakI'=>$xiiAKi,'xiiakS'=>$xiiAKs,
            //'xiiot'=>$XIIOT_hadir,'xiiotA'=>$xiiOTa,'xiiotI'=>$xiiOTi,'xiiotS'=>$xiiOTs,
            'hadir'=>$totalHadir,
            'S'=>$totalSakit,
            'I'=>$totalIzin,
            'A'=>$totalAlpa
        ]);

    }

	public function detailAbsen(){
         date_default_timezone_set('Asia/Jakarta');
        $sekarang = date('d/m/Y');
        $data = Absen::join('siswas','siswas.nis','=','absens.nis')
            ->select('siswas.nama','siswas.kelas','absens.ket','absens.opr')->orderBy('absens.kelas','asc')
            ->where('absens.tgl',$sekarang)
            ->get();
            return view('generalAbsen',['data'=>$data]);
    }

    /**
     * Ubah kata sandi akun Petugas Kelas yang sedang login
     */
    public function updatePetugasPassword(Request $request)
    {
        return $this->updatePortalPassword($request, Petugas::class, 'petugas_id', 'loginKelas', 'Petugas Kelas');
    }

    /**
     * Ubah kata sandi akun Wali Kelas yang sedang login
     */
    public function updateWaliPassword(Request $request)
    {
        return $this->updatePortalPassword($request, Wali::class, 'wali_id', 'wali', 'Wali Kelas', true);
    }

    /**
     * Helper bersama untuk mengubah kata sandi akun portal (Petugas Kelas / Wali Kelas)
     */
    private function updatePortalPassword(
        Request $request,
        string $modelClass,
        string $sessionIdKey,
        string $loginPath,
        string $roleLabel,
        bool $supportLegacyMd5 = false
    ) {
        $expectedRole = $sessionIdKey === 'petugas_id' ? 'petugas' : 'wali';
        if (!$this->hasPortalSession($request, $expectedRole) && !$request->session()->has($sessionIdKey)) {
            return redirect($loginPath);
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

        $userId = $request->session()->get($sessionIdKey);
        $user = $userId ? $modelClass::find($userId) : null;

        if (!$user && $request->session()->has('opr')) {
            $user = $modelClass::where('nama', $request->session()->get('opr'))
                ->where('kelas', $request->session()->get('kelas'))
                ->first();
        }

        if (!$user) {
            return redirect($loginPath)->with('error', 'Sesi tidak valid, silakan login kembali.');
        }

        $current = (string) $request->current_password;
        $validCurrent = Hash::check($current, $user->sandi)
            || ($supportLegacyMd5 && hash_equals((string) $user->sandi, md5($current)));

        if (!$validCurrent) {
            return back()
                ->with('password_error', 'Kata sandi saat ini tidak sesuai!')
                ->with('open_password_modal', true);
        }

        $user->update([
            'sandi' => Hash::make($request->new_password),
        ]);

        $request->session()->put($sessionIdKey, $user->id);

        return back()->with('success', "Kata sandi {$roleLabel} berhasil diubah!");
    }

}
