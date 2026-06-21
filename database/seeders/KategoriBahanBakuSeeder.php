<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategori_bahanbaku')->insert([
            [
                'id_kategori_bahan_baku' => 1,
                'nama_kategori_bahan_baku' => 'Buah Buahan',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
