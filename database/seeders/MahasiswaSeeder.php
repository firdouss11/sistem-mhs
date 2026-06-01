<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '1010101',
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'jurusan' => 'Teknik Informatika',
            'semester' => '4',
            'alamat' => 'Jl. Sudirman No. 12',
            'nomor_telepon' => '081234567890'
        ]);

        Mahasiswa::create([
            'nim' => '1010102',
            'nama' => 'Siti Aminah',
            'jenis_kelamin' => 'P',
            'jurusan' => 'Sistem Informasi',
            'semester' => '6',
            'alamat' => 'Jl. Thamrin No. 9',
            'nomor_telepon' => '089876543210'
        ]);

        Mahasiswa::create([
            'nim' => '1010103',
            'nama' => 'Andi Wijaya',
            'jenis_kelamin' => 'L',
            'jurusan' => 'Teknik Elektro',
            'semester' => '2',
            'alamat' => 'Jl. Merdeka No. 45',
            'nomor_telepon' => '081122334455'
        ]);
    }
}
