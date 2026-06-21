<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('menu')->insert([
            [
                'id_menu' => 1,
                'nama_menu' => 'Mini Burger Apel',
                'harga_menu' => 8000.00,
                'deskripsi_menu' => 'Burger Apel Enak',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
