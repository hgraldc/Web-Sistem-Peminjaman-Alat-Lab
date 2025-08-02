<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Mahasiswa::create([
            'nama' => 'Ahmad Ramadhan',
            'nim' => '12345678',
            'kelas' => 'TI-3A',
        ]);

        Mahasiswa::create([
            'nama' => 'Siti Nurhaliza',
            'nim' => '87654321',
            'kelas' => 'TI-3B',
        ]);
    }
}
