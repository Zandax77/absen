<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin;
use App\Models\Petugas;
use App\Models\Wali;
use App\Models\Bk;
use App\Models\Siswa;
use App\Models\Absen;
use App\Models\Setting;
use App\Services\AbsenceNotificationService;

class AdminController extends Controller
{
    /**
     * Tampilkan formulir login admin
     */
    public function loginForm()
    {
        if (session('role') === 'admin') {
            return redirect('admin/dashboard');
        }
        return view('admin.login');
    }

    /**
     * Proses autentikasi admin
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session([
                'role' => 'admin',
                'admin_id' => $admin->id,
                'admin_username' => $admin->username,
            ]);

            return redirect('admin/dashboard')->with('success', 'Selamat datang kembali, Administrator!');
        }

        return redirect('admin/login')
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password admin salah!');
    }

    /**
     * Logout admin
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['role', 'admin_id', 'admin_username']);
        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Dashboard terpadu Admin
     */
    public function dashboard(Request $request)
    {
        $petugas = Petugas::orderBy('created_at', 'desc')->get();
        $totalPetugas = $petugas->count();
        $petugasMenunggu = $petugas->where('status', 'menunggu')->count();
        $petugasDisetujui = $petugas->where('status', 'disetujui')->count();

        $walis = Wali::orderBy('kelas', 'asc')->get();
        $totalWali = $walis->count();
        $bks = Bk::orderBy('nama', 'asc')->get();
        $totalBk = $bks->count();
        $totalSiswa = Siswa::count();
        $totalAbsenHariIni = Absen::whereDate('created_at', date('Y-m-d'))->count();
        $totalAbsen7Hari = Absen::whereDate('created_at', '>=', date('Y-m-d', strtotime('-6 days')))->count();
        $totalAbsenBulanIni = Absen::whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->count();
        $totalAbsenAll = Absen::count();
        $kelasAktifHariIni = Absen::whereDate('created_at', date('Y-m-d'))
            ->distinct('kelas')
            ->count('kelas');

        // Tren penggunaan aplikasi 14 hari terakhir
        $trenPenggunaan = Absen::whereDate('created_at', '>=', date('Y-m-d', strtotime('-13 days')))
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tanggal', 'asc')
            ->get();

        // Top pengguna aktif yang melakukan pencatatan
        $topOperator = Absen::whereNotNull('opr')
            ->where('opr', '!=', '')
            ->select(
                'opr',
                DB::raw('COUNT(*) as total_input'),
                DB::raw("SUM(CASE WHEN DATE(created_at) = '" . date('Y-m-d') . "' THEN 1 ELSE 0 END) as input_hari_ini"),
                DB::raw('MAX(created_at) as terakhir_aktif')
            )
            ->groupBy('opr')
            ->orderBy('total_input', 'desc')
            ->limit(10)
            ->get();

        // Distribusi keterangan keseluruhan
        $distribusiKet = [
            'S' => Absen::where('ket', 'S')->count(),
            'I' => Absen::where('ket', 'I')->count(),
            'A' => Absen::where('ket', 'A')->count(),
        ];

        // Query Data Siswa dengan Filter & Pencarian
        $siswaQuery = Siswa::query();
        if ($request->filled('q')) {
            $q = trim($request->q);
            $siswaQuery->where(function($query) use ($q) {
                $query->where('nama', 'like', "%{$q}%")
                      ->orWhere('nis', 'like', "%{$q}%");
            });
        }
        if ($request->filled('kelas')) {
            $siswaQuery->where('kelas', $request->kelas);
        }
        $siswas = $siswaQuery->orderBy('kelas', 'asc')->orderBy('nama', 'asc')->paginate(15)->appends($request->query());

        // Ambil daftar kelas unik yang ada untuk dropdown filter dan pilihan
        $daftarKelas = Siswa::select('kelas')
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas', 'asc')
            ->pluck('kelas');

        $statusPelaporanKelas = app(AbsenceNotificationService::class)
            ->getClassReportStatuses($daftarKelas->toArray(), date('Y-m-d'));
        $kelasAktifHariIni = $statusPelaporanKelas->where('status', '!=', 'belum_lapor')->count();

        $currentSchoolName = Setting::get('school_name', 'SMKN 6 JEMBER');
        $currentSchoolLogo = Setting::get('school_logo', 'images/logo_smk6.png');
        $currentAppTitle   = Setting::get('app_title', 'Aplikasi Pencatat Kehadiran Siswa Kelas');

        return view('admin.dashboard', compact(
            'petugas',
            'totalPetugas',
            'petugasMenunggu',
            'petugasDisetujui',
            'walis',
            'totalWali',
            'bks',
            'totalBk',
            'totalSiswa',
            'siswas',
            'daftarKelas',
            'totalAbsenHariIni',
            'totalAbsen7Hari',
            'totalAbsenBulanIni',
            'totalAbsenAll',
            'kelasAktifHariIni',
            'statusPelaporanKelas',
            'trenPenggunaan',
            'topOperator',
            'distribusiKet',
            'currentSchoolName',
            'currentSchoolLogo',
            'currentAppTitle'
        ));
    }

    /**
     * Update Pengaturan Nama dan Logo Sekolah
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'app_title'   => 'nullable|string|max:255',
            'logo'        => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        Setting::set('school_name', $request->school_name);
        if ($request->filled('app_title')) {
            Setting::set('app_title', $request->app_title);
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $targetDir = public_path('uploads/logo');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $file->move($targetDir, $filename);

            Setting::set('school_logo', 'uploads/logo/' . $filename);
        }

        return back()->with('success', 'Pengaturan nama dan logo sekolah berhasil disimpan!');
    }

    /**
     * Parse baris data dari file yang diunggah (mendukung .xlsx, .xls, .csv, .txt)
     */
    private function parseRowsFromFile($file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        if (in_array($extension, ['xlsx', 'xls'])) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rawRows = $sheet->toArray(null, true, true, false);
        } else {
            $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (empty($lines)) {
                return [];
            }

            // Strip UTF-8 BOM if present on the first line
            $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);

            // Auto-detect semicolon vs comma delimiter (common in Indonesian Excel CSV exports)
            $delimiter = (substr_count($lines[0], ';') > substr_count($lines[0], ',')) ? ';' : ',';
            $rawRows = array_map(fn($line) => str_getcsv($line, $delimiter), $lines);
        }

        $rows = [];
        foreach ($rawRows as $rawRow) {
            if (!is_array($rawRow)) {
                continue;
            }
            $normalized = array_map(fn($cell) => trim((string) ($cell ?? '')), $rawRow);
            if (implode('', $normalized) === '') {
                continue;
            }
            $rows[] = $normalized;
        }

        return $rows;
    }

    /**
     * Bangun pemetaan nama kolom header => indeks kolom
     */
    private function buildHeaderMap(array $headerRow, array $aliases = []): array
    {
        $map = [];
        foreach ($headerRow as $index => $col) {
            $key = strtolower(trim((string) $col));
            if ($key === '') {
                continue;
            }
            if (isset($aliases[$key])) {
                $key = $aliases[$key];
            }
            if (!array_key_exists($key, $map)) {
                $map[$key] = $index;
            }
        }
        return $map;
    }

    /**
     * Import Wali data from an Excel (.xlsx/.xls) or CSV file.
     * Expected columns: kode,nama,kelas,sandi
     */
    public function importWali(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ], [
            'file.required' => 'Silakan pilih file Excel atau CSV terlebih dahulu.',
            'file.mimes'    => 'Format file harus berupa .xlsx, .xls, .csv, atau .txt.',
        ]);

        try {
            $rows = $this->parseRowsFromFile($request->file('file'));
        } catch (\Throwable $e) {
            return redirect(url('admin') . '?tab=wali')
                ->with('error', 'Gagal membaca file yang diunggah. Pastikan format Excel/CSV valid.');
        }

        if (empty($rows)) {
            return redirect(url('admin') . '?tab=wali')
                ->with('error', 'File yang diunggah kosong.');
        }

        $headerMap = $this->buildHeaderMap($rows[0], ['password' => 'sandi']);
        $required = ['kode', 'nama', 'kelas', 'sandi'];
        foreach ($required as $col) {
            if (!array_key_exists($col, $headerMap)) {
                return redirect(url('admin') . '?tab=wali')
                    ->with('error', "Kolom header wajib '$col' tidak ditemukan di file.");
            }
        }

        $inserted = 0;
        $skipped = 0;
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $kode  = $row[$headerMap['kode']] ?? '';
            $nama  = $row[$headerMap['nama']] ?? '';
            $kelas = $row[$headerMap['kelas']] ?? '';
            $sandi = $row[$headerMap['sandi']] ?? '';

            if ($kode === '' || $nama === '' || $kelas === '') {
                $skipped++;
                continue;
            }

            $existing = Wali::where('kode', $kode)->first();
            if ($sandi === '' && !$existing) {
                $skipped++;
                continue;
            }

            $payload = [
                'nama'  => $nama,
                'kelas' => $kelas,
                'sandi' => $sandi !== '' ? Hash::make($sandi) : $existing->sandi,
            ];

            Wali::updateOrCreate(['kode' => $kode], $payload);
            $inserted++;
        }

        $message = "Berhasil mengimpor $inserted data wali kelas.";
        if ($skipped > 0) {
            $message .= " ($skipped baris dilewati karena data tidak lengkap.)";
        }

        return redirect(url('admin') . '?tab=wali')->with('success', $message);
    }

    /**
     * Import Siswa data from an Excel (.xlsx/.xls) or CSV file.
     * Expected columns: nis,nama,kelas,jk
     */
    public function importSiswa(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ], [
            'file.required' => 'Silakan pilih file Excel atau CSV terlebih dahulu.',
            'file.mimes'    => 'Format file harus berupa .xlsx, .xls, .csv, atau .txt.',
        ]);

        try {
            $rows = $this->parseRowsFromFile($request->file('file'));
        } catch (\Throwable $e) {
            return redirect(url('admin') . '?tab=siswa')
                ->with('error', 'Gagal membaca file yang diunggah. Pastikan format Excel/CSV valid.');
        }

        if (empty($rows)) {
            return redirect(url('admin') . '?tab=siswa')
                ->with('error', 'File yang diunggah kosong.');
        }

        $headerMap = $this->buildHeaderMap($rows[0]);
        $required = ['nis', 'nama', 'kelas'];
        foreach ($required as $col) {
            if (!array_key_exists($col, $headerMap)) {
                return redirect(url('admin') . '?tab=siswa')
                    ->with('error', "Kolom header wajib '$col' tidak ditemukan di file.");
            }
        }

        $inserted = 0;
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $nis   = $row[$headerMap['nis']] ?? '';
            $nama  = $row[$headerMap['nama']] ?? '';
            $kelas = $row[$headerMap['kelas']] ?? '';

            if ($nis === '' || $nama === '' || $kelas === '') {
                continue;
            }

            $data = [
                'nama'  => $nama,
                'kelas' => $kelas,
            ];
            if (array_key_exists('jk', $headerMap) && isset($row[$headerMap['jk']]) && $row[$headerMap['jk']] !== '') {
                $data['jk'] = $row[$headerMap['jk']];
            }

            Siswa::updateOrCreate(['nis' => $nis], $data);
            $inserted++;
        }

        return redirect(url('admin') . '?tab=siswa')->with('success', "Berhasil mengimpor $inserted data siswa.");
    }

    /**
     * Unduh Template Excel (.xlsx) Siswa
     */
    public function downloadTemplateSiswaXlsx()
    {
        $file = public_path('templates/template_siswa.xlsx');
        if (!file_exists($file)) {
            abort(404, 'Template file tidak ditemukan.');
        }
        return response()->download($file, 'template_siswa.xlsx');
    }

    /**
     * Unduh Template Excel (.xlsx) Wali
     */
    public function downloadTemplateWaliXlsx()
    {
        $file = public_path('templates/template_wali.xlsx');
        if (!file_exists($file)) {
            abort(404, 'Template file tidak ditemukan.');
        }
        return response()->download($file, 'template_wali.xlsx');
    }

    /**
     * Unduh Template CSV Siswa
     */
    public function downloadTemplateSiswa()
    {
        $file = public_path('templates/template_siswa.csv');
        if (!file_exists($file)) {
            abort(404, 'Template file tidak ditemukan.');
        }
        return response()->download($file, 'template_siswa.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * Simpan Data Siswa Baru (Create)
     */
    public function storeSiswa(Request $request)
    {
        $request->validate([
            'nis'   => 'required|string|max:50|unique:siswas,nis',
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'jk'    => 'required|in:L,P',
        ], [
            'nis.required'   => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'nis.unique'     => 'NIS sudah terdaftar untuk siswa lain.',
            'nama.required'  => 'Nama lengkap siswa wajib diisi.',
            'kelas.required' => 'Kelas siswa wajib diisi.',
            'jk.required'    => 'Jenis kelamin wajib dipilih (L atau P).',
            'jk.in'          => 'Pilihan jenis kelamin tidak valid.',
        ]);

        Siswa::create([
            'nis'   => trim($request->nis),
            'nama'  => trim($request->nama),
            'kelas' => trim($request->kelas),
            'jk'    => $request->jk,
        ]);

        return redirect(url('admin') . '?tab=siswa')->with('success', "Data siswa {$request->nama} (NIS: {$request->nis}) berhasil ditambahkan!");
    }

    /**
     * Perbarui Data Siswa (Update)
     */
    public function updateSiswa(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis'   => 'required|string|max:50|unique:siswas,nis,' . $siswa->id,
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'jk'    => 'required|in:L,P',
        ], [
            'nis.required'   => 'Nomor Induk Siswa (NIS) wajib diisi.',
            'nis.unique'     => 'NIS sudah terdaftar untuk siswa lain.',
            'nama.required'  => 'Nama lengkap siswa wajib diisi.',
            'kelas.required' => 'Kelas siswa wajib diisi.',
            'jk.required'    => 'Jenis kelamin wajib dipilih (L atau P).',
            'jk.in'          => 'Pilihan jenis kelamin tidak valid.',
        ]);

        $siswa->update([
            'nis'   => trim($request->nis),
            'nama'  => trim($request->nama),
            'kelas' => trim($request->kelas),
            'jk'    => $request->jk,
        ]);

        return redirect(url('admin') . '?tab=siswa')->with('success', "Data siswa {$siswa->nama} berhasil diperbarui!");
    }

    /**
     * Hapus Data Siswa Tunggal (Delete)
     */
    public function destroySiswa($id)
    {
        $siswa = Siswa::findOrFail($id);
        $nama = $siswa->nama;
        $nis = $siswa->nis;
        $siswa->delete();

        return redirect(url('admin') . '?tab=siswa')->with('success', "Data siswa {$nama} (NIS: {$nis}) berhasil dihapus!");
    }

    /**
     * Hapus Data Siswa Massal (Berdasarkan Kelas atau Semua)
     */
    public function destroyAllSiswa(Request $request)
    {
        if ($request->filled('kelas')) {
            $kelas = $request->kelas;
            $deletedCount = Siswa::where('kelas', $kelas)->delete();
            return redirect(url('admin') . '?tab=siswa')->with('success', "Sebanyak {$deletedCount} data siswa kelas {$kelas} berhasil dihapus!");
        }

        Siswa::truncate();
        return redirect(url('admin') . '?tab=siswa')->with('success', 'Seluruh data siswa berhasil dikosongkan!');
    }

    /**
     * Ubah password akun Administrator yang sedang login
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal terdiri dari 6 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
        ]);

        $admin = Admin::find($request->session()->get('admin_id'))
            ?? Admin::where('username', $request->session()->get('admin_username'))->first();

        if (!$admin) {
            $request->session()->forget(['role', 'admin_id', 'admin_username']);
            return redirect()->route('admin.login')->with('error', 'Sesi admin tidak valid, silakan login kembali.');
        }

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->with('error', 'Password saat ini tidak sesuai!');
        }

        $admin->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password admin berhasil diubah!');
    }

    /**
     * Reset password akun Petugas Kelas
     */
    public function resetPetugasPassword(Request $request, $id)
    {
        return $this->resetUserPassword($request, Petugas::class, $id, 'petugas kelas', 'petugas');
    }

    /**
     * Reset password akun Wali Kelas
     */
    public function resetWaliPassword(Request $request, $id)
    {
        return $this->resetUserPassword($request, Wali::class, $id, 'wali kelas', 'wali');
    }

    /**
     * Buat sandi baru untuk dibagikan kepada Petugas Kelas (AJAX)
     */
    public function generatePetugasSharePassword($id)
    {
        return $this->generateSharePassword(Petugas::class, $id, 'loginKelas');
    }

    /**
     * Buat sandi baru untuk dibagikan kepada Wali Kelas (AJAX)
     */
    public function generateWaliSharePassword($id)
    {
        return $this->generateSharePassword(Wali::class, $id, 'wali');
    }

    /**
     * Buat sandi baru untuk dibagikan kepada Guru BK (AJAX)
     */
    public function generateBkSharePassword($id)
    {
        return $this->generateSharePassword(Bk::class, $id, 'bk', true);
    }

    /**
     * Helper bersama untuk membuat sandi acak dan mereset akun agar siap dibagikan
     */
    private function generateSharePassword(string $modelClass, $id, string $loginPath, bool $defaultAllClasses = false)
    {
        $user = $modelClass::findOrFail($id);
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $plainPassword = '';
        for ($i = 0; $i < 8; $i++) {
            $plainPassword .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $user->update(['sandi' => Hash::make($plainPassword)]);

        return response()->json([
            'success'   => true,
            'nama'      => $user->nama,
            'kelas'     => $user->kelas ?: ($defaultAllClasses ? 'Semua Kelas' : ''),
            'kode'      => $user->kode,
            'sandi'     => $plainPassword,
            'login_url' => url($loginPath),
        ]);
    }

    /**
     * Reset Password Guru BK dari Dashboard
     */
    public function resetBkPassword(Request $request, $id)
    {
        return $this->resetUserPassword($request, Bk::class, $id, 'guru BK', 'bk');
    }

    /**
     * Helper bersama untuk mereset password pengguna (Petugas / Wali)
     */
    private function resetUserPassword(Request $request, string $modelClass, $id, string $roleLabel, string $tab)
    {
        $user = $modelClass::findOrFail($id);

        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.required'  => 'Password baru wajib diisi.',
            'new_password.min'       => 'Password baru minimal terdiri dari 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'sandi' => Hash::make($request->new_password),
        ]);

        return redirect(url('admin') . '?tab=' . $tab)
            ->with('success', "Password akun {$roleLabel} \"{$user->nama}\" berhasil direset!");
    }

    /**
     * Tambah Akun Petugas Kelas Baru dari Dashboard
     */
    public function storePetugas(Request $request)
    {
        return $this->savePengguna($request, Petugas::class, 'petugas', 'petugas kelas', 'petugas');
    }

    /**
     * Perbarui Akun Petugas Kelas dari Dashboard
     */
    public function updatePetugas(Request $request, $id)
    {
        return $this->savePengguna($request, Petugas::class, 'petugas', 'petugas kelas', 'petugas', $id);
    }

    /**
     * Tambah Akun Wali Kelas Baru dari Dashboard
     */
    public function storeWali(Request $request)
    {
        return $this->savePengguna($request, Wali::class, 'walis', 'wali kelas', 'wali');
    }

    /**
     * Perbarui Akun Wali Kelas dari Dashboard
     */
    public function updateWali(Request $request, $id)
    {
        return $this->savePengguna($request, Wali::class, 'walis', 'wali kelas', 'wali', $id);
    }

    /**
     * Hapus Akun Wali Kelas dari Dashboard
     */
    public function destroyWali($id)
    {
        $wali = Wali::findOrFail($id);
        $nama = $wali->nama;
        $wali->delete();

        return redirect(url('admin') . '?tab=wali')
            ->with('success', "Akun wali kelas \"{$nama}\" berhasil dihapus!");
    }

    /**
     * Tambah Akun Guru BK Baru dari Dashboard
     */
    public function storeBk(Request $request)
    {
        return $this->saveBk($request);
    }

    /**
     * Perbarui Akun Guru BK dari Dashboard
     */
    public function updateBk(Request $request, $id)
    {
        return $this->saveBk($request, $id);
    }

    /**
     * Hapus Akun Guru BK dari Dashboard
     */
    public function destroyBk($id)
    {
        $bk = Bk::findOrFail($id);
        $nama = $bk->nama;
        $bk->delete();

        return redirect(url('admin') . '?tab=bk')
            ->with('success', "Akun guru BK \"{$nama}\" berhasil dihapus!");
    }

    /**
     * Import Guru BK data from Excel (.xlsx/.xls) or CSV file.
     * Expected columns: kode,nama,kelas,sandi
     */
    public function importBk(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ], [
            'file.required' => 'Silakan pilih file Excel atau CSV terlebih dahulu.',
            'file.mimes'    => 'Format file harus berupa .xlsx, .xls, .csv, atau .txt.',
        ]);

        try {
            $rows = $this->parseRowsFromFile($request->file('file'));
        } catch (\Throwable $e) {
            return redirect(url('admin') . '?tab=bk')
                ->with('error', 'Gagal membaca file yang diunggah. Pastikan format Excel/CSV valid.');
        }

        if (empty($rows)) {
            return redirect(url('admin') . '?tab=bk')
                ->with('error', 'File yang diunggah kosong.');
        }

        $headerMap = $this->buildHeaderMap($rows[0], ['password' => 'sandi', 'kelas_binaan' => 'kelas']);
        $required = ['kode', 'nama', 'sandi'];
        foreach ($required as $col) {
            if (!array_key_exists($col, $headerMap)) {
                return redirect(url('admin') . '?tab=bk')
                    ->with('error', "Kolom header wajib '$col' tidak ditemukan di file.");
            }
        }

        $inserted = 0;
        $skipped = 0;
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $kode  = trim((string) ($row[$headerMap['kode']] ?? ''));
            $nama  = trim((string) ($row[$headerMap['nama']] ?? ''));
            $kelasRaw = array_key_exists('kelas', $headerMap) ? trim((string) ($row[$headerMap['kelas']] ?? '')) : '';
            $sandi = trim((string) ($row[$headerMap['sandi']] ?? ''));

            if ($kode === '' || $nama === '') {
                $skipped++;
                continue;
            }

            $existing = Bk::where('kode', $kode)->first();
            if ($sandi === '' && !$existing) {
                $skipped++;
                continue;
            }

            $kelasList = array_values(array_filter(array_map('trim', preg_split('/[;,|]+/', $kelasRaw)), fn ($v) => $v !== ''));
            $payload = [
                'nama'  => $nama,
                'kelas' => implode(', ', $kelasList),
                'sandi' => $sandi !== '' ? Hash::make($sandi) : $existing->sandi,
            ];

            Bk::updateOrCreate(['kode' => $kode], $payload);
            $inserted++;
        }

        $message = "Berhasil mengimpor $inserted data guru BK.";
        if ($skipped > 0) {
            $message .= " ($skipped baris dilewati karena data tidak lengkap.)";
        }

        return redirect(url('admin') . '?tab=bk')->with('success', $message);
    }

    /**
     * Unduh Template CSV Guru BK
     */
    public function downloadTemplateBk()
    {
        $csv = "kode,nama,kelas,sandi\n"
             . "BK_01,Dra. Siti Aminah,\"XIRPL 1, XIRPL 2\",bk12345\n"
             . "BK_02,Budi Hartono S.Pd.,\"XRPL 1; XRPL 2\",bk12345\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_guru_bk.csv"',
        ]);
    }

    private function saveBk(Request $request, $id = null)
    {
        $existing = $id !== null ? Bk::findOrFail($id) : null;

        $rules = [
            'kode' => 'required|string|max:100|unique:bks,kode' . ($existing ? ',' . $existing->id : ''),
            'nama' => 'required|string|max:255',
        ];
        if (!$existing) {
            $rules['sandi'] = 'required|string|min:6';
        }

        $validator = Validator::make($request->all(), $rules, [
            'kode.required'  => 'Kode pengguna wajib diisi.',
            'kode.unique'    => 'Kode pengguna sudah digunakan akun Guru BK lain.',
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'sandi.required' => 'Kata sandi wajib diisi.',
            'sandi.min'      => 'Kata sandi minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect(url('admin') . '?tab=bk')
                ->withErrors($validator)
                ->withInput();
        }

        $kelasInput = $request->input('kelas_list', []);
        if (!is_array($kelasInput)) {
            $kelasInput = preg_split('/[;,|]+/', (string) $kelasInput);
        }
        $kelasClean = array_values(array_filter(array_map('trim', $kelasInput), fn ($v) => $v !== ''));

        $payload = [
            'kode'  => trim($request->kode),
            'nama'  => trim($request->nama),
            'kelas' => implode(', ', $kelasClean),
        ];
        if (!$existing) {
            $payload['sandi'] = Hash::make($request->sandi);
        }

        if ($existing) {
            $existing->update($payload);
            return redirect(url('admin') . '?tab=bk')
                ->with('success', "Akun guru BK \"{$existing->nama}\" berhasil diperbarui!");
        }

        $created = Bk::create($payload);
        $redirect = redirect(url('admin') . '?tab=bk')
            ->with('success', "Akun guru BK \"{$created->nama}\" berhasil ditambahkan!");

        return $this->withShareAkun(
            $redirect,
            'Guru BK',
            'Portal Guru BK',
            'bk',
            'admin.bk.generateShare',
            $created,
            $request->sandi,
            $created->kelas ?: 'Semua Kelas'
        );
    }

    /**
     * Helper bersama untuk tambah & ubah akun Petugas / Wali di Dashboard
     */
    private function savePengguna(Request $request, string $modelClass, string $table, string $roleLabel, string $tab, $id = null)
    {
        $existing = $id !== null ? $modelClass::findOrFail($id) : null;

        $rules = [
            'kode'  => 'required|string|max:100|unique:' . $table . ',kode' . ($existing ? ',' . $existing->id : ''),
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
        ];
        if (!$existing) {
            $rules['sandi'] = 'required|string|min:6';
        }
        if ($table === 'petugas') {
            $rules['status'] = 'required|in:disetujui,menunggu';
        }

        $validator = Validator::make($request->all(), $rules, [
            'kode.required'   => 'Kode pengguna wajib diisi.',
            'kode.unique'     => 'Kode pengguna sudah digunakan akun lain.',
            'nama.required'   => 'Nama lengkap wajib diisi.',
            'kelas.required'  => 'Kelas wajib diisi.',
            'sandi.required'  => 'Kata sandi wajib diisi.',
            'sandi.min'       => 'Kata sandi minimal 6 karakter.',
            'status.required' => 'Status akun wajib dipilih.',
            'status.in'       => 'Status akun tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect(url('admin') . '?tab=' . $tab)
                ->withErrors($validator)
                ->withInput();
        }

        $payload = [
            'kode'  => trim($request->kode),
            'nama'  => trim($request->nama),
            'kelas' => trim($request->kelas),
        ];
        if (!$existing) {
            $payload['sandi'] = Hash::make($request->sandi);
        }
        if ($table === 'petugas') {
            $payload['status'] = $request->status;
        }

        if ($existing) {
            $existing->update($payload);
            return redirect(url('admin') . '?tab=' . $tab)
                ->with('success', "Akun {$roleLabel} \"{$existing->nama}\" berhasil diperbarui!");
        }

        $created = $modelClass::create($payload);
        $redirect = redirect(url('admin') . '?tab=' . $tab)
            ->with('success', "Akun {$roleLabel} \"{$created->nama}\" berhasil ditambahkan!");

        if ($table === 'walis') {
            return $this->withShareAkun(
                $redirect,
                'Wali Kelas',
                'Portal Wali Kelas',
                'wali',
                'admin.wali.generateShare',
                $created,
                $request->sandi,
                $created->kelas
            );
        }

        if ($table === 'petugas') {
            return $this->withShareAkun(
                $redirect,
                'Petugas Kelas',
                'Portal Petugas Kelas',
                'loginKelas',
                'admin.petugas.generateShare',
                $created,
                $request->sandi,
                $created->kelas
            );
        }

        return $redirect;
    }

    /**
     * Lampirkan data akun baru ke session agar modal Bagikan langsung terbuka
     */
    private function withShareAkun($redirect, string $role, string $portal, string $loginPath, string $generateRouteName, $created, string $plainPassword, string $kelasDisplay)
    {
        return $redirect->with('share_akun', [
            'id'           => $created->id,
            'role'         => $role,
            'portal'       => $portal,
            'login_url'    => url($loginPath),
            'generate_url' => route($generateRouteName, $created->id),
            'nama'         => $created->nama,
            'kelas'        => $kelasDisplay,
            'kode'         => $created->kode,
            'sandi'        => $plainPassword,
        ]);
    }

    /**
     * Unduh Template CSV Wali
     */
    public function downloadTemplateWali()
    {
        $file = public_path('templates/template_wali.csv');
        if (!file_exists($file)) {
            abort(404, 'Template file tidak ditemukan.');
        }
        return response()->download($file, 'template_wali.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
