<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kelompok_akuns')->updateOrInsert(
            ['id' => 1],
            ['nama_akun' => 'Aset', 'updated_at' => now(), 'created_at' => now()]
        );

        DB::table('kelompok_akuns')->updateOrInsert(
            ['id' => 2],
            ['nama_akun' => 'Liabilitas', 'updated_at' => now(), 'created_at' => now()]
        );

        DB::table('kelompok_akuns')->updateOrInsert(
            ['id' => 3],
            ['nama_akun' => 'Ekuitas', 'updated_at' => now(), 'created_at' => now()]
        );

        DB::table('kelompok_akuns')->updateOrInsert(
            ['id' => 4],
            ['nama_akun' => 'Pendapatan', 'updated_at' => now(), 'created_at' => now()]
        );

        DB::table('kelompok_akuns')->updateOrInsert(
            ['id' => 5],
            ['nama_akun' => 'Beban', 'updated_at' => now(), 'created_at' => now()]
        );
    }
}
