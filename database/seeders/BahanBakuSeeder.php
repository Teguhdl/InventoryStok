<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bahan_baku')->insert([
            [
                'id_bahan_baku' => 1,
                'id_kategori_bahan_baku' => 1,
                'nama_bahan_baku' => 'Apple',
                'stok_bahan_baku' => 10,
                'tipe_bahan_baku' => 'Buah',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
