<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class mahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        //4 data contoh setiap modul + 20data acak dari factory
        Mahasiswa::create([
            'jurusan_id' => 1,
            'nim' => '23001',
            'nama' => 'Andi Saputra',
            'angkatan' => 2023,
            'semester' => 6,
            'alamat' => 'Jl. Merdeka No. 1',
    ]);

        Mahasiswa::factory(20)->create();
    }
}
