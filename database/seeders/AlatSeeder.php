<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Alat;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Alat::create([
            'nama' => 'Mikroskop',
            'jenis' => 'Optik',
            'jumlah' => 10,
            'deskripsi' => 'Digunakan untuk melihat benda mikroskopis',
        ]);

        Alat::create([
            'nama' => 'Multimeter',
            'jenis' => 'Elektronik',
            'jumlah' => 5,
            'deskripsi' => 'Untuk mengukur tegangan dan arus listrik',
        ]);
    }
}
