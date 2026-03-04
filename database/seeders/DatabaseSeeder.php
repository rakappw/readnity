<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'id_anggota'   => null,
                'nis'          => null,
                'nama_anggota' => 'Administrator',
                'kelas'        => null,
                'jurusan'      => null,
                'username'     => 'admin',
                'password'     => Hash::make('admin123'),
                'role'         => 'admin',
            ]
        );

        $siswa = [
            ['AG0001', '2024001', 'Ahmad Rizki',     'XI', 'RPL', 'ahmad.rizki'],
            ['AG0002', '2024002', 'Siti Nurhaliza',  'XI', 'TKJ', 'siti.nurhaliza'],
            ['AG0003', '2024003', 'Budi Santoso',    'X',  'MM',  'budi.santoso'],
            ['AG0004', '2024004', 'Dewi Kartika',    'X',  'MM',  'dewi.kartika'],
            ['AG0005', '2024005', 'Rudi Prasetyo',   'XI', 'RPL', 'rudi.prasetyo'],
        ];

        foreach ($siswa as $s) {
            User::firstOrCreate(
                ['username' => $s[5]],
                [
                    'id_anggota'   => $s[0],
                    'nis'          => $s[1],
                    'nama_anggota' => $s[2],
                    'kelas'        => $s[3],
                    'jurusan'      => $s[4],
                    'username'     => $s[5],
                    'password'     => Hash::make('siswa123'),
                    'role'         => 'siswa',
                ]
            );
        }

        $bukus = [
            ['BK-001', 'Pemrograman Web dengan PHP',    'Agus Saputro',   'Informatika',  2022],
            ['BK-002', 'Database MySQL untuk Pemula',   'Rina Anggraini', 'Andi Offset',  2021],
            ['BK-003', 'Desain UI/UX Modern',           'Hendra Kusuma',  'Elex Media',   2023],
            ['BK-004', 'Laravel Framework',             'Dian Pratiwi',   'Informatika',  2022],
            ['BK-005', 'Algoritma dan Pemrograman',     'Rizal Effendi',  'Andi Offset',  2020],
            ['BK-006', 'Jaringan Komputer Dasar',       'Suparno',        'Graha Ilmu',   2021],
            ['BK-007', 'Matematika Diskrit',            'Dr. Amri',       'Erlangga',     2019],
            ['BK-008', 'Pengantar Sistem Informasi',    'Teguh Wahyudi',  'Informatika',  2022],
            ['BK-009', 'Belajar Bersama Syaifana',      'Dr. Amri',       'Erlangga',     2019],
            ['BK-010', 'Tumbuh Kembang Sawit',          'Teguh Wahyudi',  'Informatika',  2022],
        ];

        foreach ($bukus as $b) {
            Buku::firstOrCreate(
                ['kode_buku' => $b[0]],
                [
                    'kode_buku'  => $b[0],
                    'judul_buku' => $b[1],
                    'pengarang'  => $b[2],
                    'penerbit'   => $b[3],
                    'tahun'      => $b[4],
                ]
            );
        }
    }
}