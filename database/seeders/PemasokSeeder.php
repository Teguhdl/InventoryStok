<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PemasokSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pemasok')->insert([
            [
                'id_pemasok' => 1,
                'nama_pemasok' => 'Griya Bandung',
                'alamat_pemasok' => 'JL Kotas',
                'no_hp_pemasok' => '08888889',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
