<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Independent tables first (no FK dependencies)
            UserSeeder::class,
            KategoriBahanBakuSeeder::class,
            CoaSeeder::class,
            PemasokSeeder::class,

            // Tables with FK dependencies
            BahanBakuSeeder::class,       // depends on kategori_bahanbaku
            MenuSeeder::class,            // independent but needed before menu_bahan_baku
            MenuBahanBakuSeeder::class,   // depends on menu & bahan_baku
        ]);
    }
}
