<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('coa')->insert([
            [
                'id_coa' => 1,
                'no_coa' => 1001,
                'nama_coa' => 'Kas Tunai',
                'jenis_coa' => 'Aset',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
