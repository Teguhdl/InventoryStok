<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mitra')->insert([
            [
                'id_mitra' => 1,
                'nama_mitra' => 'Mitra Photobooth',
                'alamat_mitra' => 'JL. AWH 1',
                'no_hp_mitra' => '081260708717',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
