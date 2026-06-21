<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuBahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menu_bahan_baku')->insert([
            [
                'id_menu_bahan_baku' => 1,
                'id_menu' => 1,
                'id_bahan_baku' => 1,
                'kuantitas_bahan_baku' => 10.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
