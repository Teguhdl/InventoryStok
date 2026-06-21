<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('user')->insert([
            [
                'id_user' => 1,
                'nama_user' => 'admin',
                'username' => 'admin',
                'password' => md5('admin123'),
                'akses' => 'master,akun,coa,transaksi,laporan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
