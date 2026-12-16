<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Petugas;
use App\Models\Wali;
use App\Models\Absen;

class DummyDataSeeder extends Seeder
{
    /**
     * Seed realistic dummy data to illustrate all application features.
     */
    public function run(): void
    {
        $now = Carbon::now('Asia/Jakarta');

        $daftarKelas = [
            ['nama' => 'XRPL 1',   'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XRPL 2',   'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XDKV 1',   'jurusan' => 'Desain Komunikasi Visual'],
            ['nama' => 'XAK 1',    'jurusan' => 'Akuntansi dan Keuangan Lembaga'],
            ['nama' => 'XMP 1',    'jurusan' => 'Manajemen Perkantoran'],
            ['nama' => 'XIRPL 1',  'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nama' => 'XIDKV 1',  'jurusan' => 'Desain Komunikasi Visual'],
            ['nama' => 'XIIRPL 1', 'jurusan' => 'Rekayasa Perangkat Lunak'],
        ];

        foreach ($daftarKelas as $kls) {
            Kelas::updateOrCreate(['nama' => $kls['nama']], $kls);
        }

        $siswaPerKelas = [
            'XRPL 1' => [
                ['2026001', 'Ahmad Fajar Pratama', 'L'],
                ['2026002', 'Annisa Rahmawati', 'P'],
                ['2026003', 'Bagas Tri Pamungkas', 'L'],
                ['2026004', 'Citra Dewi Lestari', 'P'],
                ['2026005', 'Dimas Aditya Saputra', 'L'],
                ['2026006', 'Eka Putri Maharani', 'P'],
            ],
            'XRPL 2' => [
                ['2026007', 'Fadhil Muhammad Rizky', 'L'],
                ['2026008', 'Gita Permata Sari', 'P'],
                ['2026009', 'Hafiz Maulana Akbar', 'L'],
                ['2026010', 'Indah Kusuma Wardani', 'P'],
                ['2026011', 'Joko Prasetyo Nugroho', 'L'],
                ['2026012', 'Kartika Ayu Wulandari', 'P'],
            ],
            'XDKV 1' => [
                ['2026013', 'Lukman Hakim Santoso', 'L'],
                ['2026014', 'Maya Safitri Nuraini', 'P'],
                ['2026015', 'Naufal Zaki Ramadhan', 'L'],
                ['2026016', 'Olivia Cinta Anggraini', 'P'],
                ['2026017', 'Pratama Yoga Wijaya', 'L'],
                ['2026018', 'Qory Aulia Azzahra', 'P'],
            ],
            'XAK 1' => [
                ['2026019', 'Rafi Akbar Kurniawan', 'L'],
                ['2026020', 'Salsa Bila Khairunnisa', 'P'],
                ['2026021', 'Taufik Hidayatullah', 'L'],
                ['2026022', 'Umi Kalsum Nurhidayah', 'P'],
                ['2026023', 'Vina Melinda Sari', 'P'],
                ['2026024', 'Wahyu Setiawan Putra', 'L'],
            ],
            'XMP 1' => [
                ['2026025', 'Xena Putri Oktaviani', 'P'],
                ['2026026', 'Yusuf Maulana Ibrahim', 'L'],
                ['2026027', 'Zahra Amalia Fitriani', 'P'],
                ['2026028', 'Alvin Kurnia Pratama', 'L'],
                ['2026029', 'Bella Puspita Dewi', 'P'],
                ['2026030', 'Candra Wijaya Kusuma', 'L'],
            ],
            'XIRPL 1' => [
                ['2026031', 'Dian Novita Sari', 'P'],
                ['2026032', 'Eko Prasetyo Utomo', 'L'],
                ['2026033', 'Farah Nabila Putri', 'P'],
                ['2026034', 'Gilang Ramadhan Putra', 'L'],
                ['2026035', 'Hana Pertiwi Lestari', 'P'],
                ['2026036', 'Ilham Syahputra', 'L'],
            ],
            'XIDKV 1' => [
                ['2026037', 'Jasmine Aulia Rahma', 'P'],
                ['2026038', 'Kevin Pratama Putra', 'L'],
                ['2026039', 'Laila Nur Azizah', 'P'],
                ['2026040', 'Muhammad Irfan Hakim', 'L'],
                ['2026041', 'Nadia Kusuma Ningrum', 'P'],
                ['2026042', 'Oscar Dwi Cahyono', 'L'],
            ],
            'XIIRPL 1' => [
                ['2026043', 'Putri Rahayu Ningsih', 'P'],
                ['2026044', 'Rizky Fajar Maulana', 'L'],
                ['2026045', 'Siti Aminah Azzahra', 'P'],
                ['2026046', 'Teguh Santoso Wibowo', 'L'],
                ['2026047', 'Ulfa Dwi Handayani', 'P'],
                ['2026048', 'Viko Ardiansyah', 'L'],
            ],
        ];

        foreach ($siswaPerKelas as $kelas => $listSiswa) {
            foreach ($listSiswa as [$nis, $nama, $jk]) {
                Siswa::updateOrCreate(
                    ['nis' => $nis],
                    ['nama' => $nama, 'kelas' => $kelas, 'jk' => $jk]
                );
            }
        }

        $petugasList = [
            ['kode' => 'ptg_xrpl1',  'nama' => 'Ahmad Fajar (Petugas)',   'kelas' => 'XRPL 1',   'status' => 'disetujui'],
            ['kode' => 'ptg_xrpl2',  'nama' => 'Gita Permata (Petugas)',  'kelas' => 'XRPL 2',   'status' => 'disetujui'],
            ['kode' => 'ptg_xdkv1',  'nama' => 'Lukman Hakim (Petugas)',  'kelas' => 'XDKV 1',   'status' => 'disetujui'],
            ['kode' => 'ptg_xirpl1', 'nama' => 'Dian Novita (Petugas)',   'kelas' => 'XIRPL 1',  'status' => 'disetujui'],
            ['kode' => 'ptg_xiirpl1','nama' => 'Rizky Fajar (Petugas)',   'kelas' => 'XIIRPL 1', 'status' => 'menunggu'],
        ];

        $petugasPassword = Hash::make('petugas123');
        foreach ($petugasList as $p) {
            Petugas::updateOrCreate(
                ['kode' => $p['kode']],
                [
                    'nama'   => $p['nama'],
                    'kelas'  => $p['kelas'],
                    'sandi'  => $petugasPassword,
                    'status' => $p['status'],
                ]
            );
        }

        $waliList = [
            ['kode' => 'wali_xrpl1',  'nama' => 'Budi Santoso, S.Pd.',    'kelas' => 'XRPL 1'],
            ['kode' => 'wali_xrpl2',  'nama' => 'Siti Nurhaliza, M.Pd.',  'kelas' => 'XRPL 2'],
            ['kode' => 'wali_xdkv1',  'nama' => 'Hendra Setiawan, S.Kom.','kelas' => 'XDKV 1'],
            ['kode' => 'wali_xak1',   'nama' => 'Sri Wahyuni, S.E.',      'kelas' => 'XAK 1'],
            ['kode' => 'wali_xirpl1', 'nama' => 'Agus Wijaya, S.T.',      'kelas' => 'XIRPL 1'],
            ['kode' => 'wali_xiirpl1','nama' => 'Dewi Kusuma, M.Kom.',    'kelas' => 'XIIRPL 1'],
        ];

        $waliPassword = Hash::make('wali123');
        foreach ($waliList as $w) {
            Wali::updateOrCreate(
                ['kode' => $w['kode']],
                [
                    'nama'  => $w['nama'],
                    'kelas' => $w['kelas'],
                    'sandi' => $waliPassword,
                ]
            );
        }

        // Attendance records spanning 7 days (today = day 0, down to -6 days)
        // Populates both Laravel views (tgl = d/m/Y) and rekapAbsen analytics (created_at = Y-m-d)
        $absensiDummy = [
            // Hari ini (day 0)
            [0, 'XRPL 1',   '2026003', 'S', 'Ahmad Fajar (Petugas)'],
            [0, 'XRPL 1',   '2026005', 'I', 'Budi Santoso, S.Pd.'],
            [0, 'XRPL 2',   '2026009', 'A', 'Gita Permata (Petugas)'],
            [0, 'XDKV 1',   '2026014', 'S', 'Lukman Hakim (Petugas)'],
            [0, 'XDKV 1',   '2026017', 'I', 'Lukman Hakim (Petugas)'],
            [0, 'XAK 1',    '2026020', 'S', 'Sri Wahyuni, S.E.'],
            [0, 'XMP 1',    '2026028', 'A', 'Admin Sistem'],
            [0, 'XIRPL 1',  '2026032', 'I', 'Dian Novita (Petugas)'],
            [0, 'XIDKV 1',  '2026040', 'S', 'Admin Sistem'],
            [0, 'XIIRPL 1', '2026046', 'A', 'Dewi Kusuma, M.Kom.'],

            // Kemarin (-1 hari)
            [1, 'XRPL 1',   '2026002', 'S', 'Ahmad Fajar (Petugas)'],
            [1, 'XRPL 2',   '2026011', 'I', 'Gita Permata (Petugas)'],
            [1, 'XDKV 1',   '2026015', 'A', 'Lukman Hakim (Petugas)'],
            [1, 'XIRPL 1',  '2026034', 'S', 'Dian Novita (Petugas)'],
            [1, 'XIIRPL 1', '2026044', 'I', 'Dewi Kusuma, M.Kom.'],

            // -2 hari
            [2, 'XRPL 1',   '2026003', 'S', 'Ahmad Fajar (Petugas)'],
            [2, 'XAK 1',    '2026024', 'A', 'Sri Wahyuni, S.E.'],
            [2, 'XDKV 1',   '2026018', 'I', 'Hendra Setiawan, S.Kom.'],
            [2, 'XIDKV 1',  '2026038', 'S', 'Admin Sistem'],

            // -3 hari
            [3, 'XRPL 2',   '2026009', 'A', 'Gita Permata (Petugas)'],
            [3, 'XRPL 2',   '2026012', 'S', 'Siti Nurhaliza, M.Pd.'],
            [3, 'XMP 1',    '2026026', 'I', 'Admin Sistem'],
            [3, 'XIRPL 1',  '2026036', 'A', 'Agus Wijaya, S.T.'],

            // -4 hari
            [4, 'XRPL 1',   '2026006', 'I', 'Budi Santoso, S.Pd.'],
            [4, 'XDKV 1',   '2026013', 'S', 'Lukman Hakim (Petugas)'],
            [4, 'XAK 1',    '2026021', 'I', 'Sri Wahyuni, S.E.'],

            // -5 hari
            [5, 'XRPL 1',   '2026005', 'A', 'Ahmad Fajar (Petugas)'],
            [5, 'XIRPL 1',  '2026033', 'S', 'Dian Novita (Petugas)'],
            [5, 'XIIRPL 1', '2026047', 'I', 'Dewi Kusuma, M.Kom.'],
            [5, 'XIDKV 1',  '2026042', 'A', 'Admin Sistem'],

            // -6 hari
            [6, 'XRPL 2',   '2026007', 'S', 'Gita Permata (Petugas)'],
            [6, 'XDKV 1',   '2026014', 'I', 'Hendra Setiawan, S.Kom.'],
            [6, 'XMP 1',    '2026029', 'S', 'Admin Sistem'],
        ];

        foreach ($absensiDummy as $idx => [$daysAgo, $kelas, $nis, $ket, $opr]) {
            $tanggal = $now->copy()->subDays($daysAgo);
            $tglString = $tanggal->format('d/m/Y');
            $timestamp = $tanggal->copy()->setTime(7, 15 + ($idx % 45), 0);

            $record = Absen::firstOrNew([
                'nis' => $nis,
                'tgl' => $tglString,
            ]);
            $record->kelas = $kelas;
            $record->ket = $ket;
            $record->opr = $opr;
            $record->created_at = $timestamp;
            $record->updated_at = $timestamp;
            $record->save();
        }
    }
}
