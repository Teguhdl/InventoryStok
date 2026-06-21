<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_bahanbaku', function (Blueprint $table) {
            $table->increments('id_kategori_bahan_baku');
            $table->string('nama_kategori_bahan_baku', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_bahanbaku');
    }
};
