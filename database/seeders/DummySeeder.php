<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alat;
use App\Models\Mahasiswa;
use App\Models\Peminjaman;
use App\Models\User;

class DummySeeder extends Seeder
{
    public function run()
    {
        // Alat
        $alat1 = Alat::create([
            'nama' => 'Mikroskop Digital',
            'jenis' => 'Optik',
            'jumlah' => 5,
            'deskripsi' => 'Alat pembesar untuk pengamatan mikroorganisme.',
        ]);

        $alat2 = Alat::create([
            'nama' => 'Multimeter',
            'jenis' => 'Elektronik',
            'jumlah' => 10,
            'deskripsi' => 'Alat ukur tegangan dan arus listrik.',
        ]);

        // Mahasiswa
        $mhs1 = Mahasiswa::create([
            'nama' => 'Ahmad Yusuf',
            'nim' => '22001001',
            'kelas' => 'TI-3A',
        ]);

        $mhs2 = Mahasiswa::create([
            'nama' => 'Rina Kurnia',
            'nim' => '22001002',
            'kelas' => 'TI-3B',
        ]);

        // Peminjaman
        Peminjaman::create([
            'mahasiswa_id' => $mhs1->id,
            'alat_id' => $alat1->id,
            'tanggal_pinjam' => now()->subDays(2),
            'tanggal_kembali' => null,
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'mahasiswa_id' => $mhs2->id,
            'alat_id' => $alat2->id,
            'tanggal_pinjam' => now()->subDays(5),
            'tanggal_kembali' => now()->subDays(1),
            'status' => 'dikembalikan',
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    
        User::create([
            'name' => 'Mahasiswa',
            'email' => 'mhs@example.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);
    }
}
