<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MajorSeeder extends Seeder
{
    public function run()
    {
        // Kosongkan tabel terlebih dahulu agar tidak ada duplikat
        Schema::disableForeignKeyConstraints();
        DB::table('majors')->truncate();
        Schema::enableForeignKeyConstraints();

        // Masukkan 4 Jurusan Baku secara berurutan
        DB::table('majors')->insert([
            ['id' => 1, 'name_major' => 'Teknik Kendaraan Ringan', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name_major' => 'Teknik Pemesinan', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name_major' => 'Teknik Instalasi Tenaga Listrik', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name_major' => 'Desain Komunikasi Visual', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}