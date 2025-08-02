<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;

class DummyPeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user dan alat di database
        $user = User::find(2); // Menggunakan user dengan ID 2
        $alat = Alat::first();

        if ($user && $alat) {
            Peminjaman::create([
                'mahasiswa_id' => $user->id,
                'alat_id' => $alat->id,
                'jumlah' => 1,
                'tgl_pinjam' => now()->toDateString(),
                'tgl_kembali' => now()->addDays(7)->toDateString(),
                'status' => 'disetujui',
                'keperluan' => 'Peminjaman untuk proyek akhir',
                'lampiran' => null,
            ]);

            $this->command->info('Dummy Peminjaman created successfully for user ID 2.');
        } else {
            $this->command->warn('Could not create dummy peminjaman: User ID 2 or Alat not found.');
        }
    }
}
