<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\jurusan;

class jurusanSeeder extends Seeder
{

    public function run(): void
    {
        jurusan::create(['nama_jurusan' => 'Teknik Informatika']);
        jurusan::create(['nama_jurusan' => 'Sistem Informasi']);
        jurusan::create(['nama_jurusan' => 'Manajemen Informatika']);
    }
}
